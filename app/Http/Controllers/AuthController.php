<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginProses(Request $request)
    {
        $request->validate([
            "email"    => "required",
            "password" => "required|min:8",
        ], [
            'email.required'    => 'Email Tidak Boleh Kosong !',
            'password.required' => 'Password Tidak Boleh Kosong !',
            'password.min'      => 'Password Minimal 8 Karakter !',
        ]
        );
        $data = [
            'email'    => $request->email,
            'password' => $request->password,
        ]
        ;
        if (Auth::attempt($data)) {
            return redirect('dashboard')->with('success', 'Anda Berhasil Login');
        } else {return redirect()->back()->with('failed', 'Email atau Password Salah');}
    }
    public function logout()
    {
        Auth::logout();
        return redirect('/')->with('berhasillogout', 'Anda Berhasil Logout');
    }
}
