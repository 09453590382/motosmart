<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Announcement;
use App\Models\Product;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with(['product', 'discount.product'])->latest()->get();

        return view('admin.pages.announcement.index', compact('announcements'));
    }

    public function form()
    {
        $products = Product::all();

        return view('admin.pages.announcement.create', compact('products'));
    }
}
