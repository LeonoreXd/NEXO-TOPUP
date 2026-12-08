<?php
namespace App\Http\Controllers;
use App\Models\{Order, Setting};
use App\Services\Digiflazz;
use Illuminate\Http\Request;

class CallbackController extends Controller {
    function tripay(Request $r) {
        $sig = hash_hmac('sha256', $r->getContent(), Setting::get('tripay_private_key'));
        if (!hash_equals($sig, (string) $r->header('X-Callback-Signature'))) return response()->json(['success' => false], 403);
        $o = Order::where('invoice', $r->merchant_ref)->first();
        if ($o && $o->status === 'pending') {
            if ($r->status === 'PAID') { $o->update(['status' => 'paid']); Digiflazz::order($o); }
            elseif (in_array($r->status, ['EXPIRED', 'FAILED'])) $o->update(['status' => 'failed', 'note' => $r->status]);
        }
        return response()->json(['success' => true]);
    }
    function digiflazz(Request $r) {
        $sig = 'sha1='.hash_hmac('sha1', $r->getContent(), Setting::get('digiflazz_webhook_secret'));
        if (!hash_equals($sig, (string) $r->header('X-Hub-Signature'))) return response('invalid', 403);
        $d = $r->input('data', []);
        if ($o = Order::where('invoice', $d['ref_id'] ?? '')->first()) Digiflazz::apply($o, $d);
        return response('ok');
    }
}
