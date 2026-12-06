<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Table;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // ==========================================
    // DASHBOARD & COMMON
    // ==========================================

    public function dashboard()
    {
        $today = today();
        
        $todaySales = Order::whereDate('created_at', $today)
            ->whereIn('status', ['paid', 'processing', 'ready', 'completed'])
            ->sum('total_price');

        $todayOrders = Order::whereDate('created_at', $today)
            ->whereIn('status', ['paid', 'processing', 'ready', 'completed'])
            ->count();
            
        $todayAov = $todayOrders > 0 ? $todaySales / $todayOrders : 0;

        $todayCustomers = Order::whereDate('created_at', $today)
            ->whereIn('status', ['paid', 'processing', 'ready', 'completed'])
            ->distinct('customer_name')
            ->count('customer_name');
            
        $todayHpp = OrderItem::whereHas('order', function ($query) use ($today) {
            $query->whereDate('created_at', $today)
                  ->whereIn('status', ['paid', 'processing', 'ready', 'completed']);
        })->get()->reduce(function ($carry, $item) {
            return $carry + ($item->quantity * $item->hpp_at_sale);
        }, 0);
        
        $todayProfit = $todaySales - $todayHpp;

        // Last 7 days sales trend
        $salesTrend = [];
        $daysIndo = ['Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab', 'Sun' => 'Min'];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $dayNameEng = $date->format('D');
            $dayNameIndo = $daysIndo[$dayNameEng] ?? $dayNameEng;
            
            $sales = Order::whereDate('created_at', $date)
                ->whereIn('status', ['paid', 'processing', 'ready', 'completed'])
                ->sum('total_price');
                
            $salesTrend[] = [
                'day_name' => $dayNameIndo,
                'amount' => $sales,
            ];
        }

        // Top Categories
        $totalSalesAll = OrderItem::whereHas('order', function ($query) {
            $query->whereIn('status', ['paid', 'processing', 'ready', 'completed']);
        })->sum('subtotal');

        $categorySales = \Illuminate\Support\Facades\DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->join('categories', 'menus.category_id', '=', 'categories.id')
            ->whereIn('orders.status', ['paid', 'processing', 'ready', 'completed'])
            ->select('categories.name', \Illuminate\Support\Facades\DB::raw('SUM(order_items.subtotal) as total'))
            ->groupBy('categories.name')
            ->get();

        $topCategories = [];
        if ($totalSalesAll > 0 && $categorySales->count() > 0) {
            foreach ($categorySales as $cs) {
                $topCategories[] = [
                    'name' => $cs->name,
                    'percentage' => round(($cs->total / $totalSalesAll) * 100),
                ];
            }
        } else {
            // Default mock values if database is empty
            $topCategories = [
                ['name' => 'Coffee Based', 'percentage' => 58],
                ['name' => 'Pastry & Food', 'percentage' => 27],
                ['name' => 'Non-Coffee & Blends', 'percentage' => 15],
            ];
        }

        // Top selling item this week
        $topItem = OrderItem::whereHas('order', function ($query) {
            $query->where('created_at', '>=', now()->subDays(7))
                  ->whereIn('status', ['paid', 'processing', 'ready', 'completed']);
        })
        ->select('menu_id', \Illuminate\Support\Facades\DB::raw('SUM(quantity) as total_qty'))
        ->groupBy('menu_id')
        ->orderBy('total_qty', 'desc')
        ->with('menu')
        ->first();
        
        $topItemName = $topItem && $topItem->menu ? $topItem->menu->name : 'Kopi Susu';

        // Recent high-value transactions
        $recentHighValue = Order::with('table')
            ->whereIn('status', ['paid', 'processing', 'ready', 'completed'])
            ->orderBy('total_price', 'desc')
            ->take(3)
            ->get();

        return view('admin.dashboard', compact(
            'todaySales', 'todayAov', 'todayCustomers', 'todayProfit', 
            'salesTrend', 'topCategories', 'topItemName', 'recentHighValue'
        ));
    }

    // ==========================================
    // CATEGORY CRUD
    // ==========================================

    public function index()
    {
        $categories = Category::withCount('menus')->get();
        return view('admin.categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $id,
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        
        if ($category->menus()->count() > 0) {
            return redirect()->route('categories.index')->with('error', 'Kategori tidak bisa dihapus karena memiliki menu terkait.');
        }

        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }

    // ==========================================
    // MENU CRUD
    // ==========================================

    public function menusIndex()
    {
        $menus = Menu::with('category')->get();
        $categories = Category::all();
        return view('admin.menus', compact('menus', 'categories'));
    }

    public function menusStore(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'status' => 'required|in:available,unavailable',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = 'menu_' . time() . '.' . $file->getClientOriginalExtension();
            if (!file_exists(public_path('uploads/menus'))) {
                mkdir(public_path('uploads/menus'), 0777, true);
            }
            $file->move(public_path('uploads/menus'), $filename);
            $photoPath = asset('uploads/menus/' . $filename);
        }

        Menu::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'photo' => $photoPath,
            'status' => $request->status,
        ]);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function menusUpdate(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'status' => 'required|in:available,unavailable',
        ]);

        $data = $request->only(['category_id', 'name', 'price', 'stock', 'description', 'status']);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = 'menu_' . time() . '.' . $file->getClientOriginalExtension();
            if (!file_exists(public_path('uploads/menus'))) {
                mkdir(public_path('uploads/menus'), 0777, true);
            }
            $file->move(public_path('uploads/menus'), $filename);
            $data['photo'] = asset('uploads/menus/' . $filename);
        }

        // If price changes, and user is manager, it logs price histories, but here admin updates
        if ($menu->price != $request->price) {
            \App\Models\PriceHistory::create([
                'menu_id' => $menu->id,
                'old_price' => $menu->price,
                'new_price' => $request->price,
                'changed_by' => auth()->id(),
            ]);
        }

        $menu->update($data);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function menusDestroy($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();
        return redirect()->route('menus.index')->with('success', 'Menu berhasil dihapus.');
    }

    public function menusToggleStatus($id)
    {
        $menu = Menu::findOrFail($id);
        $newStatus = $menu->status === 'available' ? 'unavailable' : 'available';
        $menu->update(['status' => $newStatus]);

        return response()->json([
            'success' => true,
            'status' => $newStatus
        ]);
    }

    // ==========================================
    // TABLE CRUD
    // ==========================================

    public function tablesIndex()
    {
        $tables = Table::with(['orders.orderItems.menu'])->orderBy('table_number', 'asc')->get();
        return view('admin.tables', compact('tables'));
    }

    public function tablesStore(Request $request)
    {
        $request->validate([
            'table_number' => 'required|string|max:10|unique:tables,table_number',
        ]);

        Table::create([
            'table_number' => $request->table_number,
            'status' => 'active',
            'qr_token' => 'TABLE-' . str_pad($request->table_number, 2, '0', STR_PAD_LEFT) . '-' . Str::upper(Str::random(6)),
        ]);

        return redirect()->route('tables.index')->with('success', 'Meja berhasil ditambahkan.');
    }

    public function tablesUpdate(Request $request, $id)
    {
        $request->validate([
            'table_number' => 'required|string|max:10|unique:tables,table_number,' . $id,
            'status' => 'required|in:active,inactive',
        ]);

        $table = Table::findOrFail($id);
        $table->update([
            'table_number' => $request->table_number,
            'status' => $request->status,
        ]);

        return redirect()->route('tables.index')->with('success', 'Meja berhasil diperbarui.');
    }

    public function tablesDestroy($id)
    {
        $table = Table::findOrFail($id);
        $table->delete();
        return redirect()->route('tables.index')->with('success', 'Meja berhasil dihapus.');
    }

    // ==========================================
    // ORDER MANAGEMENT
    // ==========================================

    public function ordersIndex(Request $request)
    {
        $status = $request->input('status');
        $query = Order::with(['table', 'latestPayment']);

        if ($status) {
            $query->where('status', $status);
        }

        $orders = $query->latest()->get();
        return view('admin.orders', compact('orders'));
    }

    public function ordersShow($id)
    {
        $order = Order::with(['table', 'orderItems.menu', 'payments.verifiedBy'])->findOrFail($id);
        return view('admin.order_detail', compact('order'));
    }

    public function updateOrderStatus($id, Request $request)
    {
        $request->validate([
            'status' => 'required|in:pending,waiting_payment,paid,processing,ready,completed,cancelled',
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return back()->with('success', 'Status pesanan berhasil diperbarui menjadi: ' . ucfirst($request->status));
    }

    public function verifyPayment($id, Request $request)
    {
        $request->validate([
            'payment_status' => 'required|in:approved,rejected',
        ]);

        $order = Order::findOrFail($id);
        $payment = Payment::where('order_id', $order->id)->first();

        if (!$payment) {
            // Cash payment can create payment record directly
            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_method' => $order->payment_method,
                'amount' => $order->total_price,
                'status' => 'pending',
            ]);
        }

        $paymentStatus = $request->payment_status === 'approved' ? 'approved' : 'rejected';
        $payment->update([
            'status' => $paymentStatus,
            'verified_at' => now(),
            'verified_by' => auth()->id(),
        ]);

        if ($paymentStatus === 'approved') {
            $order->update(['status' => 'paid']); // updates order status
        } else {
            $order->update(['status' => 'waiting_payment']);
        }

        return back()->with('success', 'Pembayaran berhasil diverifikasi: ' . ucfirst($paymentStatus));
    }

    // ==========================================
    // KITCHEN DISPLAY SYSTEM (KDS)
    // ==========================================

    public function kdsIndex()
    {
        // Display orders that are paid, processing, or ready in the kitchen
        $orders = Order::whereIn('status', ['paid', 'processing', 'ready'])
                       ->with(['table', 'orderItems.menu'])
                       ->orderBy('created_at', 'asc')
                       ->get();

        return view('admin.kds', compact('orders'));
    }

    public function kdsProcess($id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => 'processing']);
        return back()->with('success', 'Pesanan #' . $order->order_number . ' mulai diproses.');
    }

    public function kdsReady($id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => 'ready']);
        return back()->with('success', 'Pesanan #' . $order->order_number . ' siap diambil/disajikan.');
    }

    public function kdsComplete($id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => 'completed']);
        return back()->with('success', 'Pesanan #' . $order->order_number . ' selesai.');
    }

    // ==========================================
    // SALES REPORT
    // ==========================================

    public function salesReport(Request $request)
    {
        $range = $request->input('range', 'today'); // default to today
        
        $today = date('Y-m-d');
        if ($range === 'today') {
            $startDate = $today;
            $endDate = $today;
        } elseif ($range === 'week') {
            $startDate = date('Y-m-d', strtotime('monday this week'));
            $endDate = $today;
        } elseif ($range === 'month') {
            $startDate = date('Y-m-01');
            $endDate = $today;
        } else {
            $startDate = $request->input('start_date', date('Y-m-01'));
            $endDate = $request->input('end_date', $today);
            $range = 'custom';
        }

        // Query orders
        $orders = Order::whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->whereIn('status', ['paid', 'processing', 'ready', 'completed'])
            ->get();

        $totalTransactions = $orders->count();
        $totalSales = $orders->sum('total_price');

        // Sales by payment type
        $cashSales = $orders->where('payment_method', 'cash')->sum('total_price');
        $transferSales = $orders->where('payment_method', 'transfer')->sum('total_price');
        $qrisSales = $orders->where('payment_method', 'qris')->sum('total_price');

        // Best and least selling menus
        $items = OrderItem::whereHas('order', function ($q) use ($startDate, $endDate) {
            $q->whereDate('created_at', '>=', $startDate)
              ->whereDate('created_at', '<=', $endDate)
              ->whereIn('status', ['paid', 'processing', 'ready', 'completed']);
        })->with('menu')->get();

        $menuStats = [];
        foreach ($items as $item) {
            if (!$item->menu) continue;
            $menuId = $item->menu_id;
            if (!isset($menuStats[$menuId])) {
                $menuStats[$menuId] = [
                    'name' => $item->menu->name,
                    'qty' => 0,
                    'revenue' => 0,
                ];
            }
            $menuStats[$menuId]['qty'] += $item->quantity;
            $menuStats[$menuId]['revenue'] += $item->subtotal;
        }

        // Sort by qty
        uasort($menuStats, function ($a, $b) {
            return $b['qty'] <=> $a['qty'];
        });

        $bestSelling = array_slice($menuStats, 0, 5, true);
        
        // Reverse sort
        uasort($menuStats, function ($a, $b) {
            return $a['qty'] <=> $b['qty'];
        });
        
        $leastSelling = array_slice($menuStats, 0, 5, true);

        return view('admin.sales_report', compact(
            'startDate', 'endDate', 'range', 'totalTransactions', 'totalSales',
            'cashSales', 'transferSales', 'qrisSales', 'bestSelling', 'leastSelling'
        ));
    }

    /**
     * Display ingredient stock list for cashiers/admins.
     */
    public function stockIndex()
    {
        $ingredients = \App\Models\Ingredient::orderBy('name')->get();
        return view('admin.stock', compact('ingredients'));
    }

    /**
     * Decrement ingredient stock by specified amount.
     */
    public function stockDecrement(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        $ingredient = \App\Models\Ingredient::findOrFail($id);
        $amount = $request->amount;

        if ($ingredient->stock < $amount) {
            return redirect()->route('admin.stock')->with('error', "Gagal! Stok {$ingredient->name} hanya sisa " . (float)$ingredient->stock . " {$ingredient->unit}.");
        }

        $ingredient->decrement('stock', $amount);

        return redirect()->route('admin.stock')->with('success', "Stok {$ingredient->name} berhasil dikurangi sebanyak {$amount} {$ingredient->unit}.");
    }
}
