<?php

require __DIR__ . '/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
\Illuminate\Support\Facades\Cache::forget('cj_access_token');

use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Product;
use App\Models\CjProduct;
use App\Models\CjVariant;
use App\Services\CjPricingService;

$pricing  = new CjPricingService();
$base     = $_ENV['CJ_API_BASE_URL'];
$menCat   = Category::where('slug', 'men-sneakers')->firstOrFail();
$womenCat = Category::where('slug', 'women-sneakers')->firstOrFail();

// Auth
$ch = curl_init();
curl_setopt_array($ch, [CURLOPT_URL=>$base.'/authentication/getAccessToken',CURLOPT_POST=>true,
    CURLOPT_POSTFIELDS=>json_encode(['email'=>$_ENV['CJ_API_EMAIL'],'password'=>$_ENV['CJ_API_KEY']]),
    CURLOPT_HTTPHEADER=>['Content-Type: application/json'],CURLOPT_RETURNTRANSFER=>true,CURLOPT_SSL_VERIFYPEER=>false,CURLOPT_TIMEOUT=>30]);
$token = json_decode(curl_exec($ch),true)['data']['accessToken']; curl_close($ch);
echo "✓ Token OK\n\n";

function cj(string $url, string $token): array {
    $ch = curl_init();
    curl_setopt_array($ch,[CURLOPT_URL=>$url,CURLOPT_HTTPHEADER=>['CJ-Access-Token: '.$token],
        CURLOPT_RETURNTRANSFER=>true,CURLOPT_SSL_VERIFYPEER=>false,CURLOPT_TIMEOUT=>30]);
    $r = curl_exec($ch); curl_close($ch); return json_decode($r,true)??[];
}
function img(mixed $r): ?string {
    if(!$r) return null; $s=is_string($r)?trim($r):'';
    if(str_starts_with($s,'[')){ foreach(json_decode($s,true)??[] as $u) if(is_string($u)&&str_starts_with($u,'http')&&strlen($u)<600) return $u; }
    if(str_starts_with($s,'http')&&strlen($s)<600) return $s; return null;
}
function gal(mixed $r): array {
    $o=[];$a=is_array($r)?$r:(json_decode(is_string($r)?$r:'[]',true)??[]);
    foreach($a as $u){$url=is_string($u)?$u:($u['imageUrl']??null);if($url&&str_starts_with($url,'http')&&strlen($url)<600){$o[]=$url;if(count($o)>=8)break;}}return $o;
}
function sz(string $n): array {
    $s=$c=null;
    if(preg_match('/\b(EU\s*)?([3-4][0-9](?:\.[05])?)\b/i',$n,$m)) $s=trim($m[0]);
    if($s&&preg_match('/^(.+?)\s+'.preg_quote($s,'/').'$/i',$n,$m)){$w=explode(' ',trim($m[1]));$c=implode(' ',array_slice($w,-2));if(strlen($c)>25||is_numeric(trim($c)))$c=null;}
    return [$s,$c];
}

$mustHave = ['sneaker','shoe','trainer','footwear','running shoe','casual shoe','sport shoe','athletic shoe'];
$mustSkip = ['kids','kid','child','children','boys','girls','boy','girl','toddler','infant','baby','junior','youth',
    'dress','shirt','trouser','pant','jacket','coat','hoodie','sweatshirt','suit','vest','blouse','skirt','swimsuit',
    'ring','necklace','bracelet','earring','pendant','jewelry','watch','chain',
    'bag','handbag','tote','purse','wallet','backpack',
    'rack','storage','cabinet','bottle','cushion','sofa','trampoline','grill','bike','bicycle','dumbbell',
    'handcuff','anal','penis','fetish','submissive','dildo','sex','erotic','bdsm','bondage','vibrator','plug',
    'sandal','flip flop','slipper','mule','clog','slide','stiletto','pump','wedge heel','block heel','mary jane','ballet','fur boot','rain boot'];

