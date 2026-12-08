@extends('layout')
@section('title','Invoice '.$o->invoice)
@section('content')
<div class="card"><h1>INVOICE {{ $o->invoice }}</h1>
<span class="badge {{ $o->status }}">{{ strtoupper($o->status) }}</span>
<table style="margin-top:12px">
<tr><th>Game</th><td>{{ $o->game->name }}</td></tr><tr><th>Produk</th><td>{{ $o->product->name }}</td></tr>
<tr><th>Tujuan</th><td>{{ $o->target }} {{ $o->zone }}</td></tr><tr><th>Total</th><td><b>Rp {{ number_format($o->amount,0,',','.') }}</b></td></tr>
<tr><th>Metode</th><td>{{ $o->method }}</td></tr>@if($o->sn)<tr><th>SN</th><td>{{ $o->sn }}</td></tr>@endif
@if($o->note)<tr><th>Catatan</th><td>{{ $o->note }}</td></tr>@endif</table><br>
@if($o->status==='pending')
 @if($o->pay_url)<a class="btn" href="{{ $o->pay_url }}">BAYAR SEKARANG</a>
 @elseif($o->method==='MANUAL')<div class="card">{{ \App\Models\Setting::get('manual_info') }}<br><br><a class="btn y" href="https://wa.me/{{ \App\Models\Setting::get('wa_number') }}?text=Konfirmasi {{ $o->invoice }}">Konfirmasi via WA</a></div>@endif
@endif
<p><small>Simpan nomor invoice untuk cek pesanan.</small></p></div>
@endsection
