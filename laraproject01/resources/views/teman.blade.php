@extends('layouts.app')

@section('judulpage', 'Welcome Page')

@section('konten')
<div class="container mt-4">
    <h3 class="text-center">Data Teman</h3>

    @if(empty($dt) || count($dt) === 0)
        <p>Tidak ada Data</p>
    @else
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID Buku</th>
            <th>Nama Teman</th>
            <th>Alamat</th>
            <th>Kota</th>
            <th>Telp</th>
            <th>WA</th>
          </tr>
        </thead>
        <tbody>
          @foreach($dt as $d)
          <tr>
            <td>{{ $d['idbuku'] }}</td>
            <td>{{ $d['namateman'] }}</td>
            <td>Jl. Merdeka No. 10</td>
            <td>Bandung</td>
            <td>08123456789</td>
            <td>08123456789</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @endif
</div>
@endsection
