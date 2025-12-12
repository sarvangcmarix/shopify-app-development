<?php

namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ShopifyController extends Controller
{
    public function install(Request $request)
    {
        $shop = $request->query('shop');
        $apiKey = env('SHOPIFY_API_KEY');
        $scopes = env('SHOPIFY_SCOPES');
        $redirectUri = env('SHOPIFY_APP_URL') . '/auth/callback';

        $installUrl = "https://{$shop}/admin/oauth/authorize?client_id={$apiKey}&scope={$scopes}&redirect_uri={$redirectUri}";
        // dd($installUrl);

        return redirect($installUrl);

    }

    public function callback(Request $request)
    {
        $code = $request->query('code');
        $shop = $request->query('shop');
        $apiKey = env('SHOPIFY_API_KEY');
        $apiSecret = env('SHOPIFY_API_SECRET');

        // Get access token
        // dd("https://{$shop}/admin/oauth/access_token");
        $response = Http::asForm()->post("https://{$shop}/admin/oauth/access_token", [
            'client_id' => $apiKey,
            'client_secret' => $apiSecret,
            'code' => $code,
        ]);

        $accessToken = $response->json()['access_token'];

        // Save $shop and $accessToken to database
        DB::table('shops')->updateOrInsert(['shop_domain' => $shop], ['access_token' => $accessToken]);

        return "App installed successfully! Access Token: {$accessToken}";
    }

    public function home()
    {
        return view('shopify.home');
    }
}