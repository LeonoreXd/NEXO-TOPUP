<?php
namespace App\Http\Controllers;
use App\Models\{Banner, Deposit, Game, Order, PaymentMethod, Product, Setting, User};
use App\Services\Digiflazz;
use Illuminate\Http\Request;

class AdminController extends Controller {
    // resource => [model, label, kolom tabel, field form]
    function res(): array {
        $b = 'bool'; $t = 'text'; $n = 'number';
        return [
            'games' => [Game::class, 'Games', ['name', 'category', 'popular', 'active'], ['name' => $t, 'slug' => $t, 'image' => $t, 'category' => $t, 'brand' => $t, 'validate_code' => $t, 'needs_zone' => $b, 'popular' => $b, 'active' => $b, 'sort' => $n]],
            'products' => [Product::class, 'Produk', ['name', 'game_id', 'sku', 'cost', 'price', 'active'], ['game_id' => 'game', 'name' => $t, 'sku' => $t, 'cost' => $n, 'price' => $n, 'active' => $b]],
            'orders' => [Order::class, 'Pesanan', ['invoice', 'target', 'amount', 'method', 'status'], ['status' => 'status', 'sn' => $t, 'note' => $t]],
            'users' => [User::class, 'Pengguna', ['name', 'email', 'role', 'level', 'balance'], ['name' => $t, 'email' => $t, 'phone' => $t, 'role' => 'role', 'level' => 'level', 'balance' => $n, 'password' => 'password']],
            'deposits' => [Deposit::class, 'Deposit', ['user_id', 'amount', 'note', 'status'], ['status' => 'dstatus', 'amount' => $n, 'note' => $t]],
            'methods' => [PaymentMethod::class, 'Metode Bayar', ['code', 'name', 'type', 'active'], ['code' => $t, 'name' => $t, 'type' => 'mtype', 'fee_flat' => $n, 'fee_percent' => $n, 'active' => $b]],
            'banners' => [Banner::class, 'Banner', ['image', 'link', 'active'], ['image' => $t, 'link' => $t, 'active' => $b]],
        ];
    }
    function cfg($k) { abort_unless(isset($this->res()[$k]), 404); return $this->res()[$k]; }

    function home() {
        return view('admin.home', ['stat' => [
            'Pesanan' => Order::count(), 'Sukses' => Order::where('status', 'success')->count(),
            'Omzet' => 'Rp '.number_format(Order::whereIn('status', ['paid', 'success'])->sum('amount'), 0, ',', '.'),
            'Member' => User::where('role', 'member')->count(), 'Deposit pending' => Deposit::where('status', 'pending')->count()]]);
    }
    function index($k) {
        [$m, $label, $cols] = $this->cfg($k);
        return view('admin.index', ['k' => $k, 'label' => $label, 'cols' => $cols, 'rows' => $m::latest('id')->paginate(30)]);
    }
    function form($k, $id = null) {
        [$m, $label, , $fields] = $this->cfg($k);
        return view('admin.form', ['k' => $k, 'label' => $label, 'fields' => $fields, 'row' => $id ? $m::findOrFail($id) : null]);
    }
    function save(Request $r, $k, $id = null) {
        [$m, , , $fields] = $this->cfg($k);
        $data = [];
        foreach ($fields as $f => $type) {
            if ($type === 'bool') $data[$f] = $r->boolean($f);
            elseif ($type === 'password') { if ($r->filled($f)) $data[$f] = $r->$f; }
            elseif ($r->has($f)) $data[$f] = $r->$f;
        }
        $row = $id ? $m::findOrFail($id) : new $m;
        // Deposit disetujui -> saldo bertambah (sekali saja)
        if ($k === 'deposits' && $id && $row->status === 'pending' && ($data['status'] ?? '') === 'success') User::where('id', $row->user_id)->increment('balance', $row->amount);
        $row->fill($data)->save();
        return redirect("/admin/$k")->with('ok', 'Tersimpan');
    }
    function destroy($k, $id) { [$m] = $this->cfg($k); $m::findOrFail($id)->delete(); return back()->with('ok', 'Dihapus'); }
    function import($id) { $n = Digiflazz::import(Game::findOrFail($id)); return back()->with('ok', "$n produk diimpor"); }

    const SETTINGS = ['site_title' => 'Nama Web / Judul', 'site_desc' => 'Deskripsi', 'site_keywords' => 'Keywords', 'logo' => 'URL Logo',
        'wa_number' => 'Nomor WhatsApp (628xxx)', 'cs_link' => 'Link Button CS', 'instagram' => 'Instagram', 'tiktok' => 'TikTok',
        'markup' => 'Markup import (%)', 'disc_member' => 'Diskon Member (%)', 'disc_platinum' => 'Diskon Platinum (%)', 'disc_gold' => 'Diskon Gold (%)',
        'digiflazz_username' => 'Digiflazz Username', 'digiflazz_key' => 'Digiflazz API Key', 'digiflazz_webhook_secret' => 'Digiflazz Webhook Secret',
        'apigames_merchant' => 'ApiGames Merchant ID', 'apigames_secret' => 'ApiGames Secret',
        'tripay_merchant' => 'Tripay Merchant Code', 'tripay_api_key' => 'Tripay API Key', 'tripay_private_key' => 'Tripay Private Key', 'tripay_sandbox' => 'Tripay Sandbox (1/0)',
        'manual_info' => 'Instruksi pembayaran manual'];
    function settings(Request $r) {
        if ($r->isMethod('post')) { foreach (self::SETTINGS as $k => $_) Setting::put($k, $r->input($k)); return back()->with('ok', 'Konfigurasi disimpan'); }
        return view('admin.settings', ['s' => self::SETTINGS]);
    }
}
