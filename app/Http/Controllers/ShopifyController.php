<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Store;
use App\Services\GraphQLService;

class ShopifyController extends Controller
{
    /**
     * Fetch products from Shopify using GraphQL
     */
    public function products(Request $request)
    {
        // Find store (for now assume single store)
        $store = Store::first();

        if (!$store) {
            return response()->json(['error' => 'Store not found'], 404);
        }

        // GraphQL query
        $query = '
        {
            products(first: 20) {
                edges {
                    node {
                        id
                        title
                        status
                    }
                }
            }
        }
        ';

        // Execute query
        $response = GraphQLService::query($store, $query);

        if (isset($response['errors'])) {
            return response()->json([
                'error' => 'Shopify GraphQL Error',
                'details' => $response['errors']
            ], 400);
        }

        // Extract products
        $products = $response['data']['products']['edges'] ?? [];

        return response()->json($products);
    }
}
