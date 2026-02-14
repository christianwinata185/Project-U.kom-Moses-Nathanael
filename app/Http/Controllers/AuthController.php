<?php

namespace App\Http\Controllers;

use App\Models\User;    
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use SweetAlert2\Laravel\Swal;

class AuthController extends Controller
{   
    // Form
    public function loginForm(Request $request){
        return view('login');
    }

    public function registerForm(Request $request){
        return view('register');
    }

    // Handler
    public function login(Request $request){
        $credentials = $request->validate([
            'name' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            // Buat Season Baru
            $request->session()->regenerate();

            // Redirect kembali ke halaman yang pingin dituju atau fallback ke buku.index
            return redirect()->intended(route('siswa.menu'));
        }

        Swal::fire([
            'title' => 'Login Gagal',
            'theme' => 'auto',
            'text' => 'Password atau username salah!',
            'icon' => 'error',
        ]);
        return back()->onlyInput('name');
    }

    public function register(Request $request){
        $request->validate([
            'name' => 'required|string|max:255|unique:users',
            'email'=> 'required|unique:users',
            'password'=> 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        Swal::fire([
            'title'=> 'Berhasil Register',
            'theme' => 'auto',
            'text' => "$request->name berhasil di daftar!",
            'icon' => 'success'
        ]);
        return redirect()->intended(route('siswa.menu'));
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();

        return redirect('/');
    }
}
