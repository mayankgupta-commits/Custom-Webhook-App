<?php
namespace App\Services\Shopify;

use Illuminate\Support\Facades\Http;
use App\Models\Store;

class GraphQLService
{
    public static function query(Store $store, string $query, array $variables = [])
    {
        $endpoint = "https://{$store->domain}/admin/api/2025-10/graphql.json";

        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $store->access_token,
            'Content-Type' => 'application/json',
        ])->post($endpoint, [
            'query'     => $query,
            'variables' => $variables,
        ]);

        if (!$response->ok()) {
            throw new \Exception("GraphQL Error: " . $response->body());
        }

        return $response->json();
    }
}