function ok(string $n, array $must, array $skip): bool {
    $l=strtolower($n);
    foreach($skip as $w) if(str_contains($l,$w)) return false;
    foreach($must as $w) if(str_contains($l,$w)) return true;
    return false;
}

// Collect women
$wPool = [];
$wQueries = ['women sneakers','ladies sneakers','women running shoes','women casual sneakers','women fashion sneakers','women athletic shoes','women sport shoes'];
foreach($wQueries as $q){
    if(count($wPool)>=15) break;
    for($pg=1;$pg<=5;$pg++){
        $list = cj($base.'/product/list?'.http_build_query(['productNameEn'=>$q,'pageNum'=>$pg,'pageSize'=>50]),$token)['data']['list']??[];
        foreach($list as $p){
            $pid=(string)$p['pid']; $name=$p['productNameEn']??''; $price=(float)($p['sellPrice']??$p['productPrice']??0);
            $i=img($p['productImage']??'');
            if(!$i||$price<8||$price>80) continue;
            if(!ok($name,$mustHave,$mustSkip)) continue;
            if(CjProduct::where('cj_pid',$pid)->exists()) continue;
            if(!isset($wPool[$pid])) $wPool[$pid]=['pid'=>$pid,'name'=>$name,'price'=>$price,'i'=>$i];
        }
        sleep(0.3);
    }
    echo "  W '$q': ".count($wPool)."\n";
}

// Collect men
$mPool = [];
$mQueries = ['men sneakers','men running shoes','men casual sneakers','men sport shoes','men athletic sneakers','men fashion shoes','men leather shoes'];
foreach($mQueries as $q){
    if(count($mPool)>=15) break;
    for($pg=1;$pg<=5;$pg++){
        $list = cj($base.'/product/list?'.http_build_query(['productNameEn'=>$q,'pageNum'=>$pg,'pageSize'=>50]),$token)['data']['list']??[];
        foreach($list as $p){
            $pid=(string)$p['pid']; $name=$p['productNameEn']??''; $price=(float)($p['sellPrice']??$p['productPrice']??0);
            $i=img($p['productImage']??'');
            if(!$i||$price<8||$price>80) continue;
            if(!ok($name,$mustHave,$mustSkip)) continue;
            if(CjProduct::where('cj_pid',$pid)->exists()) continue;
            if(isset($wPool[$pid])) continue; // don't duplicate
            if(!isset($mPool[$pid])) $mPool[$pid]=['pid'=>$pid,'name'=>$name,'price'=>$price,'i'=>$i];
        }
        sleep(0.3);
    }
    echo "  M '$q': ".count($mPool)."\n";
}

uasort($wPool,fn($a,$b)=>$b['price']<=>$a['price']);
uasort($mPool,fn($a,$b)=>$b['price']<=>$a['price']);
$wImport = array_slice($wPool,0,10,true);
$mImport = array_slice($mPool,0,10,true);
echo "\nW candidates: ".count($wPool)." → importing ".count($wImport)."\n";
echo "M candidates: ".count($mPool)." → importing ".count($mImport)."\n\n";

