<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CjProduct;
use App\Models\CjSyncLog;
use App\Services\CjProductService;
use App\Jobs\SyncCjStock;
use Illuminate\Http\Request;

class CjProductController extends Controller
{
    public function __construct(private CjProductService $service) {}

    /** CJ Products list */
    public function index()
    {
        $products = CjProduct::with('category')
            ->latest()
            ->paginate(20);

        $stats = [
            'total'     => CjProduct::count(),
            'published' => CjProduct::where('is_published', true)->count(),
            'inactive'  => CjProduct::where('is_active', false)->count(),
        ];

        return view('admin.cj.products.index', compact('products', 'stats'));
    }

    /** Search CJ API — supports AJAX for load-more */
    public function search(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $categoryKeywords = [
            'women-sneakers'  => 'women sneakers',
            'men-sneakers'    => 'men sneakers',
            'women-clothes'   => 'women dress fashion',
            'men-clothes'     => 'men casual shirt',
            'women-shoes'     => 'women shoes heels',
            'men-shoes'       => 'men leather shoes',
            'bags-wallets'    => 'women handbag bag',
            'jewelry'         => 'fashion jewelry necklace',
            'sports-fitness'  => 'sport fitness shoes',
            'electronics'     => 'wireless earbuds bluetooth',
            'home-living'     => 'home decor',
            'beauty'          => 'skincare beauty',
        ];

        $keyword  = null;
        $results  = ['products' => [], 'total' => 0];
        $page     = (int) $request->get('page', 1);

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
        } elseif ($request->filled('category')) {
            $keyword = $categoryKeywords[$request->category] ?? $request->category;
        }

        if ($keyword) {
            // Fetch 2 pages at once (50 each = 100 products)
            $page1 = $this->service->search($keyword, $page, 50);
            $page2 = $this->service->search($keyword, $page + 1, 50);

            $products = array_merge(
                $page1['products'] ?? [],
                $page2['products'] ?? []
            );

            // Re-mark already imported after merge
            $pids = collect($products)->pluck('pid')->toArray();
            $importedPids = \App\Models\CjProduct::whereIn('cj_pid', $pids)->pluck('cj_pid')->toArray();
            foreach ($products as &$p) {
                $p['already_imported'] = in_array($p['pid'], $importedPids);
            }

            $results = [
                'products' => $products,
                'total'    => $page1['total'] ?? 0,
                'nextPage' => $page + 2,
            ];
        }

        return view('admin.cj.products.search', compact(
            'results', 'categories', 'keyword', 'categoryKeywords'
        ));
    }

    /** Import single product */
    public function import(Request $request)
    {
        $request->validate([
            'pid'         => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        try {
            $cjProduct = $this->service->import($request->pid, $request->category_id);
            return back()->with('success', "Product \"{$cjProduct->name}\" imported successfully!");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /** Bulk import */
    public function bulkImport(Request $request)
    {
        $request->validate([
            'pids'        => 'required|array',
            'pids.*'      => 'string',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $imported = 0;
        $failed   = 0;

        foreach ($request->pids as $pid) {
            try {
                $this->service->import($pid, $request->category_id);
                $imported++;
            } catch (\Exception $e) {
                $failed++;
            }
        }

        return back()->with('success', "Imported: {$imported}, Failed: {$failed}");
    }

    /** Publish to main products */
    public function publish(CjProduct $cjProduct)
    {
        try {
            $product = $this->service->publish($cjProduct);
            return back()->with('success', "Published as product #{$product->id}");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /** Trigger stock sync */
    public function syncStock()
    {
        SyncCjStock::dispatch();
        return back()->with('success', 'Stock sync job queued!');
    }

    /** View product detail */
    public function show(CjProduct $cjProduct)
    {
        $cjProduct->load('variants', 'product', 'category');
        return view('admin.cj.products.show', compact('cjProduct'));
    }

    /** Delete imported product */
    public function destroy(CjProduct $cjProduct)
    {
        $cjProduct->delete();
        return redirect()->route('admin.cj.products.index')->with('success', 'Product removed.');
    }

    /** AJAX: Load more products */
    public function loadMore(Request $request)
    {
        $keyword = $request->keyword;
        $page    = (int) $request->get('page', 1);

        if (!$keyword) return response()->json(['products' => [], 'hasMore' => false]);

        $r1 = $this->service->search($keyword, $page, 50);
        $r2 = $this->service->search($keyword, $page + 1, 50);

        $products = array_merge($r1['products'] ?? [], $r2['products'] ?? []);

        $pids = collect($products)->pluck('pid')->toArray();
        $importedPids = \App\Models\CjProduct::whereIn('cj_pid', $pids)->pluck('cj_pid')->toArray();
        foreach ($products as &$p) {
            $p['already_imported'] = in_array($p['pid'], $importedPids);
            // Clean image
            $raw = $p['productImage'] ?? '';
            $p['_imgUrl'] = str_starts_with(trim($raw), '[') ? (json_decode($raw, true)[0] ?? '') : $raw;
            $p['_sellPrice'] = app(\App\Services\CjPricingService::class)->calculateSellPrice(
                (float)($p['sellPrice'] ?? $p['productPrice'] ?? 0)
            );
        }

        $total   = $r1['total'] ?? 0;
        $hasMore = ($page + 2) * 50 < $total;

        return response()->json([
            'products' => $products,
            'hasMore'  => $hasMore,
            'nextPage' => $page + 2,
            'total'    => $total,
        ]);
    }
    public function bulkDelete(Request $request)
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'integer']);

        $count = CjProduct::whereIn('id', $request->ids)->count();
        CjProduct::whereIn('id', $request->ids)->delete();

        return back()->with('success', "{$count} products deleted successfully.");
    }
    public function bulkPublish(Request $request)
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'integer']);
        $published = 0; $skipped = 0; $failed = 0;
        foreach (CjProduct::whereIn('id', $request->ids)->get() as $cjProduct) {
            if ($cjProduct->is_published) { $skipped++; continue; }
            try { $this->service->publish($cjProduct); $published++; }
            catch (\Exception $e) { $failed++; }
        }
        $msg = "Published: {$published}";
        if ($skipped) $msg .= ", Already published: {$skipped}";
        if ($failed)  $msg .= ", Failed: {$failed}";
        return back()->with('success', $msg);
    }
}
