<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('member');
            $t->string('level')->default('member'); // member, platinum, gold
            $t->string('phone')->nullable();
            $t->unsignedBigInteger('balance')->default(0);
        });
        Schema::create('games', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->unique(); $t->string('image')->nullable();
            $t->string('category')->default('Game'); $t->string('brand')->nullable(); // brand Digiflazz
            $t->string('validate_code')->nullable(); // kode game Apigames
            $t->boolean('needs_zone')->default(false); $t->boolean('popular')->default(false);
            $t->boolean('active')->default(true); $t->integer('sort')->default(0); $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->foreignId('game_id')->constrained()->cascadeOnDelete();
            $t->string('name'); $t->string('sku'); $t->unsignedBigInteger('cost')->default(0);
            $t->unsignedBigInteger('price')->default(0); $t->boolean('active')->default(true); $t->timestamps();
        });
        Schema::create('payment_methods', function (Blueprint $t) {
            $t->id(); $t->string('code')->unique(); $t->string('name'); $t->string('type')->default('tripay'); // tripay|saldo|manual
            $t->unsignedInteger('fee_flat')->default(0); $t->decimal('fee_percent', 5, 2)->default(0);
            $t->boolean('active')->default(true); $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id(); $t->string('invoice')->unique(); $t->foreignId('user_id')->nullable();
            $t->foreignId('game_id'); $t->foreignId('product_id');
            $t->string('target'); $t->string('zone')->nullable(); $t->string('nickname')->nullable(); $t->string('whatsapp');
            $t->unsignedBigInteger('amount'); $t->string('method');
            $t->string('status')->default('pending'); // pending, paid, success, failed
            $t->string('pay_ref')->nullable(); $t->text('pay_url')->nullable(); $t->string('sn')->nullable(); $t->text('note')->nullable();
            $t->timestamps();
        });
        Schema::create('deposits', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id'); $t->unsignedBigInteger('amount'); $t->string('note')->nullable();
            $t->string('status')->default('pending'); $t->timestamps();
        });
        Schema::create('banners', function (Blueprint $t) {
            $t->id(); $t->string('image'); $t->string('link')->nullable(); $t->boolean('active')->default(true); $t->timestamps();
        });
        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary(); $t->text('value')->nullable();
        });
    }
    public function down(): void {}
};
