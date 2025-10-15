<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shop;

class FooterController extends Controller
{
    public function helpCenter()
    {
        $shop = Shop::first();
        return view('client.pages.footer.help-center', compact('shop'));
    }

    public function getStart()
    {
        $shop = Shop::first();
        return view('client.pages.footer.help.getting-started', compact('shop'));
    }

    public function paymentMethods()
    {
        $shop = Shop::first();
        return view('client.pages.footer.payment-methods', compact('shop'));
    }

    public function shippingDelivery()
    {
        $shops = Shop::where('enable_direct_buy', true)
        ->orderByRaw("FIELD(service_area, 'nationwide', 'province', 'local')")
        ->get();
        return view('client.pages.footer.shipping-delivery', compact('shops'));
    }

    public function aboutUs()
    {
        $shop = Shop::first();
        return view('client.pages.footer.about-us', compact('shop'));
    }
}
