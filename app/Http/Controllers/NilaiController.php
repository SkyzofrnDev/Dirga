<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\Walas;
use App\Models\Siswa;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index(){
        
        $walas = Walas::find(session('id'));
        $data_nilai = Nilai::whereHas('siswa', function ($query) use ($walas) {
            $query->where('kelas_id', $walas->kelas_id);
        })->with('siswa')->get();
        $kelas = Kelas::where('id', $walas->kelas_id)->first();

        return view('nilai.index', compact(['data_nilai', 'walas', 'kelas']));
    }

    public function create(){
        $walas = Walas::find(session('id'));
        $siswa = Siswa::where('kelas_id', $walas->kelas_id)->get();

        return view('nilai.create', ['siswa' => $siswa, 'walas' =>$walas]);
    }

    public function store(Request $request){
        $data_nilai = $request->validate([
            'siswa_id' => ['required'],
            'matematika' => ['required'],
            'indonesia' => ['required'],
            'inggris' => ['required'],
            'kejuruan' => ['required'],
            'pilihan' => ['required'],
        ]);
        $data_nilai['walas_id'] = session('id');
        $data_nilai['rata_rata'] = round((
            $data_nilai['matematika'] +
            $data_nilai['indonesia'] +
            $data_nilai['inggris'] +
            $data_nilai['kejuruan'] +
            $data_nilai['pilihan'] 
        )/5);

        $cek_nilai = Nilai::where('siswa_id', $request->siswa_id)->first();

        if(!$cek_nilai){
            Nilai::create($data_nilai);
            return redirect('/nilai-raport/index')->with('success', 'kacau bray bisa jwkaw');
        }else{
            return redirect()->back()->with('error', 'kagabisa udahada datany');
        }
    }

    public function update(Request $request, Nilai $nilai){
        
        $data_nilai = $request->validate([
            'siswa_id' => ['required'],
            'matematika' => ['required', 'numeric'],
            'indonesia' => ['required', 'numeric'],
            'inggris' => ['required', 'numeric'],
            'kejuruan' => ['required', 'numeric'],
            'pilihan' => ['required', 'numeric'],
        ]);
        $data_nilai['walas_id'] = session('id');
        $data_nilai['rata_rata'] = round((
            $data_nilai['matematika'] +
            $data_nilai['indonesia'] +
            $data_nilai['inggris'] +
            $data_nilai['kejuruan'] +
            $data_nilai['pilihan'] 
        )/5);

            $nilai->update($data_nilai);
            return redirect('/nilai-raport/index')->with('success', 'kacau bray bisa jwkaw');
       
    }


    public function edit(Nilai $nilai){
        $walas = Walas::find(session('id'));
        $siswa = Siswa::where('id', $nilai->siswa_id)->first();
        return view('nilai.edit', ['siswa' => $siswa, 'walas' => $walas, 'nilai' => $nilai]);
    }

    public function gradeNilai($nilai){
        if($nilai >= 90){
            return 'A';
        }else if($nilai >= 80){
            return 'B';
        }else if($nilai >= 70){
            return 'C';
        }else if($nilai >= 60){
            return 'D';
        }else{
            return 'E';
        }

    }
    public function showNilai($id){
        $nilai = Nilai::where('id', $id)->first();
        $siswa = Siswa::where('id', $nilai->siswa_id)->first();
        $walas = Walas::find(session('id'));
        $kelas = Kelas::where('id', $siswa->kelas_id)->first();

        $data_nilai = [
            'matematika' => $nilai->matematika,
            'matematika_grade'=> $this->gradeNilai($nilai->matematika),
            'indonesia' => $nilai->indonesia,
            'indonesia_grade'=> $this->gradeNilai($nilai->indonesia),
            'inggris' => $nilai->inggris,
            'inggris_grade'=> $this->gradeNilai($nilai->inggris),
            'kejuruan' => $nilai->kejuruan,
            'kejuruan_grade'=> $this->gradeNilai($nilai->kejuruan),
            'pilihan' => $nilai->pilihan,
            'pilihan_grade'=> $this->gradeNilai($nilai->pilihan),
            'rata_rata' => $nilai->rata_rata,
            'rata_rata_grade'=> $this->gradeNilai($nilai->rata_rata),
        ];
        
        return view('nilai.show', ['data_nilai' => $data_nilai, 'siswa' => $siswa, 'walas' => $walas, 'kelas' => $kelas]);
    }

    public function show(){
        $siswa = Siswa::where('id', session('id'))->first();
        $nilai = Nilai::where('siswa_id', session('id'))->first();
        if(!$nilai){
            return redirect('/')->with('error', 'ga ada nilainy tunggu dulu y');
        }
        $walas = Walas::where('id', $nilai->walas_id)->first();
        $kelas = Kelas::where('id', $siswa->kelas_id)->first();

        $data_nilai = [
            'matematika' => $nilai->matematika,
            'matematika_grade'=> $this->gradeNilai($nilai->matematika),
            'indonesia' => $nilai->indonesia,
            'indonesia_grade'=> $this->gradeNilai($nilai->indonesia),
            'inggris' => $nilai->inggris,
            'inggris_grade'=> $this->gradeNilai($nilai->inggris),
            'kejuruan' => $nilai->kejuruan,
            'kejuruan_grade'=> $this->gradeNilai($nilai->kejuruan),
            'pilihan' => $nilai->pilihan,
            'pilihan_grade'=> $this->gradeNilai($nilai->pilihan),
            'rata_rata' => $nilai->rata_rata,
            'rata_rata_grade'=> $this->gradeNilai($nilai->rata_rata),
        ];
        
        return view('nilai.showw', ['data_nilai' => $data_nilai, 'siswa' => $siswa, 'walas' => $walas, 'kelas' => $kelas]);
    }

    public function destroy(Nilai $nilai){
        $nilai->delete();
        return redirect('/nilai-raport/index')->with('success', 'mantap keapus' );
    }
}
