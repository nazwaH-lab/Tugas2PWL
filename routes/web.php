<?php

use Illuminate\Support\Facades\Route;
use App\Models\Loan;

Route::get('/', function () {
    return view('welcome');
});

// 🔥 ROUTE TEST RELASI
Route::get('/test', function () {
    $loan = Loan::with(
        'user',
        'details.book.category',
        'details.book.bookshelves',
        'details.return'
    )->first();

    return response()->json($loan);
});