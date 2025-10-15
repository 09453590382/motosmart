<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Shop\PaymentService;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function processOnlinePayment()
    {
        if (!Auth::check() || Auth::user()->role_id != 2) {
            return redirect()->route('auth.customer.login');
        }
    
        $orderId = session('checkout_order_id');
        $paymentMethod = session('checkout_payment_method');
    
        if (!$orderId || !$paymentMethod) {
            return redirect()->route('checkout.index')->with('error', 'Checkout session expired or invalid.');
        }
    
        try {
            $redirectUrl = null;
    
            switch ($paymentMethod) {
                case 'gcash':
                    $source = $this->paymentService->createGcashSource($orderId);
                    $redirectUrl = $source['data']['attributes']['redirect']['checkout_url'] ?? null;
                    break;
            
                case 'maya':
                    $checkout = $this->paymentService->createCheckoutSession($orderId, 'paymaya'); 
                    $redirectUrl = $checkout['data']['attributes']['checkout_url'] ?? null;
                    break;
            
                case 'paypal':
                    return back()->with('error', 'PayPal not yet implemented.');
                    break;
                    
                default:
                    return back()->with('error', 'Unsupported payment method.');
            }
    
            if ($redirectUrl) {
                return redirect($redirectUrl);
            }
    
            return back()->with('error', 'Unable to process payment at the moment. Please try again.');
    
        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred while processing your payment. Please try again.');
        }
    }
    
    public function paymentSuccess(Request $request)
    {
        $orderId = $request->order_id ?? session('checkout_order_id');

        if ($orderId) {
            $order = Order::find($orderId);

            if ($order && $order->payment_status === 'unpaid') {
                $order->update([
                    'payment_status' => 'paid',
                    'status'         => 'pending',
                    'payment_method' => session('checkout_payment_method'),
                ]);
            }
        }
        session()->forget(['checkout_order_id', 'checkout_payment_method']);
        return redirect()->route('order.index')->with('success', 'Your payment was successful!');
    }
}