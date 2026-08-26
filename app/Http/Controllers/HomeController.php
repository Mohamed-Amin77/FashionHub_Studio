<?php

namespace App\Http\Controllers;

use App\Models\FaqCategory;
use App\Models\NewsItem;
use App\Models\Product;
use App\Models\User;

class HomeController extends Controller
{
    // Startpagina met faq, gebruikers, nieuws en producten
    public function index()
    {
        $faqCategories = FaqCategory::with('faqs')->get();
        $users         = User::latest()->take(12)->get();
        $newsItems     = NewsItem::latest()->paginate(3);
        $products      = Product::all();

        return view('welcome', compact('faqCategories', 'users', 'newsItems', 'products'));
    }
}
