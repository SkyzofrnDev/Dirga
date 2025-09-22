@extends('layout.main')
@section('content')
<center>
    <h1> Rekap Nilai Raport <br> Kelas {{$kelas->nama_kelas}}</h1>

    <h3 style="color: green">{{session('success')}}</h3>
    <h3 style="color: red">{{session('error')}}</h3>
    <table class="table-show">
        <tr>
            <th class="border-head">No</th>
            <th class="border-head">NIS</th>
            <th class="border-head">Nama Siswa</th>
            <th class="border-head">Matematika</th>
            <th class="border-head">B. Indonesia</th>
            <th class="border-head">B. Inggris</th>
            <th class="border-head">Kejuruan</th>
            <th class="border-head">Pilihan</th>
            <th class="border-head">Rata-Rata</th>
            <th class="border-head">Action</th>
        </tr>
        @foreach ($data_nilai as $item)
        <tr>
            <td class="border-data">{{$loop->iteration}}</td>
            <td class="border-data">{{$item->siswa->nis}}</td>
            <td class="border-data">{{$item->siswa->nama_siswa}}</td>
            <td class="border-data">{{$item->matematika}}</td>
            <td class="border-data">{{$item->indonesia}}</td>
            <td class="border-data">{{$item->inggris}}</td>
            <td class="border-data">{{$item->kejuruan}}</td>
            <td class="border-data">{{$item->pilihan}}</td>
            <td class="border-data">{{$item->rata_rata}}</td>
            <td class="border-data">
                <div class="action">
                    <a href="/nilai-raport/show/{{$item->id}}"><button class="index-button">View</button></a>
                    <a href="/nilai-raport/edit/{{$item->id}}"><button class="index-button">Edit</button></a>
                    <a href="/nilai-raport/destroy/{{$item->id}}"><button class="index-button">Delete</button></a>
                </div>
            </td>
        </tr>
        
        @endforeach
    </table>
</center>
    
@endsection