@extends('layout')
@section('title', $g->name)
@section('content')
<h1>{{ $g->name }}</h1>
<form method="post" action="/order">@csrf
<div class="card"><span class="step">1</span><b>Masukkan ID</b><br><br>
<div style="display:flex;gap:8px"><div style="flex:2"><input name="target" id="target" placeholder="User ID" required></div>
@if($g->needs_zone)<div style="flex:1"><input name="zone" id="zone" placeholder="Zone"></div>@endif</div>
@if($g->validate_code)<button type="button" class="btn y sm" onclick="cek()">Cek ID</button> <b id="nick"></b>@endif</div>

<div class="card"><span class="step">2</span><b>Pilih Nominal</b><br><br>
@forelse($products as $p)<label class="opt"><input type="radio" name="product_id" value="{{ $p->id }}" required>
{{ $p->name }} — <b>Rp {{ number_format($p->priceFor(auth()->user()),0,',','.') }}</b></label>@empty<p>Belum ada produk.</p>@endforelse</div>

<div class="card"><span class="step">3</span><b>Metode Pembayaran</b><br><br>
@foreach($methods as $m)<label class="opt"><input type="radio" name="method" value="{{ $m->code }}" required>{{ $m->name }}
@if($m->fee_flat || $m->fee_percent)<small>(fee {{ $m->fee_flat ? 'Rp '.$m->fee_flat : '' }} {{ $m->fee_percent>0 ? $m->fee_percent.'%' : '' }})</small>@endif</label>@endforeach</div>

<div class="card"><span class="step">4</span><b>No. WhatsApp</b><br><br>
<input name="whatsapp" placeholder="08xxxxxxxxxx" value="{{ auth()->user()->phone ?? '' }}" required>
<button style="width:100%">BELI SEKARANG ⚡</button></div></form>
<script>
async function cek(){
 const f=new FormData();f.append('game_id',{{ $g->id }});f.append('target',document.getElementById('target').value);
 f.append('zone',document.getElementById('zone')?.value||'');f.append('_token','{{ csrf_token() }}');
 document.getElementById('nick').textContent='...';
 const r=await (await fetch('/api/validate',{method:'POST',body:f})).json();
 document.getElementById('nick').textContent=r.ok?'✅ '+(r.nickname||'Valid'):'❌ ID tidak ditemukan';}
</script>
@endsection
