@extends('layout')
@section('content')<h1>{{ strtoupper($label) }}</h1><a href="/admin">← Admin</a>
@if($k!=='orders')<a class="btn sm" href="/admin/{{ $k }}/create">+ TAMBAH</a>@endif
<div class="card scroll"><table><tr>@foreach($cols as $c)<th>{{ $c }}</th>@endforeach<th>Aksi</th></tr>
@foreach($rows as $r)<tr>@foreach($cols as $c)<td>{{ is_bool($r->$c) || in_array($c,['popular','active']) ? ($r->$c?'✔':'✖') : $r->$c }}</td>@endforeach
<td><a class="btn sm y" href="/admin/{{ $k }}/{{ $r->id }}/edit">Edit</a>
@if($k==='games')<form style="display:inline" method="post" action="/admin/games/{{ $r->id }}/import">@csrf<button class="sm btn">Import</button></form>@endif
<form style="display:inline" method="post" action="/admin/{{ $k }}/{{ $r->id }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn sm">Hapus</button></form></td></tr>@endforeach</table></div>
{{ $rows->links() }}
@endsection
