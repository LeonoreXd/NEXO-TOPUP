@extends('layout')
@section('content')
<h1>CEK PESANAN</h1>
<form class="card" method="post" action="/cek-pesanan">@csrf<input name="invoice" placeholder="Nomor Invoice (INVxxxx)" required><button>CARI</button></form>
@if($searched && !$o)<div class="err">Pesanan tidak ditemukan.</div>@endif
@if($o)<div class="card"><b>{{ $o->invoice }}</b> <span class="badge {{ $o->status }}">{{ strtoupper($o->status) }}</span><br>
{{ $o->game->name }} — {{ $o->product->name }}<br>@if($o->sn)SN: {{ $o->sn }}<br>@endif<a class="btn sm" href="/invoice/{{ $o->invoice }}">Detail</a></div>@endif
@endsection
