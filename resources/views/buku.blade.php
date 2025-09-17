@extends('layouts.main')
@section('title', 'Daftar Buku')
@section('content')
    <h2>Daftar Buku</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Tahun Terbit</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Laskar Pelangi</td>
                <td>Andrea Hirata</td>
                <td>2005</td>
            </tr>
            <tr>
                <td>Madilog</td>
                <td>Tan Malaka</td>
                <td>1951</td>
            </tr>
            <tr>
                <td>Matahari</td>
                <td>Tere Liye</td>
                <td>2016</td>
            </tr>
        </tbody>
    </table>

@endsection