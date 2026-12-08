<?php
namespace App\Services;
use App\Models\{Order, Setting};
use Illuminate\Support\Facades\Http;

class Digiflazz {
    static function order(Order $o): void {
        $u = Setting::get('digiflazz_username'); $k = Setting::get('digiflazz_key');
        $r = Http::post('https://api.digiflazz.com/v1/transaction', [
            'username' => $u, 'buy_sku_code' => $o->product->sku,
            'customer_no' => $o->target.($o->zone ?? ''), 'ref_id' => $o->invoice,
            'sign' => md5($u.$k.$o->invoice),
        ])->json('data') ?? [];
        self::apply($o, $r);
    }
    static function apply(Order $o, array $d): void {
        $s = strtolower($d['status'] ?? '');
        if ($s === 'sukses') $o->update(['status' => 'success', 'sn' => $d['sn'] ?? null, 'note' => $d['message'] ?? null]);
        elseif ($s === 'gagal') $o->update(['status' => 'failed', 'note' => $d['message'] ?? 'Gagal']);
        else $o->update(['status' => 'paid', 'note' => $d['message'] ?? 'Diproses']);
    }
    // Import produk dari price list Digiflazz berdasarkan brand game
    static function import(\App\Models\Game $g): int {
        $u = Setting::get('digiflazz_username'); $k = Setting::get('digiflazz_key');
        $list = Http::post('https://api.digiflazz.com/v1/price-list', ['cmd' => 'prepaid', 'username' => $u, 'sign' => md5($u.$k.'pricelist')])->json('data') ?? [];
        $mk = (float) Setting::get('markup', 5); $n = 0;
        foreach ($list as $p) {
            if (!is_array($p) || strcasecmp($p['brand'] ?? '', $g->brand ?? $g->name) !== 0) continue;
            \App\Models\Product::updateOrCreate(['game_id' => $g->id, 'sku' => $p['buyer_sku_code']], [
                'name' => $p['product_name'], 'cost' => $p['price'], 'price' => (int) ceil($p['price'] * (1 + $mk / 100)),
                'active' => (bool) ($p['buyer_product_status'] ?? true),
            ]); $n++;
        }
        return $n;
    }
}
