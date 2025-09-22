@extends('layout.main')
@section('content')
<center>
    <form action="/nilai-raport/update/{{$nilai->id}}" method="POST">
        @csrf
        <h3 style="color: red">{{session('error')}}</h3>
    <table>
        <tr class="position">
            <td><label for="">Nama Walas</label></td>
            <td><label for="">{{$walas->nama_walas}}</label></td>
        </tr>
        <tr class="position">
            <td><label for="">Nama Siswa</label></td>
            <td>
                <input type="text" value="{{$siswa->id}}" name="siswa_id" hidden id="">
                <input type="text" value="{{$siswa->nama_siswa}}" readonly>
            </td>
        </tr>
        <tr class="position">
            <td><label for="">Matematika</label></td>
            <td><input type="number" max="100" name="matematika" value="{{$nilai->matematika}}"></td>
        </tr>
        <tr class="position">
            <td><label for="">Bahasa Indonesia</label></td>
            <td><input type="number" name="indonesia" id="" value="{{$nilai->indonesia}}"></td>
        </tr>
        <tr class="position">
            <td><label for="">Bahasa Inggris</label></td>
            <td><input type="number" name="inggris" id="" value="{{$nilai->inggris}}"></td>
        </tr>
        <tr class="position">
            <td><label for="">Kejuruan</label></td>
            <td><input type="number" name="kejuruan" id="" value="{{$nilai->kejuruan}}"></td>
        </tr>
        <tr class="position">
            <td><label for="">Pilihan</label></td>
            <td><input type="number" name="pilihan" id="" value="{{$nilai->pilihan}}"></td>
        </tr>

    </table>
    <button type="submit">Simpan</button>
</form>
</center>

@endsection
