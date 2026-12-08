@extends('layout')
@section('content')<h1>KONFIGURASI</h1><a href="/admin">← Admin</a>
<form class="card" method="post">@csrf
@foreach($s as $k=>$l)<label>{{ $l }}</label><input name="{{ $k }}" value="{{ \App\Models\Setting::get($k) }}">@endforeach
<button>SIMPAN</button></form>@endsection
