<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Store;   // ⬅ ADD THIS

class AuthController extends Controller
{
    public function install(Request $request)
    {
        $shop = $request->query('shop');
        
        $redirectUri = urlencode(env('SHOPIFY_REDIRECT'));   // FIX

        $installUrl = "https://{$shop}/admin/oauth/authorize" .
            "?client_id=" . env('SHOPIFY_API_KEY') .
            "&scope=" . env('SHOPIFY_SCOPES') .
            "&redirect_uri={$redirectUri}" . 
            "&state=12345";

        return redirect()->away($installUrl);
    }


    public function callback(Request $request)
    {
        // Step 1: Exchange code for access token
        $response = Http::post("https://{$request->shop}/admin/oauth/access_token", [
            'client_id'     => env('SHOPIFY_API_KEY'),
            'client_secret' => env('SHOPIFY_API_SECRET'),
            'code'          => $request->code,
        ]);

        if (!$response->ok() || !isset($response['access_token'])) {
            abort(401, 'Failed to get access token');
        }

        $accessToken = $response['access_token'];

        // Step 2: Save shop + token
        Store::updateOrCreate(
            ['domain' => $request->shop],
            ['access_token' => $accessToken]
        );

        
        $client = new \PHPShopify\ShopifySDK([
            'ShopUrl'     => $request->shop,
            'AccessToken' => $accessToken,
            'ApiVersion'  => '2025-01',
        ]);

        $client->Webhook->post([
            "topic" => "orders/create",
            "address" => env('APP_URL')."/webhook/orders/create",
            "format" => "json"
        ]);


        // Step 3: Redirect back
        return redirect("https://{$request->shop}/admin/apps/");
    }
}
