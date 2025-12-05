<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyShopifyHmac
{

    // $shopDomain = $request->header('X-Shopify-Shop-Domain');
    // $store = Store::where('shop_domain', $shopDomain)->first();

    // if(!$store) {
    //   abort(404, "Store not found");
    // }

    // $request->merge(['store_id' => $store->id]);

    public function handle(Request $request, Closure $next)
    {
        $hmac = $request->query('hmac');

        if (!$hmac) {
            return response("Missing HMAC", 401);
        }

        // Get all query params except hmac
        $data = $request->query();
        unset($data['hmac']);

        // Sort lexicographically
        ksort($data);

        // Build the RFC3986 encoded query string
        $queryString = http_build_query($data, '', '&', PHP_QUERY_RFC3986);

        // Compute HMAC using your Shopify API Secret
        $computed = hash_hmac('sha256', $queryString, env('SHOPIFY_API_SECRET'));

        // Compare securely
        if (!hash_equals($hmac, $computed)) {
            \Log::error("🔥 HMAC Mismatch", [
                'received_hmac' => $hmac,
                'computed_hmac' => $computed,
                'queryString'   => $queryString,
                'data'          => $data,
            ]);

            return abort (401);
        }

        return $next($request);
    }
}
