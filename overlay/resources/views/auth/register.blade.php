@extends('layout')
@section('content')<div class="card auth-card"><h1>DAFTAR</h1>
<form method="post">@csrf<label>Nama</label><input name="name" required><label>Email</label><input name="email" type="email" required>
<label>No. WhatsApp</label><input name="phone" required><label>Password</label><input name="password" type="password" required>
<button style="width:100%">DAFTAR</button></form></div>@endsection
