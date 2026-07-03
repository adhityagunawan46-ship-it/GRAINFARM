@extends('layouts.admin')

@section('title','Data Panen')

@section('content')
<div class="container-fluid">

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Data Panen</h4>
            <a href="{{ route('panen.create') }}" class="btn btn-success">Tambah Data</a>
        </div>

        <div class="card-body">

            <form action="{{ route('panen.index') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari Lokasi Sawah..." value="{{ request('search') }}">
                    <button class="btn btn-success">Cari</button>
                </div>
            </form>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Petani</th>
                        <th>Tgl Tanam</th>
                        <th>Estimasi</th>
                        <th>Tgl Panen</th>
                        <th>Hasil</th>
                        <th>Status</th>
                        <th>Periode</th>
                        <th>Varietas</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($panen as $item)

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->petani->nama_petani }}</td>
                        <td>{{ $item->sawah->lokasi }}</td>
                        <td>{{ $item->tgl_tanam }}</td>
                        <td>{{ $item->estimasi_panen }}</td>
                        <td>{{ $item->tgl_panen }}</td>
                        <td>{{ $item->hasil_panen }}</td>
                        <td>{{ $item->status_panen }}</td>
                        <td>{{ $item->periode_panen }}</td>
                        <td>{{ $item->varietas_padi }}</td>
                        <td>Rp {{ number_format($item->harga_gabah,0,',','.') }}</td>

                        <td>
                            <a href="{{ route('panen.edit',$item->id_panen) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('panen.destroy',$item->id_panen) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                            </form>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="10" class="text-center">Data belum tersedia.</td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
@endsection