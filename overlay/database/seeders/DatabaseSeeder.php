<?php
namespace Database\Seeders;
use App\Models\{Game, PaymentMethod, Product, Setting, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    function run(): void {
        User::firstOrCreate(['email' => 'admin@topup.test'], ['name' => 'Admin', 'password' => 'admin123', 'role' => 'admin', 'level' => 'gold', 'phone' => '0']);
        foreach (['site_title' => 'NexoTopup', 'site_desc' => 'Top up game murah, cepat, otomatis.', 'markup' => 5,
                  'disc_member' => 1, 'disc_platinum' => 2, 'disc_gold' => 3, 'tripay_sandbox' => 1, 'manual_info' => 'Transfer ke rekening admin lalu konfirmasi via WhatsApp.'] as $k => $v) Setting::put($k, $v);
        foreach ([['SALDO', 'Saldo Akun', 'saldo'], ['MANUAL', 'Transfer Manual', 'manual'], ['QRIS', 'QRIS', 'tripay'], ['BRIVA', 'BRI Virtual Account', 'tripay'], ['OVO', 'OVO', 'tripay']] as [$c, $n, $t])
            PaymentMethod::firstOrCreate(['code' => $c], ['name' => $n, 'type' => $t, 'fee_percent' => $t === 'tripay' ? 0.7 : 0]);
        $g = Game::firstOrCreate(['slug' => 'mobile-legends'], ['name' => 'Mobile Legends', 'category' => 'Game', 'brand' => 'MOBILE LEGENDS',
            'validate_code' => 'mobilelegend', 'needs_zone' => true, 'popular' => true, 'image' => 'https://placehold.co/300x300/111/ffd60a?text=ML']);
        Product::firstOrCreate(['game_id' => $g->id, 'sku' => 'ml86'], ['name' => '86 Diamonds', 'cost' => 20000, 'price' => 21500]);
    }
}
