<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model { protected $guarded = []; public function game(){ return $this->belongsTo(Game::class); } public function product(){ return $this->belongsTo(Product::class); } }
