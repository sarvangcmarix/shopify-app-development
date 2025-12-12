<?php

namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
     public function getProducts()
    {
        $shopData = DB::table('shops')->first();

        if (!$shopData) {
            return "Shop & token not found. Install app again.";
        }

        $shop = $shopData->shop_domain;
        $accessToken = $shopData->access_token;

        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $accessToken
        ])->get("https://{$shop}/admin/api/2024-07/products.json");

        if ($response->status() == 403) {
            return $response->body();
        }

        $products = $response->json()['products'] ?? [];

        return view('shopify.products', compact('products'));
    }
}
