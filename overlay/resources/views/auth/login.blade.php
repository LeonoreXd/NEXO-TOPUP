@extends('layout')
@section('content')<div class="card auth-card"><h1>MASUK</h1>
<form method="post">@csrf<label>Email</label><input name="email" type="email" required><label>Password</label><input name="password" type="password" required>
<button style="width:100%">LOGIN</button></form><p>Belum punya akun? <a href="/register"><b>Daftar</b></a></p></div>@endsection
