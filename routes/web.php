<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController; // Wajib didaftarkan di atas!
// Jika user mengakses URL kosong (/), panggil fungsi index di DashboardController
Route::get('/', [DashboardController::class, 'index']);
