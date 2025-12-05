<?php

namespace App\Services;

use App\Models\Store;
use PHPShopify\ShopifySDK;

class ShopifyService
{
    public function getClient($shop)
    {
        // Clean shop domain
        $domain = str_replace(['https://','http://','/'], '', $shop);

        // Get store
        $store = Store::where('domain', 'LIKE', "%{$domain}%")->first();

        if(!$store){
            throw new \Exception("Store not found in DB");
        }

        // Shopify SDK config
        $config = [
            'ShopUrl'     => $store->domain,
            'AccessToken' => $store->access_token,
            'ApiVersion'  => '2025-10', 
        ];

        return new ShopifySDK($config);
    }
}
