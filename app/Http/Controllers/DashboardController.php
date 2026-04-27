<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        // Baris ini menyuruh sistem untuk mencari file view bernama 'dashboard'
        return view('dashboard');
    }
}
