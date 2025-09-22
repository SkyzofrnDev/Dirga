<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Walas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class IndexController extends Controller
{
    public function index(){
        return view('login');
    }
    public function logout(){
        session()->flush();
        return redirect('/')->with('error', 'berhasil logout');
    }


    public function loginWalas(Request $request){
        $walas = Walas::where('nig', $request->nig)->first();

        if(!$walas || !Hash::check($request->password, $walas->password)){
         return redirect()->back()->with('error', 'salah bang');
        }
        $kelas = Kelas::where('id', $walas->kelas_id)->first();
        session([
            'role'=> 'Walas',
            'id' => $walas->id,
            'nig' => $walas->nig,
            'nama' => $walas->nama_walas,
            'kelas_id' => $walas->kelas_id,
            'nama_kelas' => $kelas->nama_kelas
        ]);

        return redirect('/nilai-raport/index');
    }

    public function loginSiswa(Request $request){
        $siswaaa = Siswa::where('nis', $request->nis)->first();

        if(!$siswaaa || !Hash::check($request->password, $siswaaa->password)){
         return redirect()->back()->with('error', 'salah bang');
        }
        $kelas = Kelas::where('id', $siswaaa->kelas_id)->first();
        session([
            'role'=> 'Walas',
            'id' => $siswaaa->id,
            'nig' => $siswaaa->nis,
            'nama' => $siswaaa->nama_siswa,
            'kelas_id' => $siswaaa->kelas_id,
            'nama_kelas' => $kelas->nama_kelas
        ]);

        return redirect('/nilai-raport/showsiswa');
    }
}
