<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Services\Shop\ShopService;
use App\Services\Shop\ChatService;
use App\Services\Shop\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;
use App\Models\Shop;

class ShopController extends Controller
{
    protected $shopService;
    protected $chatService;
    protected $productDetailsService;

    public function __construct(ShopService $shopService, ChatService $chatService, ProductService $productDetailsService)
    {
        $this->shopService = $shopService;
        $this->chatService = $chatService;
        $this->productDetailsService = $productDetailsService;
    }

    public function index()
    {
        try {
            $path = public_path('motorcycle/MotorcycleData.json');
            $brands = [];
            
            if (file_exists($path)) {
                $json = file_get_contents($path);
                $brands = json_decode($json, true);
            }
            $categories = Category::all();
            $chatData = $this->chatService->getMessagesWithAdmin();
            $shop = Shop::first();
            return view('client.pages.shop.index', array_merge(compact('categories','brands', 'shop'),$chatData));
            
        } catch (\Exception) {
            abort(500);
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'receiver_id' => 'required|exists:users,user_id',
                'content' => 'required|string|max:1000',
            ]);

            $this->chatService->sendMessage($request->receiver_id, $request->content);

            return back()->with('chat_open', true);
        } catch (\Exception) {
            return response()->view('error.shop500');
        }
    }

    public function products(Request $request)
    {
        try {
            $products = $this->shopService->getProducts($request->all());
            return response()->json($products);
        } catch (\Exception) {
            return response()->view('error.shop500');
        }
    }

    public function showDetails($product_id, Request $request)
    {
        try {
            $data = $this->productDetailsService->getProductDetails(
                $product_id,
                $request->has('fullDescription')
            );
    
            return view('client.pages.shop.details', $data);
        } catch (\Exception) {
            return response()->view('error.shop500');
        }
    }
}