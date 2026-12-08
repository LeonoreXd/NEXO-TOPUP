<?php
namespace App\Http\Controllers;
use App\Models\{Banner, Game, Order, PaymentMethod, Setting};
use App\Services\{Digiflazz, Tripay};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Http, DB};
use Illuminate\Support\Str;

class HomeController extends Controller {
    function index() {
        return view('home', [
            'banners' => Banner::where('active', 1)->get(),
            'popular' => Game::where('active', 1)->where('popular', 1)->orderBy('sort')->get(),
            'groups' => Game::where('active', 1)->orderBy('sort')->get()->groupBy('category'),
        ]);
    }
    function game($slug) {
        $g = Game::where('slug', $slug)->where('active', 1)->firstOrFail();
        return view('game', ['g' => $g, 'products' => $g->products()->where('active', 1)->orderBy('price')->get(),
            'methods' => PaymentMethod::where('active', 1)->get()]);
    }
    function validateId(Request $r) {
        $g = Game::findOrFail($r->game_id);
        if (!$g->validate_code) return ['ok' => true, 'nickname' => null];
        $m = Setting::get('apigames_merchant'); $sig = md5($m.':'.Setting::get('apigames_secret'));
        $res = Http::get("https://v1.apigames.id/merchant/$m/cek-username/{$g->validate_code}", [
            'user_id' => $r->target.($r->zone ? "|{$r->zone}" : ''), 'signature' => $sig])->json();
        $nick = $res['data']['username'] ?? null;
        return ['ok' => (bool) $nick, 'nickname' => $nick];
    }
    function store(Request $r) {
        $d = $r->validate(['product_id' => 'required|exists:products,id', 'target' => 'required', 'zone' => 'nullable',
            'whatsapp' => 'required', 'method' => 'required|exists:payment_methods,code']);
        $p = \App\Models\Product::with('game')->findOrFail($d['product_id']);
        $pm = PaymentMethod::where('code', $d['method'])->where('active', 1)->firstOrFail();
        $user = auth()->user();
        $price = $p->priceFor($user);
        $total = $price + $pm->fee_flat + (int) ceil($price * $pm->fee_percent / 100);

        $o = Order::create(['invoice' => 'INV'.strtoupper(Str::random(10)), 'user_id' => optional($user)->id,
            'game_id' => $p->game_id, 'product_id' => $p->id, 'target' => $d['target'], 'zone' => $d['zone'] ?? null,
            'whatsapp' => $d['whatsapp'], 'amount' => $total, 'method' => $pm->code]);

        if ($pm->type === 'saldo') {
            if (!$user) return back()->withErrors('Login dulu untuk bayar pakai saldo.');
            $ok = DB::transaction(function () use ($user, $total) {
                $u = \App\Models\User::lockForUpdate()->find($user->id);
                if ($u->balance < $total) return false; $u->decrement('balance', $total); return true;
            });
            if (!$ok) { $o->update(['status' => 'failed', 'note' => 'Saldo kurang']); return redirect("/invoice/{$o->invoice}"); }
            $o->update(['status' => 'paid']); Digiflazz::order($o);
        } elseif ($pm->type === 'tripay') Tripay::create($o);
        return redirect("/invoice/{$o->invoice}");
    }
    function invoice($inv) {
        $o = Order::with(['game', 'product'])->where('invoice', $inv)->firstOrFail();
        return view('invoice', ['o' => $o]);
    }
    function check(Request $r) {
        $o = $r->filled('invoice') ? Order::with(['game', 'product'])->where('invoice', trim($r->invoice))->first() : null;
        return view('check', ['o' => $o, 'searched' => $r->filled('invoice')]);
    }
}
