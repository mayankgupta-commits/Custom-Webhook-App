<?php

use Illuminate\Support\Facades\Route;

Route::get('/app-ui', function () {
    return view('app');
});

Route::get('/test-event', function () {
    broadcast(new \App\Events\OrderCreated(["test" => "OK"]));
    return "Sent!";
});
