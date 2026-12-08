@extends('layout')
@section('content')
@foreach($banners as $b)<a href="{{ $b->link ?: '#' }}"><img class="banner" src="{{ $b->image }}" alt="Banner NexoTopup"></a>@endforeach
<section class="hero">
  <div class="hero-copy">
    <span class="comic-tag">MANGA EDITION</span>
    <h1>TOP UP GAME,<br>LEVEL UP YOUR GAME!</h1>
    <p>Isi ulang game favorit dengan proses yang praktis. Pilih game, tentukan nominal, lalu lanjutkan pembayaran.</p>
    <a class="btn" href="#games">PILIH GAME ⚡</a>
    <a class="btn y" href="/cek-pesanan">CEK PESANAN</a>
  </div>
  <div class="hero-art" aria-label="NexoTopup comic art"></div>
</section>
<div class="promo">
  <div class="panel"><span class="step">01</span><strong>PILIH GAME</strong><p>Cari game favorit dari katalog NexoTopup.</p></div>
  <div class="panel"><span class="step">02</span><strong>ISI DATA</strong><p>Masukkan ID game dan pilih nominal top-up.</p></div>
  <div class="panel"><span class="step">03</span><strong>SELESAIKAN</strong><p>Pilih metode pembayaran dan pantau status pesanan.</p></div>
</div>
@if($popular->count())
<div class="section-head"><h2 id="games">🔥 GAME POPULER</h2><span class="comic-tag">HOT PICKS</span></div>
<div class="grid">
@foreach($popular as $g)<a class="game" href="/game/{{ $g->slug }}"><img src="{{ $g->image }}" alt="{{ $g->name }}"><b>{{ $g->name }}</b></a>@endforeach
</div>
@endif
@foreach($groups as $cat => $games)
<h2>{{ strtoupper($cat) }}</h2><div class="grid">
@foreach($games as $g)<a class="game" href="/game/{{ $g->slug }}"><img src="{{ $g->image }}" alt="{{ $g->name }}"><b>{{ $g->name }}</b></a>@endforeach
</div>
@endforeach
<section class="notice" id="order"><div><strong>READY TO TOP UP?</strong><p>Pilih game favorit lu untuk memulai pesanan.</p></div><a class="btn" href="#games">MULAI TOP UP</a></section>
@endsection
