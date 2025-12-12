<?php

namespace App\Services;

use Shopify\Auth\Session;
use Shopify\Clients\Rest as ShopifyClient;
use Shopify\Context;
use Shopify\Auth\SessionStorage;

class ShopifyService
{
    protected $apiKey;
    protected $apiSecretKey;

    public function __construct()
    {
        $this->apiKey = env('SHOPIFY_API_KEY');
        $this->apiSecretKey = env('SHOPIFY_API_SECRET');
    }

    public function createClient($shop, $accessToken)
    {
        // Initialize Shopify Context if not already done
        if (!Context::$API_KEY) {
            Context::initialize(
                apiKey: $this->apiKey,
                apiSecretKey: $this->apiSecretKey,
                scopes: explode(',', env('SHOPIFY_SCOPES', '')),
                hostName: env('SHOPIFY_APP_URL', 'http://localhost:8000'),
                sessionStorage: new class implements SessionStorage {
                    public function loadSession(string $sessionId): ?Session { return null; }
                    public function storeSession(Session $session): bool { return true; }
                    public function deleteSession(string $sessionId): bool { return true; }
                    public function deleteAllSessions(): bool { return true; }
                },
                isPrivateApp: false,
            );
        }

        return new ShopifyClient(domain: $shop, accessToken: $accessToken);
    }

    public function getShopData($shop, $accessToken)
    {
        $client = $this->createClient($shop, $accessToken);
        return $client->get('shop');
    }

    public function getProducts($shop, $accessToken, $params = [])
    {
        $client = $this->createClient($shop, $accessToken);
        return $client->get('products', $params);
    }
}
