<?php

namespace App\Services;

use App\Models\CjProduct;
use App\Models\CjVariant;
use App\Models\CjSyncLog;
use App\Models\Product;
use App\Jobs\DownloadCjImages;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CjProductService
{
    public function __construct(
        private CjApiService    $api,
        private CjPricingService $pricing
    ) {}

    /**
     * Search products from CJ API
     */
    public function search(string $keyword, int $page = 1, int $pageSize = 20): array
    {
        $response = $this->api->searchProducts($keyword, $page, $pageSize);

        if (! ($response['result'] ?? false)) {
            return ['products' => [], 'total' => 0];
        }

        $products = $response['data']['list'] ?? [];

        $importedPids = CjProduct::whereIn('cj_pid', collect($products)->pluck('pid'))->pluck('cj_pid')->toArray();

        foreach ($products as &$p) {
            $p['already_imported'] = in_array($p['pid'], $importedPids);
        }

        return [
            'products' => $products,
            'total'    => $response['data']['total'] ?? 0,
        ];
    }

    /**
     * Import a single CJ product into local DB
     */
    public function import(string $pid, ?int $categoryId = null): CjProduct
    {
        if ($existing = CjProduct::where('cj_pid', $pid)->first()) {
            return $existing;
        }

        $detail = $this->api->getProductDetail($pid);

        if (! ($detail['result'] ?? false) || empty($detail['data'])) {
            CjSyncLog::record('product_import', 'failed', $pid, $detail['message'] ?? 'No data');
            throw new \RuntimeException("Failed to fetch CJ product: {$pid}");
        }

        $data = $detail['data'];

        DB::beginTransaction();
        try {
            $cjPrice   = (float) ($data['sellPrice'] ?? $data['productPrice'] ?? 0);
            $sellPrice = $this->pricing->calculateSellPrice($cjPrice);

            $mainImage = $this->cleanImageUrl($data['productImage'] ?? null);

            // Gallery images
            $gallery = [];
            $imgSet  = $data['productImageSet'] ?? [];
            if (is_string($imgSet)) $imgSet = json_decode($imgSet, true) ?? [];
            foreach ((array) $imgSet as $img) {
                $url = is_string($img) ? $img : ($img['imageUrl'] ?? null);
                if ($url && str_starts_with($url, 'http') && strlen($url) < 600) {
                    $gallery[] = $url;
                    if (count($gallery) >= 8) break;
                }
            }

            $cjProduct = CjProduct::create([
                'cj_pid'        => $pid,
                'category_id'   => $categoryId,
                'name'          => $data['productNameEn'] ?? $data['productName'],
                'slug'          => $this->uniqueSlug($data['productNameEn'] ?? $data['productName']),
                'description'   => strip_tags($data['productDescription'] ?? ''),
                'main_image'    => $mainImage,
                'images'        => $gallery,
                'cj_price'      => $cjPrice,
                'sell_price'    => $sellPrice,
                'sku'           => $data['productSku'] ?? 'CJ-' . $pid,
                'stock'         => 999,
                'category_name' => $data['categoryName'] ?? null,
                'shipping_info' => ['weight' => $data['productWeight'] ?? null],
                'last_synced_at'=> now(),
            ]);

            $this->importVariants($cjProduct, $pid);

            DB::commit();

            CjSyncLog::record('product_import', 'success', $pid, "Imported: {$cjProduct->name}");
            return $cjProduct;

        } catch (\Exception $e) {
            DB::rollBack();
            CjSyncLog::record('product_import', 'failed', $pid, $e->getMessage());
            throw $e;
        }
    }

    /**
     * Import variants for a CJ product
     */
    private function importVariants(CjProduct $cjProduct, string $pid): void
    {
        $response = $this->api->getProductVariants($pid);
        if (! ($response['result'] ?? false)) return;

        foreach ($response['data'] ?? [] as $v) {
            $vid = $v['vid'] ?? null;
            if (!$vid) continue;

            $cjPrice   = (float) ($v['variantSellPrice'] ?? $v['variantPrice'] ?? $cjProduct->cj_price);
            $sellPrice = $this->pricing->calculateSellPrice($cjPrice);

            // Parse size/color from variant name (e.g. "Black 38", "White EU 42")
            $varName = $v['variantNameEn'] ?? $v['variantName'] ?? '';
            $size    = null;
            $color   = null;

            if (preg_match('/\b(EU\s*)?([3-4][0-9](?:\.[05])?)\b/i', $varName, $m)) {
                $size = trim($m[0]);
            }
            if ($size && preg_match('/^(.+?)\s+' . preg_quote($size, '/') . '/i', $varName, $m)) {
                $words = explode(' ', trim($m[1]));
                $c     = implode(' ', array_slice($words, -2));
                if (strlen($c) <= 25 && !is_numeric(trim($c))) $color = $c;
            }

            // Fallback: variantProperty array
            if (!$size || !$color) {
                foreach ((array) ($v['variantProperty'] ?? []) as $prop) {
                    $pn = strtolower($prop['propertyName'] ?? '');
                    $pv = $prop['propertyValueName'] ?? null;
                    if (!$size  && str_contains($pn, 'size'))  $size  = $pv;
                    if (!$color && (str_contains($pn, 'color') || str_contains($pn, 'colour'))) $color = $pv;
                }
            }

            CjVariant::updateOrCreate(
                ['cj_vid' => (string) $vid],
                [
                    'cj_product_id' => $cjProduct->id,
                    'sku'           => $v['variantSku'] ?? 'VAR-' . $vid,
                    'name'          => $varName ?: null,
                    'size'          => $size,
                    'color'         => $color,
                    'image'         => $v['variantImage'] ?? null,
                    'cj_price'      => $cjPrice,
                    'sell_price'    => $sellPrice,
                    'stock'         => (int) ($v['variantStock'] ?? 99),
                    'is_active'     => true,
                ]
            );
        }
    }

    /**
     * Publish CJ product to main products table
     */
    public function publish(CjProduct $cjProduct): Product
    {
        $mainImage = $this->resolveMainImage($cjProduct);

        $gallery = collect($cjProduct->images ?? [])
            ->filter(fn($img) => is_string($img) && str_starts_with($img, 'http'))
            ->values()->take(8)->toArray();

        $pSlug = $cjProduct->slug;
        if (Product::where('slug', $pSlug)->where('id', '!=', $cjProduct->product_id ?? 0)->exists()) {
            $pSlug .= '-' . time();
        }

        $product = Product::updateOrCreate(
            ['sku' => $cjProduct->sku ?? 'CJ-' . $cjProduct->cj_pid],
            [
                'category_id'       => $cjProduct->category_id,
                'name'              => $cjProduct->name,
                'slug'              => $pSlug,
                'short_description' => Str::limit(strip_tags($cjProduct->description ?? ''), 200),
                'full_description'  => $cjProduct->description,
                'price'             => $cjProduct->sell_price,
                'sku'               => $cjProduct->sku ?? 'CJ-' . $cjProduct->cj_pid,
                'stock_quantity'    => 999,
                'main_image'        => $mainImage,
                'gallery_images'    => $gallery,
                'status'            => true,
                'is_featured'       => false,
            ]
        );

        $cjProduct->update(['product_id' => $product->id, 'is_published' => true]);
        return $product;
    }

    private function cleanImageUrl(mixed $raw): ?string
    {
        if (!$raw) return null;
        $s = is_string($raw) ? trim($raw) : json_encode($raw);
        // JSON array string
        if (str_starts_with($s, '[')) {
            foreach (json_decode($s, true) ?? [] as $u) {
                if (is_string($u) && str_starts_with($u, 'http') && strlen($u) < 600) return $u;
            }
        }
        if (str_starts_with($s, 'http') && strlen($s) < 600) return $s;
        // HTML with img tags
        preg_match('/https?:\/\/[^"\s<>]+\.(jpg|jpeg|png|webp)/i', $s, $m);
        return $m[0] ?? null;
    }

    private function resolveMainImage(CjProduct $cjProduct): ?string
    {
        $img = $this->cleanImageUrl($cjProduct->getRawOriginal('main_image') ?? $cjProduct->main_image);
        if ($img) return $img;
        foreach ($cjProduct->images ?? [] as $i) {
            if (is_string($i) && str_starts_with($i, 'http')) return $i;
        }
        return $cjProduct->variants()->whereNotNull('image')->value('image');
    }

    /**
     * Sync stock for all active CJ products
     */
    public function syncStock(): void
    {
        $variants = CjVariant::where('is_active', true)->get();
        $skus     = $variants->pluck('sku')->toArray();

        if (empty($skus)) return;

        // CJ allows max 100 SKUs per request
        foreach (array_chunk($skus, 100) as $chunk) {
            $response = $this->api->getStock($chunk);

            if (! ($response['result'] ?? false)) {
                CjSyncLog::record('stock_sync', 'failed', null, $response['message'] ?? 'Stock sync failed');
                continue;
            }

            foreach ($response['data'] ?? [] as $item) {
                CjVariant::where('sku', $item['sku'])->update(['stock' => (int) $item['stock']]);
            }
        }

        // Disable products where all variants are out of stock
        CjProduct::with('variants')->get()->each(function ($p) {
            $totalStock = $p->variants->sum('stock');
            if ($totalStock === 0) {
                $p->update(['is_active' => false]);
                if ($p->product_id) {
                    Product::where('id', $p->product_id)->update(['status' => false]);
                }
            }
        });

        CjSyncLog::record('stock_sync', 'success', null, 'Stock synced for ' . count($skus) . ' SKUs');
    }

    private function uniqueSlug(string $name): string
    {
        $slug = Str::slug($name);
        $count = CjProduct::where('slug', 'like', "{$slug}%")->count();
        return $count ? "{$slug}-{$count}" : $slug;
    }

    private function extractAttribute(array $variant, string $key): ?string
    {
        $props = $variant['variantProperty'] ?? [];
        foreach ((array) $props as $prop) {
            if (strtolower($prop['propertyName'] ?? '') === $key) {
                return $prop['propertyValueName'] ?? null;
            }
        }
        return null;
    }
}
