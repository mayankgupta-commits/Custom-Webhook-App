<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\OrderCreated;   // ✅ correct import
use App\Models\Store;
use Illuminate\Support\Facades\Log;


// replace with php shopify 

class ShopifyWebhookController extends Controller
{

    public function handleNewOrder(Request $request)
    {

        $order = $request->all();

        Log::channel('webhooks')->info('Received new order webhook', $order);

        broadcast(new OrderCreated($request->store_id, $order));

        return response("OK", 200);
    }

}
