@extends('layout')
@section('content')<h1>{{ $row ? 'EDIT' : 'TAMBAH' }} {{ strtoupper($label) }}</h1><a href="/admin/{{ $k }}">← Kembali</a>
<form class="card" method="post" action="/admin/{{ $k }}{{ $row ? '/'.$row->id : '' }}">@csrf
@php $opts=['status'=>['pending','paid','success','failed'],'dstatus'=>['pending','success','rejected'],'role'=>['member','admin'],'level'=>['member','platinum','gold'],'mtype'=>['tripay','saldo','manual']]; @endphp
@foreach($fields as $f=>$t)<label>{{ $f }}</label>
@if($t==='bool')<select name="{{ $f }}"><option value="1" @selected($row?->$f ?? true)>Ya</option><option value="0" @selected(!($row?->$f ?? true))>Tidak</option></select>
@elseif(isset($opts[$t]))<select name="{{ $f }}">@foreach($opts[$t] as $o)<option @selected(($row?->$f)==$o)>{{ $o }}</option>@endforeach</select>
@elseif($t==='game')<select name="{{ $f }}">@foreach(\App\Models\Game::all() as $g)<option value="{{ $g->id }}" @selected(($row?->$f)==$g->id)>{{ $g->name }}</option>@endforeach</select>
@elseif($t==='password')<input type="password" name="{{ $f }}" placeholder="Kosongkan jika tidak diubah">
@else<input name="{{ $f }}" type="{{ $t==='number'?'number':'text' }}" step="any" value="{{ $row?->$f }}">@endif
@endforeach<button>SIMPAN</button></form>
@endsection
