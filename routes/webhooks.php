<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopifyWebhookController;

// TODO shop auth middleware
Route::group(['prefix' => 'webhook'], function () {

    // TODO shopify webhook verification middleware
    Route::group(['prefix' => 'shopify'], function () {
        Route::post('/orders/create', [ShopifyWebhookController::class, 'handleNewOrder']);
    });
    
});

