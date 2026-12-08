<?php
namespace App\Services;
use App\Models\{Order, Setting};
use Illuminate\Support\Facades\Http;

class Tripay {
    static function base(): string { return Setting::get('tripay_sandbox', '1') == '1' ? 'https://tripay.co.id/api-sandbox' : 'https://tripay.co.id/api'; }
    static function create(Order $o): void {
        $m = Setting::get('tripay_merchant'); $pk = Setting::get('tripay_private_key');
        $r = Http::withToken(Setting::get('tripay_api_key'))->asForm()->post(self::base().'/transaction/create', [
            'method' => $o->method, 'merchant_ref' => $o->invoice, 'amount' => $o->amount,
            'customer_name' => 'Pelanggan', 'customer_email' => 'user@example.com', 'customer_phone' => $o->whatsapp,
            'order_items' => [['name' => $o->product->name, 'price' => $o->amount, 'quantity' => 1]],
            'return_url' => url('/invoice/'.$o->invoice), 'expired_time' => time() + 86400,
            'signature' => hash_hmac('sha256', $m.$o->invoice.$o->amount, $pk),
        ])->json();
        if (!empty($r['success'])) $o->update(['pay_ref' => $r['data']['reference'], 'pay_url' => $r['data']['checkout_url']]);
        else $o->update(['note' => 'Tripay: '.($r['message'] ?? 'error')]);
    }
}
