<?php

namespace App\Jobs;

use App\Models\CjProduct;
use App\Models\CjSyncLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DownloadCjImages implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 120;

    public function __construct(private int $cjProductId) {}

    public function handle(): void
    {
        $cjProduct = CjProduct::find($this->cjProductId);
        if (! $cjProduct) return;

        $dir = public_path('assets/images/cj-products');
        if (! is_dir($dir)) mkdir($dir, 0755, true);

        // Download main image
        if ($cjProduct->main_image && str_starts_with($cjProduct->main_image, 'http')) {
            $filename = $this->downloadImage($cjProduct->main_image, $dir);
            if ($filename) {
                $cjProduct->update(['main_image' => $filename]);
            }
        }

        // Download gallery images
        $images    = $cjProduct->images ?? [];
        $localImgs = [];

        foreach ($images as $url) {
            if (is_string($url) && str_starts_with($url, 'http')) {
                $filename = $this->downloadImage($url, $dir);
                if ($filename) $localImgs[] = $filename;
            }
        }

        if (! empty($localImgs)) {
            $cjProduct->update(['images' => $localImgs]);
        }

        CjSyncLog::record('image_download', 'success', (string) $cjProduct->cj_pid, 'Images downloaded');
    }

    private function downloadImage(string $url, string $dir): ?string
    {
        try {
            $response = Http::timeout(30)->get($url);
            if (! $response->successful()) return null;

            $ext      = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
            $filename = 'cj_' . md5($url) . '.' . $ext;
            $path     = $dir . DIRECTORY_SEPARATOR . $filename;

            file_put_contents($path, $response->body());

            return $filename;
        } catch (\Exception $e) {
            Log::warning("CJ image download failed: {$url}", ['error' => $e->getMessage()]);
            return null;
        }
    }

    public function failed(\Throwable $e): void
    {
        CjSyncLog::record('image_download', 'failed', (string) $this->cjProductId, $e->getMessage());
    }
}
