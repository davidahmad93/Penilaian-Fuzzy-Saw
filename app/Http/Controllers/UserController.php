<?php
namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $data = [
            "title"    => "Data User",
            "menuUser" => "active",
            "user"     => User::get(),
        ];
        return view("admin/user/index", $data);
    }
    public function create()
    {
        $data = [
            "title"    => "Tambah Data User",
            "menuUser" => "active",

        ];
        return view("admin/user/create", $data);
    }
    public function store(Request $request)
    {

        $request->validate([
            "nama"     => "required",
            "email"    => "required|email|unique:users,email",
            "divisi"   => "required",
            "Jabatan"  => "required",
            "password" => "required|confirmed|min:8",
        ], [
            "nama.required"      => "Nama Tidak Boleh Kosong",
            "email.unique"       => "Email Sudah Terdaftar",
            "email.required"     => "Email Tidak Boleh Kosong",
            "email.email"        => "Data Harus Berbentuk Email",
            "divisi.required"    => "Divisi Harus Dipilih",
            "Jabatan.required"   => "Jabatan Harus Dipilih",
            "password.required"  => "Password Harus Di isi",
            "password.confirmed" => "Password Konfirmasi Tidak Sama",
            "password.min"       => "Password Minimal 8 Karakter",
        ]);
        $user           = new User;
        $user->nama     = $request->nama;
        $user->email    = $request->email;
        $user->divisi   = $request->divisi;
        $user->Jabatan  = $request->Jabatan;
        $user->password = Hash::make($request->password);
        $user->save();
        return redirect()->route("user")->with("success", "Data Berhasil Ditambahkan");
    }
    public function update(Request $request, $id)
    {

        $request->validate([
            "nama"    => "required",
            "email"   => "required|email|unique:users,email," . $id,
            "divisi"  => "required",
            "Jabatan" => "required",

        ], [
            "nama.required"    => "Nama Tidak Boleh Kosong",
            "email.required"   => "Email Tidak Boleh Kosong",
            "email.email"      => "Data Harus Berisi Email",
            "email.unique"     => "Email Sudah Ada",
            "divisi.required"  => "Divisi Harus Dipilih",
            "Jabatan.required" => "Jabatan Harus Dipilih",

        ]);
        $user          = User::findOrFail($id);
        $user->nama    = $request->nama;
        $user->email   = $request->email;
        $user->divisi  = $request->divisi;
        $user->Jabatan = $request->Jabatan;
        $user->save();
        return redirect()->route("user")->with("success", "Data Berhasil Diedit");
    }

    public function edit($id)
    {
        $data = [
            "title"    => "Edit Data User",
            "menuUser" => "active",
            "user"     => User::findOrFail($id),

        ];
        return view("admin/user/edit", $data);
    }
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('user')->with('success', 'Data berhasil di hapus');
    }
}