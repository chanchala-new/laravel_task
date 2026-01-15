<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SellerController;
Route::get('/admin/login', function () {
    return view('login');
});



Route::get('/add-seller', function () {
    return view('add_seller');
});
Route::get('/sellers-List', [SellerController::class, 'ShowList']);
Route::get('/seller/login', function() {
    return view('seller_login');
});


?>
 