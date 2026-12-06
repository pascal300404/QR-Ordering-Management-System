<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\MenuIngredient;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PriceHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManagerController extends Controller
{
    /**
     * Display the Manager Dashboard.
     */
    /**
     * Display the Manager Dashboard.
     */
    public function dashboard(Request $request)
    {
        $range = $request->input('range', 'today');
        $startDate = now()->startOfDay();
        $endDate = now()->endOfDay();

        if ($range === 'week') {
            $startDate = now()->startOfWeek();
        } elseif ($range === 'month') {
            $startDate = now()->startOfMonth();
        } elseif ($range === 'custom') {
            if ($request->filled('start_date')) {
                $startDate = \Carbon\Carbon::parse($request->start_date)->startOfDay();
            }
            if ($request->filled('end_date')) {
                $endDate = \Carbon\Carbon::parse($request->end_date)->endOfDay();
            }
        }

        // 1. Calculate main financial statistics for the range
        $ordersQuery = Order::whereIn('status', ['paid', 'processing', 'ready', 'completed'])
                            ->whereBetween('created_at', [$startDate, $endDate]);

        $totalSales = $ordersQuery->sum('total_price');
        $totalOrders = $ordersQuery->count();
        $avgTransaction = $totalOrders > 0 ? $totalSales / $totalOrders : 0;

        // Calculate total HPP for these orders
        $orderIds = $ordersQuery->pluck('id');
        $totalHpp = OrderItem::whereIn('order_id', $orderIds)->get()->reduce(function ($carry, $item) {
            return $carry + ($item->quantity * $item->hpp_at_sale);
        }, 0);

        $estimatedProfit = $totalSales - $totalHpp;
        $avgMargin = $totalSales > 0 ? ($estimatedProfit / $totalSales) * 100 : 0;

        // Payment method breakdown
        $cashSales = Order::whereIn('status', ['paid', 'processing', 'ready', 'completed'])
                          ->whereBetween('created_at', [$startDate, $endDate])
                          ->where('payment_method', 'cash')
                          ->sum('total_price');
        $transferSales = Order::whereIn('status', ['paid', 'processing', 'ready', 'completed'])
                              ->whereBetween('created_at', [$startDate, $endDate])
                              ->where('payment_method', 'transfer')
                              ->sum('total_price');
        $qrisSales = Order::whereIn('status', ['paid', 'processing', 'ready', 'completed'])
                          ->whereBetween('created_at', [$startDate, $endDate])
                          ->where('payment_method', 'qris')
                          ->sum('total_price');

        // 2. Identify pricing warnings (low margin menu items)
        $settings = $this->getSettings();
        $targetMargin = ($settings['target_margin'] ?? 50) / 100;
        $allMenus = Menu::with('menuIngredients.ingredient')->get();
        $warnings = [];

        foreach ($allMenus as $menu) {
            $currentHpp = $menu->hpp;
            $recommendedPrice = $menu->getRecommendedPrice($targetMargin);
            
            if ($menu->price < $recommendedPrice && $currentHpp > 0) {
                // Find baseline HPP (before price increase)
                $oldHpp = OrderItem::where('menu_id', $menu->id)
                                    ->orderBy('created_at', 'asc')
                                    ->value('hpp_at_sale') ?? ($currentHpp * 0.85);

                $warnings[] = [
                    'menu' => $menu,
                    'current_hpp' => $currentHpp,
                    'old_hpp' => $oldHpp,
                    'current_price' => $menu->price,
                    'recommended_price' => $recommendedPrice,
                    'current_margin' => $menu->current_margin * 100,
                ];
            }
        }

        // Ingredient price change warnings (last 7 days)
        $recentPriceChanges = \App\Models\IngredientPriceHistory::with('ingredient')
                                                                ->where('created_at', '>=', now()->subDays(7))
                                                                ->latest()
                                                                ->get();

        // 3. Sales graph (7 Days)
        $graphData = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $dayStart = $day->copy()->startOfDay();
            $dayEnd = $day->copy()->endOfDay();
            
            $daySales = Order::whereIn('status', ['paid', 'processing', 'ready', 'completed'])
                             ->whereBetween('created_at', [$dayStart, $dayEnd])
                             ->sum('total_price');

            $graphData[] = [
                'label' => $day->translatedFormat('D'),
                'value' => $daySales,
                'formatted' => 'Rp' . number_format($daySales, 0, ',', '.'),
            ];
        }

        // 4. Best selling menu items
        $bestSellerRange = $request->input('best_seller_range', 'month');
        $bsStartDate = now()->startOfMonth();
        if ($bestSellerRange === 'today') {
            $bsStartDate = now()->startOfDay();
        } elseif ($bestSellerRange === 'week') {
            $bsStartDate = now()->startOfWeek();
        }

        $bestSellers = OrderItem::select('menu_id', DB::raw('SUM(quantity) as total_sold'))
            ->whereHas('order', function ($query) use ($bsStartDate) {
                $query->whereIn('status', ['paid', 'processing', 'ready', 'completed'])
                      ->where('created_at', '>=', $bsStartDate);
            })
            ->groupBy('menu_id')
            ->orderBy('total_sold', 'desc')
            ->with('menu')
            ->take(5)
            ->get();

        // 5. Low stock ingredients alert (stock <= 3)
        $lowStockIngredients = Ingredient::where('stock', '<=', 3)->get();

        return view('manager.dashboard', compact(
            'range', 'startDate', 'endDate',
            'totalSales', 'totalOrders', 'avgTransaction', 'totalHpp', 'estimatedProfit', 'avgMargin',
            'cashSales', 'transferSales', 'qrisSales',
            'warnings', 'recentPriceChanges', 'graphData',
            'bestSellers', 'bestSellerRange', 'lowStockIngredients'
        ));
    }

    /**
     * Display the ingredients list.
     */
    public function ingredientsIndex()
    {
        $ingredients = Ingredient::withCount('menuIngredients')->get();
        return view('manager.ingredients', compact('ingredients'));
    }

    public function ingredientsStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:ingredients,name',
            'unit' => 'required|string|max:20',
            'cost_per_unit' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
        ]);

        Ingredient::create($request->only(['name', 'unit', 'cost_per_unit', 'stock']));

        return redirect()->route('ingredients.index')->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    /**
     * Update raw ingredient cost and record price change history.
     */
    public function ingredientsUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:ingredients,name,' . $id,
            'unit' => 'required|string|max:20',
            'cost_per_unit' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
        ]);

        $ingredient = Ingredient::findOrFail($id);
        $oldCost = $ingredient->cost_per_unit;
        $newCost = $request->cost_per_unit;

        if ($oldCost != $newCost) {
            \App\Models\IngredientPriceHistory::create([
                'ingredient_id' => $ingredient->id,
                'old_cost_per_unit' => $oldCost,
                'new_cost_per_unit' => $newCost,
            ]);
        }

        $ingredient->update($request->only(['name', 'unit', 'cost_per_unit', 'stock']));

        return redirect()->route('ingredients.index')->with('success', 'Bahan baku berhasil diperbarui. HPP menu terkait telah dihitung ulang secara otomatis.');
    }

    /**
     * Delete ingredient.
     */
    public function ingredientsDestroy($id)
    {
        $ingredient = Ingredient::findOrFail($id);

        if ($ingredient->menuIngredients()->count() > 0) {
            return redirect()->route('ingredients.index')->with('error', 'Bahan baku tidak dapat dihapus karena digunakan dalam resep menu.');
        }

        $ingredient->delete();
        return redirect()->route('ingredients.index')->with('success', 'Bahan baku berhasil dihapus.');
    }

    public function recipesIndex()
    {
        $allMenus = Menu::with('ingredients', 'category')->get();
        
        $menusWithoutRecipe = $allMenus->filter(function($menu) {
            return $menu->ingredients->count() === 0;
        });

        $menusWithRecipe = $allMenus->filter(function($menu) {
            return $menu->ingredients->count() > 0;
        });

        $ingredients = Ingredient::all();
        return view('manager.recipes', compact('menusWithoutRecipe', 'menusWithRecipe', 'ingredients'));
    }

    /**
     * Update recipe composition.
     */
    public function recipesUpdate(Request $request, $menu_id)
    {
        $menu = Menu::findOrFail($menu_id);

        // Expecting ingredients array: ['ingredient_id' => quantity]
        $ingredientsInput = $request->input('ingredients', []);
        
        // Filter out empty or zero quantities
        $syncData = [];
        foreach ($ingredientsInput as $ingredientId => $quantity) {
            if ($quantity > 0) {
                $syncData[$ingredientId] = ['quantity' => $quantity];
            }
        }

        // Sync pivot table
        $menu->ingredients()->sync($syncData);

        return redirect()->route('recipes.index')->with('success', 'Resep untuk ' . $menu->name . ' berhasil diperbarui.');
    }

    /**
     * Pricing Recommendation Console.
     */
    public function pricingIndex(Request $request)
    {
        $settings = $this->getSettings();
        $targetMargin = $request->input('margin', $settings['target_margin'] ?? 50) / 100;
        
        $menus = Menu::with('menuIngredients.ingredient')->get();

        // Support specific filtering for low margins
        if ($request->input('filter') === 'low_margin') {
            $filteredMenus = [];
            foreach ($menus as $menu) {
                if ($menu->hpp > 0 && $menu->current_margin < $targetMargin) {
                    $filteredMenus[] = $menu;
                }
            }
            $menus = collect($filteredMenus);
        }

        return view('manager.pricing', compact('menus', 'targetMargin'));
    }

    /**
     * Apply pricing adjustment.
     */
    public function pricingAdjust(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'new_price' => 'required|numeric|min:0',
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        $oldPrice = $menu->price;

        // Log pricing changes
        PriceHistory::create([
            'menu_id' => $menu->id,
            'old_price' => $oldPrice,
            'new_price' => $request->new_price,
            'changed_by' => auth()->id(),
        ]);

        $menu->update(['price' => $request->new_price]);

        return redirect()->route('pricing.index')->with('success', 'Harga jual ' . $menu->name . ' berhasil disesuaikan.');
    }

    /**
     * Price modification log.
     */
    public function pricingHistory()
    {
        $histories = PriceHistory::with(['menu', 'changedBy'])->latest()->get();
        return view('manager.pricing_history', compact('histories'));
    }

    /**
     * Detailed Cost vs Revenue Profit Report.
     */
    public function profitReport(Request $request)
    {
        $startDate = $request->input('start_date', date('Y-m-01'));
        $endDate = $request->input('end_date', date('Y-m-d'));

        // Load items with details
        $items = OrderItem::whereHas('order', function ($query) use ($startDate, $endDate) {
            $query->whereDate('created_at', '>=', $startDate)
                  ->whereDate('created_at', '<=', $endDate)
                  ->whereIn('status', ['paid', 'processing', 'ready', 'completed']);
        })->with('menu')->get();

        $profitStats = [];
        foreach ($items as $item) {
            if (!$item->menu) continue;
            $menuId = $item->menu_id;
            if (!isset($profitStats[$menuId])) {
                $profitStats[$menuId] = [
                    'name' => $item->menu->name,
                    'qty' => 0,
                    'revenue' => 0,
                    'hpp' => 0,
                ];
            }
            $profitStats[$menuId]['qty'] += $item->quantity;
            $profitStats[$menuId]['revenue'] += $item->subtotal;
            $profitStats[$menuId]['hpp'] += $item->hpp_at_sale * $item->quantity;
        }

        // Calculate profit and margin
        foreach ($profitStats as $id => $stat) {
            $profit = $stat['revenue'] - $stat['hpp'];
            $profitStats[$id]['profit'] = $profit;
            $profitStats[$id]['margin'] = $stat['revenue'] > 0 ? ($profit / $stat['revenue']) * 100 : 0;
        }

        // Sort by total profit
        uasort($profitStats, function ($a, $b) {
            return $b['profit'] <=> $a['profit'];
        });

        return view('manager.profit_report', compact('profitStats', 'startDate', 'endDate'));
    }

    /**
     * Price simulation console.
     */
    public function simulationIndex(Request $request)
    {
        $ingredients = Ingredient::all();
        $selectedIngredientId = $request->input('ingredient_id');
        $simulatedCost = $request->input('simulated_cost');
        
        $settings = $this->getSettings();
        $targetMargin = ($settings['target_margin'] ?? 50) / 100;

        $results = null;
        $selectedIngredient = null;

        if ($selectedIngredientId && $simulatedCost !== null) {
            $selectedIngredient = Ingredient::findOrFail($selectedIngredientId);
            $results = [];
            
            // Find all menus that use this ingredient
            $menus = Menu::whereHas('ingredients', function ($query) use ($selectedIngredientId) {
                $query->where('ingredient_id', $selectedIngredientId);
            })->with('menuIngredients.ingredient')->get();

            foreach ($menus as $menu) {
                $currentHpp = $menu->hpp;
                $currentMargin = $menu->current_margin;

                // Calculate simulated HPP
                $simulatedHpp = $menu->menuIngredients->reduce(function ($carry, $mi) use ($selectedIngredientId, $simulatedCost) {
                    $cost = ($mi->ingredient_id == $selectedIngredientId) ? $simulatedCost : ($mi->ingredient ? $mi->ingredient->cost_per_unit : 0);
                    return $carry + ($mi->quantity * $cost);
                }, 0);

                // Simulated margin
                $simulatedMargin = $menu->price > 0 ? ($menu->price - $simulatedHpp) / $menu->price : 0;
                
                // Simulated recommended price
                $simulatedRecommended = $simulatedHpp / (1.0 - $targetMargin);

                $results[] = [
                    'menu' => $menu,
                    'current_hpp' => $currentHpp,
                    'simulated_hpp' => $simulatedHpp,
                    'current_margin' => $currentMargin * 100,
                    'simulated_margin' => $simulatedMargin * 100,
                    'recommended_price' => $simulatedRecommended,
                    'margin_decreased' => $simulatedMargin < $currentMargin,
                ];
            }
        }

        return view('manager.simulation', compact('ingredients', 'selectedIngredientId', 'simulatedCost', 'results', 'selectedIngredient', 'targetMargin'));
    }

    /**
     * Display manager alerts and notifications.
     */
    public function notificationsIndex()
    {
        $settings = $this->getSettings();
        $targetMargin = ($settings['target_margin'] ?? 50) / 100;
        
        // Find menus below margin
        $lowMarginMenus = [];
        $menus = Menu::with('menuIngredients.ingredient')->get();
        foreach ($menus as $menu) {
            if ($menu->hpp > 0 && $menu->current_margin < $targetMargin) {
                $lowMarginMenus[] = $menu;
            }
        }

        // Recent raw material price changes
        $priceChanges = \App\Models\IngredientPriceHistory::with('ingredient')->latest()->take(15)->get();

        // Low stock ingredients alert
        $lowStockIngredients = Ingredient::where('stock', '<=', 3)->get();

        return view('manager.notifications', compact('lowMarginMenus', 'priceChanges', 'targetMargin', 'lowStockIngredients'));
    }

    /**
     * Show cafe configuration settings.
     */
    public function settingsShow()
    {
        $settings = $this->getSettings();
        return view('manager.settings', compact('settings'));
    }

    /**
     * Update cafe config settings (Cafe name, info, target margin).
     */
    public function settingsUpdate(Request $request)
    {
        $request->validate([
            'cafe_name' => 'required|string|max:100',
            'cafe_info' => 'nullable|string',
            'target_margin' => 'required|integer|min:5|max:95',
        ]);

        $settings = [
            'cafe_name' => $request->cafe_name,
            'cafe_info' => $request->cafe_info,
            'target_margin' => $request->target_margin,
        ];
        
        file_put_contents(storage_path('app/settings.json'), json_encode($settings));

        return redirect()->route('manager.settings')->with('success', 'Pengaturan cafe berhasil diperbarui.');
    }

    /**
     * Retrieve local JSON settings helper.
     */
    private function getSettings()
    {
        $path = storage_path('app/settings.json');
        if (!file_exists($path)) {
            $default = [
                'cafe_name' => '7°Celcius Cafe',
                'cafe_info' => 'Main Street No. 7, Jakarta',
                'target_margin' => 50,
            ];
            if (!file_exists(storage_path('app'))) {
                mkdir(storage_path('app'), 0777, true);
            }
            file_put_contents($path, json_encode($default));
            return $default;
        }
        return json_decode(file_get_contents($path), true);
    }

    /**
     * Unified Accounts Management Console (Manager settings + Cashiers CRUD)
     */
    public function accountsIndex()
    {
        $cashiers = \App\Models\User::where('role', 'admin')->orWhere('role', 'cashier')->get();
        return view('manager.accounts', compact('cashiers'));
    }

    /**
     * Update Manager own account details (name, email, password).
     */
    public function managerUpdate(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'manager_name' => 'required|string|max:100',
            'manager_email' => 'required|email|unique:users,email,' . $user->id,
            'manager_password' => 'nullable|string|min:6|confirmed',
        ]);

        $user->name = $request->manager_name;
        $user->email = $request->manager_email;
        if ($request->filled('manager_password')) {
            $user->password = bcrypt($request->manager_password);
        }
        $user->save();

        return redirect()->route('manager.accounts')->with('success', 'Kredensial akun manajer berhasil diperbarui.');
    }

    /**
     * Store a new cashier account.
     */
    public function cashiersStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        \App\Models\User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'admin', // maps to admin/cashier in our synced middleware
            'status' => 'active',
        ]);

        return redirect()->route('manager.accounts')->with('success', 'Akun kasir baru berhasil dibuat.');
    }

    /**
     * Update cashier details.
     */
    public function cashiersUpdate(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username,' . $id,
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
        ]);

        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
        $user->save();

        return redirect()->route('manager.accounts')->with('success', 'Detail akun kasir berhasil diperbarui.');
    }

    /**
     * Toggle cashier status.
     */
    public function cashiersToggleStatus($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->status = ($user->status === 'active') ? 'inactive' : 'active';
        $user->save();

        return redirect()->route('manager.accounts')->with('success', 'Status akun kasir berhasil diubah menjadi ' . ($user->status === 'active' ? 'Aktif' : 'Nonaktif') . '.');
    }

    /**
     * Delete cashier account.
     */
    public function cashiersDestroy($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->delete();

        return redirect()->route('manager.accounts')->with('success', 'Akun kasir berhasil dihapus.');
    }
}
