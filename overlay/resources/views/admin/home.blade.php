@extends('layout')
@section('content')<h1>PANEL ADMIN</h1>
<div class="grid">@foreach($stat as $k=>$v)<div class="card" style="margin:0;text-align:center"><small>{{ $k }}</small><h2>{{ $v }}</h2></div>@endforeach</div>
<div class="card"><h2>MENU</h2>@foreach(['games'=>'Games','products'=>'Produk','orders'=>'Pesanan','users'=>'Pengguna & Level','deposits'=>'Deposit','methods'=>'Metode Bayar','banners'=>'Banner','settings'=>'Konfigurasi'] as $k=>$l)
<a class="btn y" style="display:inline-block;margin:4px" href="/admin/{{ $k }}">{{ $l }}</a>@endforeach</div>
<div class="card"><small>Webhook: <b>{{ url('/callback/tripay') }}</b> · <b>{{ url('/callback/digiflazz') }}</b></small></div>
@endsection
