<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ShopController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function products(): View
    {
        return view('pages.products');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function order(): View
    {
        return view('pages.order');
    }
}
