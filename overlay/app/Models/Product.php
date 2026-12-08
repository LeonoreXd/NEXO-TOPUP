<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model {
    protected $guarded = [];
    public function game(){ return $this->belongsTo(Game::class); }
    // Harga sesuai level member (guest = harga penuh)
    public function priceFor($user = null): int {
        $disc = $user ? (float) Setting::get('disc_'.$user->level, 0) : 0;
        return (int) round($this->price * (1 - $disc / 100));
    }
}
