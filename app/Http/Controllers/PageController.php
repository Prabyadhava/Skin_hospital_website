<?php

namespace App\Http\Controllers;

use App\Support\Clinic;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', ['treatments' => Clinic::featured()]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function services(): View
    {
        return view('pages.services', ['treatments' => Clinic::treatments()]);
    }

    public function comingSoon(): View
    {
        return view('pages.coming-soon');
    }
}
