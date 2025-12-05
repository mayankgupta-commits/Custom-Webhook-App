<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShopifyController;
use App\Http\Controllers\ShopifyTestController;

Route::get('/auth/install', [AuthController::class, 'install']);

Route::get('/auth/callback', [AuthController::class, 'callback'])
    ->middleware('verify.shopify.hmac');

Route::get('/shopify/products', [ShopifyController::class, 'products']);
Route::get('/test/products', [ShopifyTestController::class, 'products']);
