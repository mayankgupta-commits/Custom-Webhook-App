<?php

namespace App\Http\Controllers;

use App\Services\ShopifyService;

class ShopifyTestController extends Controller
{
    public function products()
    {
        $shop = request()->shop;

        if (!$shop) {
            return response()->json(['error' => 'Missing ?shop=yourstore.myshopify.com'], 400);
        }

        $client = (new ShopifyService())->getClient($shop);

        $products = $client->Product->get();

        return response()->json($products);
    }
}
