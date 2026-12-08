@extends('layout')
@section('content')
<div class="card"><h1>HALO, {{ strtoupper(auth()->user()->name) }}</h1>
Level: <span class="badge">{{ strtoupper(auth()->user()->level) }}</span> · Saldo: <b>Rp {{ number_format(auth()->user()->balance,0,',','.') }}</b></div>
<div class="card"><h2>Topup Saldo</h2><form method="post" action="/member/deposit">@csrf
<input name="amount" type="number" placeholder="Nominal (min 10.000)" required><input name="note" placeholder="Catatan (opsional)"><button>REQUEST DEPOSIT</button></form>
@foreach($deposits as $d)<div>Rp {{ number_format($d->amount,0,',','.') }} <span class="badge {{ $d->status }}">{{ $d->status }}</span></div>@endforeach</div>
<div class="card"><h2>Edit Akun / Reset Password</h2><form method="post" action="/member/profile">@csrf
<input name="name" value="{{ auth()->user()->name }}"><input name="phone" value="{{ auth()->user()->phone }}"><input name="password" type="password" placeholder="Password baru (kosongkan jika tidak diganti)"><button>SIMPAN</button></form></div>
<div class="card"><h2>Riwayat Transaksi</h2><div class="scroll"><table><tr><th>Invoice</th><th>Produk</th><th>Total</th><th>Status</th></tr>
@foreach($orders as $o)<tr><td><a href="/invoice/{{ $o->invoice }}"><b>{{ $o->invoice }}</b></a></td><td>{{ $o->game->name }} {{ $o->product->name }}</td><td>{{ number_format($o->amount,0,',','.') }}</td><td><span class="badge {{ $o->status }}">{{ $o->status }}</span></td></tr>@endforeach</table></div></div>
@endsection
