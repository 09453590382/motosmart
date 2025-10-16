<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Admin\ProductService;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function __construct(protected ProductService $productService) {}

    public function index(Request $request)
    {
        try {
            $products = $this->productService->getProductsWithFilters($request);
            $cards    = $this->productService->getCards();
            $search   = $request->input('search');

            return view('admin.pages.product.index', compact('products', 'cards', 'search'));
        } catch (\Throwable $e) {
            report($e);
            return response()->view('error.admin500');
        }
    }

    public function create()
    {
        try {
            $categories = Category::orderBy('name')->get(['category_id', 'name']);
            return view('admin.pages.product.create', compact('categories'));
        } catch (\Throwable $e) {
            report($e);
            return response()->view('error.admin500');
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'category_id'   => 'required|exists:categories,category_id',
            'cost_price'    => 'required|numeric',
            'sale_price'    => 'required|numeric|gte:cost_price',
            'quantity'      => 'required|integer',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'reorder_level' => 'nullable|integer|min:0',
        ]);

        try {
            $this->productService->createProduct($request);
            return redirect()->route('admin.product.create')
                ->with('success_redirect', 'Product published successfully!');
        } catch (\Throwable $e) {
            report($e);
            return response()->view('error.admin500');
        }
    }

    public function status($id)
    {
        try {
            $product = Product::findOrFail($id);
            $updated = $this->productService->toggleStatus($product);

            return back()->with('success', "Product status changed to {$updated->status}.");
        } catch (\Throwable $e) {
            report($e);
            return response()->view('error.admin500');
        }
    }

    public function show($id, Request $request)
    {
        try {
            $product = Product::findOrFail($id);
            $full = $request->query('full');
            $insights = $this->productService->calculateProductInsights($product, $full);
    
            return view('admin.pages.product.show', array_merge(['product' => $product, 'full' => $full], $insights));
        } catch (\Exception) {
            return response()->view('error.admin500');
        }
    }

    public function discount($id, Request $request)
    {
        $request->validate([
            'discount_percent' => 'required|numeric|min:0|max:100',
            'start_date' => 'required|date',
            'expiry_date' => 'required|date|after_or_equal:start_date',
        ]);

        try {
            $product = Product::findOrFail($id);
            $this->productService->applyDiscount($product, $request);

            return redirect()->back()->with('success', 'Discount applied successfully.');
        } catch (\Throwable $e) {
            report($e);
            return response()->view('error.admin500');
        }
    }
}
