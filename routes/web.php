<?php

use App\Events\OrderCreated;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('app');
});


Route::get('/test-pusher', function () {
    broadcast(new OrderCreated([]));
});
