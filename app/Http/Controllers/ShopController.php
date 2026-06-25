<?php

namespace App\Http\Controllers;

use App\Support\Products;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category', '');
        $color    = $request->query('color', '');
        $size     = $request->query('size', '');
        $sort     = $request->query('sort', 'newest');

        $products = Products::paginated($category, $color, $size, $sort, 12);

        return view('pages.shop', [
            'products'   => $products,
            'categories' => Products::CATEGORIES,
            'colors'     => Products::COLORS,
            'sizes'      => ['S', 'M', 'L', 'XL', 'XXL', 'One Size'],
            'activeCategory' => $category,
            'activeColor'    => $color,
            'activeSize'     => $size,
            'activeSort'     => $sort,
        ]);
    }

    public function show(int $id)
    {
        $product = Products::find($id);

        abort_unless($product, 404);

        $related = Products::related($product['category'], $id, 4);

        return view('pages.product', compact('product', 'related'));
    }
}
