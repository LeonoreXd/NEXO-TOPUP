<?php
namespace App\Http\Controllers;
use App\Models\{Deposit, Order, User};
use Illuminate\Http\Request;

class AuthController extends Controller {
    function login(Request $r) {
        if ($r->isMethod('post')) {
            if (auth()->attempt($r->only('email', 'password'), true)) { $r->session()->regenerate(); return redirect(auth()->user()->isAdmin() ? '/admin' : '/member'); }
            return back()->withErrors('Email / password salah');
        }
        return view('auth.login');
    }
    function register(Request $r) {
        if ($r->isMethod('post')) {
            $d = $r->validate(['name' => 'required', 'email' => 'required|email|unique:users', 'phone' => 'required', 'password' => 'required|min:6']);
            auth()->login(User::create($d + ['role' => 'member', 'level' => 'member'])); return redirect('/member');
        }
        return view('auth.register');
    }
    function logout(Request $r) { auth()->logout(); $r->session()->invalidate(); $r->session()->regenerateToken(); return redirect('/'); }
    function dashboard() {
        return view('auth.dashboard', ['orders' => Order::with(['game', 'product'])->where('user_id', auth()->id())->latest()->limit(50)->get(),
            'deposits' => Deposit::where('user_id', auth()->id())->latest()->limit(10)->get()]);
    }
    function deposit(Request $r) {
        $d = $r->validate(['amount' => 'required|integer|min:10000', 'note' => 'nullable']);
        Deposit::create($d + ['user_id' => auth()->id()]); return back()->with('ok', 'Request deposit terkirim. Hubungi admin untuk konfirmasi.');
    }
    function profile(Request $r) {
        $d = $r->validate(['name' => 'required', 'phone' => 'required', 'password' => 'nullable|min:6']);
        if (empty($d['password'])) unset($d['password']); auth()->user()->update($d); return back()->with('ok', 'Akun diperbarui');
    }
}
