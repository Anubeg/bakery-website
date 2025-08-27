<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth')->only('home');
    }

    /**
     * Show the application homepage.
     */
    public function index()
    {
        return view('welcome');
    }

    /**
     * Show the application dashboard for authenticated users.
     */
    public function home()
    {
        return view('admin.dashboard');
    }

    /**
     * Show the about page.
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Show the products page.
     */
    public function products()
    {
        $products = Product::where('is_available', true)->get();
        return view('products', compact('products'));
    }
}