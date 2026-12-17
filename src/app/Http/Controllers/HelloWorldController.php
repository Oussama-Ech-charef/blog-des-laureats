<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HelloWorldController extends Controller
{
    public function index(): view {
        return view('hello', [
            'phpVersion' => PHP_VERSION,
            'laravelVersion' => app()->version(),
        ]);
    }
}
