<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shop;
use Illuminate\Support\Facades\Session;
use App\Services\Auth\StoreRegisterService;

class RegisterController extends Controller
{
    protected $registerService;

    public function __construct(StoreRegisterService $registerService)
    {
        $this->registerService = $registerService;
    }

    public function index()
    {
        $shop = Shop::first();
        return view('client.auth.register', compact('shop'));
    }

    public function register(Request $request)
    {
        $step = Session::get('register_step', 'email');

        switch ($step) {
            case 'email':
                return $this->handleEmailStep($request);
            case 'otp':
                return $this->handleOtpStep($request);
            case 'password':
                return $this->handlePasswordStep($request);
            default:
                return back()->withErrors(['error' => 'Unexpected error occurred.']);
        }
    }

    protected function handleEmailStep(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
        ]);

        $this->registerService->sendOtp($request->email);

        return back()->with('status', 'OTP sent to your email.');
    }

    protected function handleOtpStep(Request $request)
    {
        $request->validate(['otp' => 'required']);

        if (!$this->registerService->verifyOtp($request->otp)) {
            return back()->withErrors(['otp' => 'Invalid OTP']);
        }

        Session::put('register_step', 'password');

        return back()->with('status', 'OTP verified. Please create your password.');
    }

    protected function handlePasswordStep(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = $this->registerService->createUser($request->password);
        
        $sessions = $request->only(['buy_now', 'wishlist_pending', 'cart_pending', 'booking_pending']);
            $request->session()->regenerate(true);
            foreach ($sessions as $key => $value) {
                if ($value !== null) {
                    $request->session()->put($key, $value);
                }
            }
     
        return redirect()->route('auth.customer.login');
    }

    public function resendOtp()
    {
        if (!Session::has('register_email')) {
            return redirect()->back()->withErrors([
                'email' => 'No email found in session. Please start over.'
            ]);
        }

        $this->registerService->resendOtp();

        return back()->with('success', 'A new OTP has been sent to your email.');
    }
}
