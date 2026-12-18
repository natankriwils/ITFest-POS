<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RedirectController extends Controller
{
    public function home(Request $request)
    {
        if (!auth()->check()) {
            return view('welcome');
        }

        return redirect()->route('dashboard.index');
    }
}

