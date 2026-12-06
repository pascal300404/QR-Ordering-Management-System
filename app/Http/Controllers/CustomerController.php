<?php

namespace App\Http\Controllers;

use App\Models\Table;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Scan QR code for a table.
     */
    public function scanTable($table_id, Request $request)
    {
        $table = Table::findOrFail($table_id);
        
        // Save table in session
        session([
            'table_id' => $table->id,
            'table_number' => $table->table_number
        ]);

        return redirect()->route('customer.welcome');
    }

    /**
     * Display the welcome landing page.
     */
    public function welcome()
    {
        // Default to Table 1 if not set in session
        if (!session()->has('table_id')) {
            $defaultTable = Table::first();
            if ($defaultTable) {
                session([
                    'table_id' => $defaultTable->id,
                    'table_number' => $defaultTable->table_number
                ]);
            }
        }

        $tableNumber = session('table_number', '01');
        return view('customer.welcome', compact('tableNumber'));
    }

    /**
     * Show product detail page.
     */
    public function productShow($menu_id)
    {
        $menu = Menu::findOrFail($menu_id);
        $tableNumber = session('table_number', '01');
        return view('customer.product', compact('menu', 'tableNumber'));
    }

    /**
     * Display the menu catalog.
     */
    public function menu(Request $request)
    {
        // Default to Table 1 if not set in session
        if (!session()->has('table_id')) {
            $defaultTable = Table::first();
            if ($defaultTable) {
                session([
                    'table_id' => $defaultTable->id,
                    'table_number' => $defaultTable->table_number
                ]);
            }
        }

        $search = $request->input('search');
        $categoryId = $request->input('category_id');

        $query = Menu::where('status', 'available');

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $menus = $query->get();
        $categories = \App\Models\Category::all();
        $cart = session()->get('cart', []);

        return view('customer.menu', compact('menus', 'categories', 'cart'));
    }

    /**
     * Show the cart page.
     */
    public function cart()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('customer.menu')->with('error', 'Keranjang belanja Anda kosong.');
        }
        return view('customer.checkout', compact('cart'));
    }

    /**
     * Add menu item to cart.
     */
    public function addToCart(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:255',
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        $cart = session()->get('cart', []);
        $menuId = $request->menu_id;

        if (isset($cart[$menuId])) {
            $cart[$menuId]['quantity'] += $request->quantity;
            if ($request->notes) {
                $cart[$menuId]['notes'] .= ($cart[$menuId]['notes'] ? '; ' : '') . $request->notes;
            }
        } else {
            $cart[$menuId] = [
                'id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'quantity' => $request->quantity,
                'notes' => $request->notes ?? '',
                'photo' => $menu->photo,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('customer.menu')->with('success', $menu->name . ' ditambahkan ke keranjang.');
    }

    /**
     * Update quantity of cart item.
     */
    public function updateCart(Request $request)
    {
        $request->validate([
            'menu_id' => 'required',
            'quantity' => 'required|integer',
        ]);

        $cart = session()->get('cart', []);
        $menuId = $request->menu_id;

        if (isset($cart[$menuId])) {
            $qty = intval($request->quantity);
            if ($qty <= 0) {
                unset($cart[$menuId]);
                session()->put('cart', $cart);
                return redirect()->back()->with('success', 'Menu dihapus dari keranjang.');
            }
            
            $cart[$menuId]['quantity'] = $qty;
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Jumlah pesanan diperbarui.');
        }

        return redirect()->back()->with('error', 'Menu tidak ditemukan di keranjang.');
    }

    /**
     * Remove item from cart.
     */
    public function removeFromCart(Request $request)
    {
        $request->validate([
            'menu_id' => 'required',
        ]);

        $cart = session()->get('cart', []);
        $menuId = $request->menu_id;

        if (isset($cart[$menuId])) {
            unset($cart[$menuId]);
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Menu dihapus dari keranjang.');
        }

        return redirect()->back()->with('error', 'Menu tidak ditemukan di keranjang.');
    }

    /**
     * Show the checkout page.
     */
    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('customer.menu')->with('error', 'Keranjang belanja kosong.');
        }
        return view('customer.checkout', compact('cart'));
    }

    /**
     * Place order and record in DB.
     */
    public function placeOrder(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'payment_method' => 'required|in:cash,transfer,qris',
            'notes' => 'nullable|string|max:500',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('customer.menu')->with('error', 'Keranjang belanja kosong.');
        }

        $tableId = session()->get('table_id');
        if (!$tableId) {
            $firstTable = Table::first();
            $tableId = $firstTable ? $firstTable->id : 1;
        }

        // Generate unique order number (e.g. ORD-20260823-00001)
        $orderCount = Order::whereDate('created_at', today())->count();
        $orderNumber = 'ORD-' . date('Ymd') . '-' . str_pad($orderCount + 1, 5, '0', STR_PAD_LEFT);

        // Calculate total (with 5% service fee and 10% tax)
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $service = $subtotal * 0.05;
        $tax = $subtotal * 0.10;
        $totalPrice = $subtotal + $service + $tax;

        // Create Order
        $order = Order::create([
            'table_id' => $tableId,
            'order_number' => $orderNumber,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'total_price' => $totalPrice,
            'status' => 'waiting_payment', // all orders start here
            'payment_method' => $request->payment_method,
            'notes' => $request->notes,
        ]);

        // Create Order Items and log HPP
        foreach ($cart as $item) {
            $menu = Menu::find($item['id']);
            $hpp = $menu ? $menu->hpp : 0;

            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'hpp_at_sale' => $hpp, // Log current HPP for accurate profit reporting
                'subtotal' => $item['price'] * $item['quantity'],
                'notes' => $item['notes'],
            ]);

            // Deduct stock
            if ($menu && $menu->stock >= $item['quantity']) {
                $menu->decrement('stock', $item['quantity']);
            }
        }

        // Clear Cart
        session()->forget('cart');

        return redirect()->route('customer.payment', ['order_number' => $orderNumber]);
    }

    /**
     * Show the payment instructions page.
     */
    public function paymentPage($order_number)
    {
        $order = Order::where('order_number', $order_number)->firstOrFail();
        return view('customer.payment', compact('order'));
    }

    /**
     * Handle payment proof upload.
     */
    public function uploadProof($order_number, Request $request)
    {
        $order = Order::where('order_number', $order_number)->firstOrFail();

        $request->validate([
            'proof_of_payment' => 'required|image|max:2048', // max 2MB
        ]);

        if ($request->hasFile('proof_of_payment')) {
            $file = $request->file('proof_of_payment');
            $filename = $order->order_number . '_' . time() . '.' . $file->getClientOriginalExtension();
            
            // Create uploads directory if it doesn't exist
            if (!file_exists(public_path('uploads/proofs'))) {
                mkdir(public_path('uploads/proofs'), 0777, true);
            }

            // Save directly to public folder to avoid symlink issues on Windows
            $file->move(public_path('uploads/proofs'), $filename);
            $filePath = 'uploads/proofs/' . $filename;

            // Create or update payment record
            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'payment_method' => $order->payment_method,
                    'amount' => $order->total_price,
                    'status' => 'pending',
                    'proof_of_payment' => $filePath,
                ]
            );

            return redirect()->route('customer.status', ['order_number' => $order->order_number])
                             ->with('success', 'Bukti pembayaran berhasil diupload. Mohon tunggu verifikasi.');
        }

        return back()->with('error', 'Gagal mengupload bukti pembayaran.');
    }

    /**
     * Show the real-time order status tracking timeline.
     */
    public function orderStatus($order_number)
    {
        $order = Order::where('order_number', $order_number)->with('orderItems.menu')->firstOrFail();
        return view('customer.status', compact('order'));
    }
}
