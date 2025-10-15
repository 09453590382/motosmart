<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shop;

class ContactController extends Controller
{
    public function index()
    {
        $shop = Shop::first();
        return view('client.pages.contact.index', compact('shop'));
    }
}
