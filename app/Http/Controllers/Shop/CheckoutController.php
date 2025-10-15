<?php 

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Customer;
use App\Models\Shop;
use App\Services\Shop\CheckoutService;

class CheckoutController extends Controller
{
    protected CheckoutService $CheckoutService;

    public function __construct(CheckoutService $CheckoutService)
    {
        $this->CheckoutService = $CheckoutService;
    }

    public function buyNow(Request $request)
    {
        $data = $request->validate([
            'product_id'   => 'required|exists:products,product_id',
            'product_name' => 'required|string',
            'image'        => 'nullable|string',
            'price'        => 'required|numeric|min:1',
            'quantity'     => 'required|integer|min:1',
            'discount'     => 'nullable|numeric|min:0',
        ]);

        $orderData = [
            'product_id'   => $data['product_id'],
            'product_name' => $data['product_name'],
            'image'        => $data['image'] ?? null,
            'price'        => $data['price'],
            'discount'     => $data['discount'] ?? 0,
            'quantity'     => $data['quantity'],
            'subtotal'     => $data['price'] * $data['quantity'],
            'delivery_fee' => $request->input('delivery_fee', 0),
        ];

        if (!Auth::check() || Auth::user()->role_id != 2) {
            session(['buy_now' => $orderData]);
            return redirect()->route('auth.customer.login');
        }

        $customer = $this->getCustomer();
        if (!$customer) {
            return back()->with('error', 'Customer profile not found for this user.');
        }

        $orderData['customer_id'] = $customer->customer_id;
        session(['buy_now' => $orderData]);

        return redirect()->route('checkout.checkout');
    }

    public function checkout()
    {
        $order = session('buy_now') ?? session('cart_checkout');

        if (!$order) {
            return redirect()->route('shop.product')->with('error', 'No product selected for checkout.');
        }

        $customer = Auth::check() ? $this->getCustomer() : null;

        if ($customer) {
            if (isset($order['product_id'])) {
                $order = $this->attachCustomerId($order, $customer);
            } else {
                foreach ($order as &$item) {
                    $item['customer_id'] = $customer->customer_id;
                }
            }
            session(['cart_checkout' => $order]);
        }

        $shop = Shop::first();
        $user = Auth::user();

        $customer = Customer::where('user_id', $user->user_id)->first();
        $address = $customer?->addresses()->latest()->first();

        return view('client.pages.checkout.index', compact('order', 'shop', 'address'));
    }

    public function cancelCheckout()
    {
        session()->forget(['buy_now', 'cart_checkout', 'checkout_order_id', 'checkout_payment_method']);
        return redirect()->route('shop.product')->with('info', 'Checkout canceled.');
    }

    public function placeOrder(Request $request)
    {
        $shop = Shop::first();
        $validationResult = $this->validateOrder($request, $shop);
        $order_type = $validationResult['order_type'];

        try {
            $order = $this->CheckoutService->placeCheckout($request, $shop, $order_type);
        } catch (\Exception $e) {
            return redirect()->route('shop.product')
                ->with('error', $e->getMessage());
        }

        if (!$order) {
            return redirect()->route('shop.product')
                ->with('error', 'No product selected for checkout.');
        }

        if ($request->has('pay_later') && $request->pay_later == 'on') {
            $order->payment_method = null;
            $order->payment_status = 'unpaid';
            $order->save();
        }

        session([
            'checkout_order_id' => $order->order_id,
            'checkout_payment_method' => $request->payment_method,
        ]);

        if (!$order->payment_method || $order->payment_method === 'cod') {
            return redirect()->route('order.index')
                ->with('success', 'Order placed successfully!');
        }

        return redirect()->route('payment.processOnline');
    }

    protected function getCustomer()
    {
        return Customer::where('user_id', Auth::id())->first();
    }

    protected function attachCustomerId($order, $customer)
    {
        if ($order && !isset($order['customer_id'])) {
            $order['customer_id'] = $customer->customer_id;
        }
        return $order;
    }

    protected function validateOrder(Request $request, $shop)
    {
        $rules = [
            'delivery_type' => 'required|in:pick-up,deliver',
            'barangay'      => 'required|string',
            'street'        => 'required|string',
            'postal_code'   => 'required|numeric',
        ];
    
        if (!$request->has('pay_later') || $request->pay_later != 'on') {
            $rules['payment_method'] = 'required|in:gcash,maya,cod,paypal';
        }
        $order_type = $shop->service_area; 
    
        if ($shop->service_area === 'nationwide' || $shop->service_area === 'province') {
            $rules['province'] = 'required|string';
            $rules['city']     = 'required|string';
            if ($request->delivery_type === 'pick-up') {
                if (
                    $request->province !== $shop->province ||
                    $request->city !== $shop->city
                ) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'delivery_type' => 'Pick-up is not allowed.',
                    ]);
                }
            }
        } elseif ($shop->service_area === 'local') {
            $request->merge([
                'province' => $shop->province,
                'city'     => $shop->city,
            ]);
        }
        $validated = $request->validate($rules);
        return [
            'validated'  => $validated,
            'order_type' => $order_type,
        ];
    } 
}
