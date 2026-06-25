<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

class Products
{
    public const COLORS = [
        'Red'    => '#CC0000',
        'Gold'   => '#FFD700',
        'Silver' => '#C0C0C0',
        'Blue'   => '#4169E1',
        'Black'  => '#0a0a0a',
        'White'  => '#FFFFFF',
        'Grey'   => '#808080',
        'Beige'  => '#C4A882',
        'Olive'  => '#556B2F',
    ];

    public const CATEGORIES = [
        'All'       => '',
        'T-Shirts'  => 't-shirts',
        'Pants'     => 'pants',
        'Hats'      => 'hats',
        'Necklaces' => 'necklaces',
    ];

    public static function all(): array
    {
        return Product::orderBy('id')->get()->toArray();
    }

    public static function find(int $id): ?array
    {
        $p = Product::find($id);
        return $p ? $p->toArray() : null;
    }

    public static function newArrivals(): array
    {
        return Product::where('is_new', true)->orderBy('id')->get()->toArray();
    }

    public static function bestSellers(): array
    {
        return Product::where('is_bestseller', true)->orderBy('id')->get()->toArray();
    }

    public static function featured(): array
    {
        return Product::orderBy('id')->take(4)->get()->toArray();
    }

    public static function paginated(
        ?string $category = null,
        ?string $color    = null,
        ?string $size     = null,
        ?string $sort     = null,
        int     $perPage  = 12
    ): LengthAwarePaginator {
        $query = Product::query();

        if ($category && $category !== '') {
            $query->where('category', strtolower($category));
        }

        if ($color && $color !== '') {
            $query->whereJsonContains('color_names', $color);
        }

        if ($size && $size !== '') {
            $query->whereJsonContains('sizes', $size);
        }

        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'popularity':
                $query->orderBy('reviews', 'desc');
                break;
            default:
                $query->orderBy('id', 'desc');
        }

        $page    = (int) (request()->get('page', 1));
        $page    = max(1, $page);
        $total   = $query->count();
        $items   = $query->skip(($page - 1) * $perPage)->take($perPage)->get()->toArray();

        return new LengthAwarePaginator($items, $total, $perPage, $page, [
            'path'  => route('shop'),
            'query' => request()->except('page'),
        ]);
    }

    public static function filter(
        ?string $category = null,
        ?string $color    = null,
        ?string $size     = null,
        ?string $sort     = null
    ): array {
        return self::paginated($category, $color, $size, $sort, 9999)->items();
    }

    public static function related(string $category, int $excludeId, int $limit = 4): array
    {
        return Product::where('category', strtolower($category))
            ->where('id', '!=', $excludeId)
            ->orderBy('id')
            ->take($limit)
            ->get()
            ->toArray();
    }
}
