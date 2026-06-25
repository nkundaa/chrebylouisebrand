<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Support\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // ── Auth ──────────────────────────────────────────────────────────────────

    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($request->username === 'admin' && $request->password === 'admin123') {
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['login' => 'Invalid credentials.']);
    }

    public function logout()
    {
        session()->forget('admin_logged_in');
        return redirect()->route('admin.login');
    }

    // ── Dashboard ─────────────────────────────────────────────────────────────

    public function dashboard()
    {
        $totalProducts  = Product::count();
        $totalStock     = Product::where('in_stock', true)->count();
        $newArrivals    = Product::where('is_new', true)->count();
        $bestSellers    = Product::where('is_bestseller', true)->count();
        $categories     = Product::selectRaw('category, count(*) as count')
            ->groupBy('category')->pluck('count', 'category');
        $recentProducts = Product::latest()->take(5)->get();

        $now      = now();
        $weekStart = (clone $now)->startOfWeek();
        $monthStart = (clone $now)->startOfMonth();

        $ordersThisWeek   = Order::where('created_at', '>=', $weekStart)->get();
        $ordersThisMonth  = Order::where('created_at', '>=', $monthStart)->get();
        $totalOrders      = Order::count();

        $ordersWeekCount  = $ordersThisWeek->count();
        $ordersWeekRevenue= $ordersThisWeek->sum('total');
        $ordersMonthCount = $ordersThisMonth->count();
        $ordersMonthRevenue= $ordersThisMonth->sum('total');
        $totalRevenue     = Order::sum('total');

        $customersWeek  = Order::where('created_at', '>=', $weekStart)
            ->distinct('customer_phone')->count('customer_phone');
        $customersMonth = Order::where('created_at', '>=', $monthStart)
            ->distinct('customer_phone')->count('customer_phone');
        $totalCustomers = Order::distinct('customer_phone')->count('customer_phone');

        $recentOrders   = Order::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProducts', 'totalStock', 'newArrivals', 'bestSellers',
            'categories', 'recentProducts',
            'ordersWeekCount', 'ordersWeekRevenue',
            'ordersMonthCount', 'ordersMonthRevenue',
            'totalOrders', 'totalRevenue',
            'customersWeek', 'customersMonth', 'totalCustomers',
            'recentOrders',
        ));
    }

    // ── Product CRUD ──────────────────────────────────────────────────────────

    public function products()
    {
        $products = Product::orderBy('id', 'desc')->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request, null, true);

        $data['colors']      = $this->parseList($data['colors'] ?? null) ?? ['#0a0a0a'];
        $data['color_names'] = $this->parseList($data['color_names'] ?? null) ?? ['Black'];
        $data['sizes']       = $this->parseList($data['sizes'] ?? null) ?? ['One Size'];
        $data['in_stock']    = $request->has('in_stock');
        $data['is_new']      = $request->has('is_new');
        $data['is_bestseller'] = $request->has('is_bestseller');

        $data['image']  = $this->handleImageUpload($request);
        $data['images'] = $this->handleGalleryUpload($request);

        if (!$data['image']) $data['image'] = 'https://placehold.co/600x700?text=No+Image';
        if (!$data['images']) $data['images'] = [$data['image']];

        unset($data['image_url'], $data['gallery']);

        Product::create($data);

        return redirect()->route('admin.products')->with('success', 'Product created.');
    }

    public function edit(int $id)
    {
        $product = Product::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, int $id)
    {
        $product = Product::findOrFail($id);
        $data    = $this->validateProduct($request, $id, false);

        $data['colors']      = $this->parseList($data['colors'] ?? null) ?? ['#0a0a0a'];
        $data['color_names'] = $this->parseList($data['color_names'] ?? null) ?? ['Black'];
        $data['sizes']       = $this->parseList($data['sizes'] ?? null) ?? ['One Size'];
        $data['in_stock']    = $request->has('in_stock');
        $data['is_new']      = $request->has('is_new');
        $data['is_bestseller'] = $request->has('is_bestseller');

        $uploadedImage = $this->handleImageUpload($request);
        if ($uploadedImage !== null) {
            $data['image'] = $uploadedImage;
        }

        $uploadedGallery = $this->handleGalleryUpload($request);
        if ($uploadedGallery !== null) {
            $data['images'] = $uploadedGallery;
        }

        unset($data['image_url'], $data['gallery']);

        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Product updated.');
    }

    public function destroy(int $id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->route('admin.products')->with('success', 'Product deleted.');
    }

    // ── helpers ───────────────────────────────────────────────────────────────

    private function validateProduct(Request $request, ?int $ignoreId = null, bool $isCreate = false): array
    {
        $imageRule = $isCreate ? 'nullable' : 'nullable';

        return $request->validate([
            'name'         => 'required|string|max:255',
            'price'        => 'required|integer|min:0',
            'rating'       => 'nullable|numeric|min:0|max:5',
            'reviews'      => 'nullable|integer|min:0',
            'category'     => 'required|in:t-shirts,pants,hats,necklaces',
            'colors'       => 'nullable|string',
            'color_names'  => 'nullable|string',
            'sizes'        => 'nullable|string',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'image_url'    => 'nullable|string|max:500',
            'images'       => 'nullable|string',
            'gallery'      => 'nullable|array',
            'gallery.*'    => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'description'  => 'required|string|max:2000',
            'gradient'     => 'nullable|string|max:255',
        ]);
    }

    private function handleImageUpload(Request $request): ?string
    {
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            return url('storage/' . $path);
        }

        if ($request->filled('image_url')) {
            return $request->image_url;
        }

        return null;
    }

    private function parseList(?string $value): ?array
    {
        if (!$value || $value === 'null' || trim($value) === '') return null;
        return array_map('trim', explode(',', $value));
    }

    private function handleGalleryUpload(Request $request): ?array
    {
        if ($request->hasFile('gallery')) {
            $urls = [];
            foreach ($request->file('gallery') as $file) {
                $path = $file->store('products', 'public');
                $urls[] = url('storage/' . $path);
            }
            return $urls;
        }

        if ($request->filled('images')) {
            $urls = explode("\n", str_replace("\r", '', $request->images));
            return array_map('trim', $urls);
        }

        return null;
    }
}