function importProduct(array $entry, object $catModel, string $token, string $base, CjPricingService $pricing, string $label): bool {
    $pid = $entry['pid'];
    echo "→ [{$label}] ".substr($entry['name'],0,55)." \${$entry['price']}\n";
    $detail = cj($base.'/product/query?pid='.$pid,$token);
    if(!($detail['result']??false)||empty($detail['data'])){ echo "  ✗ ".($detail['message']??'fail')."\n\n"; return false; }
    $d=$detail['data'];
    $cjPrice=(float)($d['sellPrice']??$d['productPrice']??0);
    $sellPrice=$pricing->calculateSellPrice($cjPrice);
    $mainImg=img($d['productImage']??'')?? $entry['i'];
    if(!$mainImg){ echo "  ✗ No image\n\n"; return false; }
    $gallery=gal($d['productImageSet']??[]);
    $slug=Str::slug($d['productNameEn']??$d['productName']??'product');
    $cnt=CjProduct::where('slug','like',$slug.'%')->count()+Product::where('slug','like',$slug.'%')->count();
    if($cnt) $slug.='-'.$cnt;
    DB::beginTransaction();
    try{
        $cjProd=CjProduct::create(['cj_pid'=>$pid,'category_id'=>$catModel->id,'name'=>$d['productNameEn']??$d['productName'],
            'slug'=>$slug,'description'=>strip_tags($d['productDescription']??''),'main_image'=>$mainImg,'images'=>$gallery,
            'cj_price'=>$cjPrice,'sell_price'=>$sellPrice,'sku'=>$d['productSku']??'CJ-'.$pid,'stock'=>999,
            'category_name'=>$d['categoryName']??null,'shipping_info'=>['weight'=>$d['productWeight']??null],
            'is_published'=>false,'is_active'=>true,'last_synced_at'=>now()]);
        $variants=cj($base.'/product/variant/query?pid='.$pid,$token)['data']??[];
        $sizes=[];$vc=0;
        foreach($variants as $v){
            $vid=$v['vid']??null;if(!$vid)continue;
            $vp=(float)($v['variantSellPrice']??$v['variantPrice']??$cjPrice);
            [$size,$color]=sz($v['variantNameEn']??$v['variantName']??'');
            if($size)$sizes[]=$size;
            CjVariant::updateOrCreate(['cj_vid'=>(string)$vid],['cj_product_id'=>$cjProd->id,'sku'=>$v['variantSku']??'VAR-'.$vid,
                'name'=>$v['variantNameEn']??$v['variantName']??null,'size'=>$size,'color'=>$color,'image'=>$v['variantImage']??null,
                'cj_price'=>$vp,'sell_price'=>$pricing->calculateSellPrice($vp),'stock'=>(int)($v['variantStock']??99),'is_active'=>true]);
            $vc++;
        }
        $pSlug=$slug; if(Product::where('slug',$pSlug)->exists())$pSlug.='-'.time();
        $prod=Product::create(['category_id'=>$catModel->id,'name'=>$cjProd->name,'slug'=>$pSlug,
            'short_description'=>Str::limit(strip_tags($cjProd->description??''),200),'full_description'=>$cjProd->description,
            'price'=>$sellPrice,'sku'=>$cjProd->sku,'stock_quantity'=>999,'main_image'=>$mainImg,'gallery_images'=>$gallery,'status'=>true,'is_featured'=>false]);
        $cjProd->update(['product_id'=>$prod->id,'is_published'=>true]);
        DB::commit();
        $uniq=array_unique($sizes);sort($uniq);
        echo "  ✓ ID:{$prod->id} ₹{$sellPrice} V:{$vc} Sizes:".implode(',',$uniq)."\n\n";
        return true;
    }catch(\Exception $e){ DB::rollBack(); echo "  ✗ ERR: ".$e->getMessage()."\n\n"; return false; }
}

echo "══ WOMEN ══\n";
$wDone=0;
foreach($wImport as $entry){ if(importProduct($entry,$womenCat,$token,$base,$pricing,'W')) $wDone++; sleep(1); }

echo "══ MEN ══\n";
$mDone=0;
foreach($mImport as $entry){ if(importProduct($entry,$menCat,$token,$base,$pricing,'M')) $mDone++; sleep(1); }

echo "══════════════════════════\n";
echo "Women added : $wDone\n";
echo "Men added   : $mDone\n";
echo "Women total : ".Product::where('status',true)->where('category_id',$womenCat->id)->count()."\n";
echo "Men total   : ".Product::where('status',true)->where('category_id',$menCat->id)->count()."\n";
echo "Total active: ".Product::where('status',true)->count()."\n";
