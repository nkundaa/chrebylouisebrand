<?php

namespace App\Http\Controllers;

use App\Support\Products;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $ids      = session('wishlist', []);
        $products = array_values(array_filter(
            Products::all(),
            fn ($p) => in_array($p['id'], $ids)
        ));

        return view('pages.wishlist', compact('products'));
    }

    public function add(Request $request)
    {
        $request->validate(['product_id' => 'required|integer']);

        $product  = Products::find((int) $request->product_id);
        abort_unless($product, 404);

        $wishlist = session('wishlist', []);

        if (! in_array($product['id'], $wishlist)) {
            $wishlist[] = $product['id'];
            session(['wishlist' => $wishlist]);
            $msg = 'Added "' . $product['name'] . '" to your wishlist.';
        } else {
            $msg = '"' . $product['name'] . '" is already in your wishlist.';
        }

        return redirect()->back()->with('success', $msg);
    }

    public function remove(Request $request)
    {
        $request->validate(['product_id' => 'required|integer']);

        $wishlist = session('wishlist', []);
        $wishlist = array_values(array_diff($wishlist, [(int) $request->product_id]));
        session(['wishlist' => $wishlist]);

        return redirect()->back()->with('success', 'Item removed from wishlist.');
    }

    public function moveAllToBag()
    {
        $ids  = session('wishlist', []);
        $cart = session('cart', []);

        foreach ($ids as $id) {
            $product = Products::find($id);
            if (! $product) {
                continue;
            }
            $size  = $product['sizes'][1] ?? ($product['sizes'][0] ?? 'M');
            $color = $product['color_names'][0] ?? 'Black';
            $key   = $id . '_' . $size . '_' . $color;

            $cart[$key] = [
                'product_id' => $id,
                'size'       => $size,
                'color'      => $color,
                'qty'        => ($cart[$key]['qty'] ?? 0) + 1,
            ];
        }

        session(['cart' => $cart]);
        session()->forget('wishlist');

        return redirect()->route('cart')->with('success', 'All wishlist items moved to your bag!');
    }
}
