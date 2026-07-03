@extends('layouts.admin')

@section('title','Data Petani')

@section('content')
<div class="container-fluid">

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Data Petani</h4>
            <a href="{{ route('petani.create') }}" class="btn btn-success">
                Tambah Data
            </a>
        </div>

        <div class="card-body">

            <form action="{{ route('petani.index') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari Nama Petani..." value="{{ request('search') }}">
                    <button class="btn btn-success">Cari</button>
                </div>
            </form>

            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Petani</th>
                        <th>Jenis Kelamin</th>
                        <th>No Telepon</th>
                        <th>Alamat</th>
                        <th>Lokasi Sawah</th>
                        <th>Luas Lahan (Ha)</th>
                        <th width="170">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($petani as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_petani }}</td>
                        <td>{{ $item->jenis_kelamin }}</td>
                        <td>{{ $item->notelp }}</td>
                        <td>{{ $item->alamat }}</td>
                        <td>{{ $item->lokasi_sawah }}</td>
                        <td>{{ $item->luas_lahan }}</td>
                        <td>
                            <a href="{{ route('petani.edit',$item->id_petani) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('petani.destroy',$item->id_petani) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin ingin menghapus data ini?')" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Data belum tersedia.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection