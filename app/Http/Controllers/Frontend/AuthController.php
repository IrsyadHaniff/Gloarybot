<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // 🔹 Tampilkan form login/register
    public function showLoginForm()
    {
        return view('login.login'); // arahkan ke view login.blade.php kamu
    }

    // 🔹 Proses register customer baru
    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:customers,email',
            'password' => 'required|min:6|confirmed', 
        ]);

        $customer = Customer::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Simpan session setelah register
        Session::put('customer', $customer);

        return redirect()->route('frontend.index')->with('success', 'Akun berhasil dibuat!');
    }

    // 🔹 Proses login customer
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $customer = Customer::where('email', $request->email)->first();

        if (!$customer || !Hash::check($request->password, $customer->password)) {
            return back()->with('error', 'Email atau password salah!');
        }

        // Simpan session login
        Session::put('customer', $customer);

        return redirect()->route('frontend.index')->with('success', 'Login berhasil!');
    }

    // 🔹 Logout customer
    public function logout(Request $request)
    {
        Auth::logout(); // keluarin user dari session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/'); // arahkan ke halaman depan (yang ada sign in / sign up)
    }
}
