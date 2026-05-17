<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Models\CjSyncLog;

class CjApiService
{
    private string $baseUrl;
    private string $email;
    private string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('cj.base_url');
        $this->email   = config('cj.email');
        $this->apiKey  = config('cj.api_key');
    }

    // ─── Authentication ────────────────────────────────────────────────────────

    /**
     * Get access token — cached for 23 hours (CJ tokens expire in 24h)
     */
    public function getToken(): string
    {
        return Cache::remember('cj_access_token', now()->addHours(23), function () {
            $response = Http::timeout(12)
                        ->withOptions(['verify' => false, 'connect_timeout' => 5])
                        ->post("{$this->baseUrl}/authentication/getAccessToken", [
                'email'  => $this->email,
                'password' => $this->apiKey,
            ]);

            $data = $response->json();

            if (! ($data['result'] ?? false)) {
                Log::error('CJ Auth failed', $data);
                CjSyncLog::record('auth', 'failed', null, $data['message'] ?? 'Auth failed');
                throw new \RuntimeException('CJ API authentication failed: ' . ($data['message'] ?? 'Unknown error'));
            }

            return $data['data']['accessToken'];
        });
    }

    // ─── Core HTTP helpers ─────────────────────────────────────────────────────

    private function get(string $endpoint, array $params = []): array
    {
        return $this->request('GET', $endpoint, $params);
    }

    private function post(string $endpoint, array $body = []): array
    {
        return $this->request('POST', $endpoint, $body);
    }

    private function request(string $method, string $endpoint, array $data = [], int $retries = 1): array
    {
        $url = "{$this->baseUrl}{$endpoint}";

        for ($attempt = 0; $attempt <= $retries; $attempt++) {
            try {
                // CJ API uses 'CJ-Access-Token' header, NOT Bearer token
                // Use a modest request timeout and a short connect timeout so slow remote calls
                // don't cause the PHP process to exceed max execution time.
                $http = Http::withHeaders(['CJ-Access-Token' => $this->getToken()])
                            ->timeout(12)
                            ->withOptions(['verify' => false, 'connect_timeout' => 5]);

                $response = $method === 'GET'
                    ? $http->get($url, $data)
                    : $http->post($url, $data);

                if ($response->status() === 401 && $attempt < $retries) {
                    Cache::forget('cj_access_token');
                    continue;
                }

                $json = $response->json();

                if (! ($json['result'] ?? false)) {
                    Log::warning("CJ API error [{$endpoint}]", $json);
                }

                return $json ?? [];

            } catch (\Exception $e) {
                Log::error("CJ API exception [{$endpoint}] attempt {$attempt}", ['error' => $e->getMessage()]);
                if ($attempt === $retries) throw $e;
                sleep(1);
            }
        }

        return ['result' => false, 'message' => 'Max retries exceeded'];
    }

    // ─── Product APIs ──────────────────────────────────────────────────────────

    /**
     * Search products from CJ catalog
     */
    public function searchProducts(string $keyword, int $page = 1, int $pageSize = 20): array
    {
        return $this->get('/product/list', [
            'productNameEn' => $keyword,
            'pageNum'       => $page,
            'pageSize'      => $pageSize,
        ]);
    }

    /**
     * Get full product detail by CJ product ID
     */
    public function getProductDetail(string $pid): array
    {
        return $this->get('/product/query', ['pid' => $pid]);
    }

    /**
     * Get product variants
     */
    public function getProductVariants(string $pid): array
    {
        return $this->get('/product/variant/query', ['pid' => $pid]);
    }

    /**
     * Get stock for a list of SKUs
     */
    public function getStock(array $skus): array
    {
        return $this->post('/product/stock/queryBySkus', ['skus' => $skus]);
    }

    // ─── Order APIs ────────────────────────────────────────────────────────────

    /**
     * Submit order to CJ
     */
    public function createOrder(array $orderData): array
    {
        return $this->post('/shopping/order/createOrderV2', $orderData);
    }

    /**
     * Get order status from CJ
     */
    public function getOrderDetail(string $cjOrderId): array
    {
        return $this->get('/shopping/order/getOrderDetail', ['orderId' => $cjOrderId]);
    }

    /**
     * Get tracking info
     */
    public function getTracking(string $cjOrderId): array
    {
        return $this->get('/shopping/order/getTrackingInfo', ['orderId' => $cjOrderId]);
    }

    // ─── Shipping APIs ─────────────────────────────────────────────────────────

    /**
     * Get shipping estimate for a product
     */
    public function getShippingCost(string $pid, string $countryCode = 'IN', int $quantity = 1): array
    {
        return $this->get('/logistic/freightCalculate', [
            'pid'         => $pid,
            'country'     => $countryCode,
            'quantity'    => $quantity,
        ]);
    }
}
