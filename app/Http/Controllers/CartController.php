<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\Products;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        [$cartItems, $subtotal] = $this->buildCart();
        return view('pages.cart', compact('cartItems', 'subtotal'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'size'       => 'required|string',
            'color'      => 'required|string',
            'qty'        => 'sometimes|integer|min:1',
        ]);

        $product = Products::find((int) $request->product_id);
        abort_unless($product, 404);

        $cart  = session('cart', []);
        $key   = $request->product_id . '_' . $request->size . '_' . $request->color;
        $qty   = (int) ($request->qty ?? 1);

        $cart[$key] = [
            'product_id' => (int) $request->product_id,
            'size'       => $request->size,
            'color'      => $request->color,
            'qty'        => ($cart[$key]['qty'] ?? 0) + $qty,
        ];

        session(['cart' => $cart]);

        return redirect()->back()->with('success', "Added \"{$product['name']}\" to your cart.");
    }

    public function update(Request $request)
    {
        $request->validate([
            'key' => 'required|string',
            'qty' => 'required|integer|min:0',
        ]);

        $cart = session('cart', []);
        $key  = $request->key;
        $qty  = (int) $request->qty;

        if ($qty <= 0) {
            unset($cart[$key]);
        } elseif (isset($cart[$key])) {
            $cart[$key]['qty'] = $qty;
        }

        session(['cart' => $cart]);

        return redirect()->route('cart');
    }

    public function remove(Request $request)
    {
        $cart = session('cart', []);
        unset($cart[$request->key]);
        session(['cart' => $cart]);

        return redirect()->route('cart')->with('success', 'Item removed from cart.');
    }

    public function checkout(Request $request)
    {
        [$cartItems, $subtotal] = $this->buildCart();

        if (empty($cartItems)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $request->validate([
            'customer_name'    => 'required|string|max:100',
            'customer_phone'   => 'required|string|max:20',
            'customer_address' => 'required|string|max:500',
        ]);

        // Simulate MTN Mobile Money payment request
        $paymentRef = strtoupper(substr(md5(uniqid()), 0, 10));

        $orderNumber = strtoupper(substr(md5(uniqid()), 0, 8));

        $order = [
            'number'          => $orderNumber,
            'items'           => $cartItems,
            'subtotal'        => $subtotal,
            'shipping'        => 0,
            'total'           => $subtotal,
            'count'           => array_sum(array_column($cartItems, 'qty')),
            'customer_name'   => $request->customer_name,
            'customer_phone'  => $request->customer_phone,
            'customer_address'=> $request->customer_address,
            'payment_method'  => 'MTN Mobile Money',
            'payment_ref'     => $paymentRef,
            'status'          => 'confirmed',
        ];

        Order::create([
            'order_number'    => $orderNumber,
            'customer_name'   => $request->customer_name,
            'customer_phone'  => $request->customer_phone,
            'customer_address'=> $request->customer_address,
            'payment_method'  => 'MTN Mobile Money',
            'payment_ref'     => $paymentRef,
            'status'          => 'confirmed',
            'items'           => $cartItems,
            'subtotal'        => $subtotal,
            'shipping'        => 0,
            'total'           => $subtotal,
            'count'           => array_sum(array_column($cartItems, 'qty')),
            'timeline'        => Order::buildTimeline('confirmed'),
        ]);

        session()->forget('cart');

        return redirect()->route('order-confirmed')->with('order', $order);
    }

    // ── helpers ──────────────────────────────────────────────────────────────

    private function buildCart(): array
    {
        $cartItems = [];
        $subtotal  = 0;

        foreach (session('cart', []) as $key => $item) {
            $product = Products::find($item['product_id']);
            if (! $product) {
                continue;
            }
            $lineTotal   = $product['price'] * $item['qty'];
            $subtotal   += $lineTotal;
            $cartItems[] = array_merge($product, [
                'cart_key'      => $key,
                'qty'           => $item['qty'],
                'selected_size' => $item['size'],
                'selected_color'=> $item['color'],
                'line_total'    => $lineTotal,
            ]);
        }

        return [$cartItems, $subtotal];
    }
}
