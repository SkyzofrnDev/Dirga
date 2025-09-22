@extends('layout.main')
@section('content')
<center>
    <form action="/nilai-raport/store" method="POST">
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
                <select name="siswa_id" id="">
                    <option value="">PILIH SISWA</option>
                    @foreach ($siswa as $item)
                        <option value="{{$item->id}}">{{$item->nama_siswa}}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="position">
            <td><label for="">Matematika</label></td>
            <td><input type="number" name="matematika" max="100" id=""></td>
        </tr>
        <tr class="position">
            <td><label for="">Bahasa Indonesia</label></td>
            <td><input type="number" name="indonesia" max="100" id=""></td>
        </tr>
        <tr class="position">
            <td><label for="">Bahasa Inggris</label></td>
            <td><input type="number" name="inggris" max="100" id=""></td>
        </tr>
        <tr class="position">
            <td><label for="">Kejuruan</label></td>
            <td><input type="number" name="kejuruan" max="100" id=""></td>
        </tr>
        <tr class="position">
            <td><label for="">Pilihan</label></td>
            <td><input type="number" name="pilihan" id=""></td>
        </tr>

    </table>
    <button type="submit">Simpan</button>
</form>
</center>

@endsection
