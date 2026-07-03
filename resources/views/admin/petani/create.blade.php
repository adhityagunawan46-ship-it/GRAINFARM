@extends('layouts.admin')

@section('title','Tambah Data Petani')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h4>Tambah Data Petani</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('petani.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Nama Petani</label>
                    <input type="text" name="nama_petani" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-control">
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>No Telepon</label>
                    <input type="text" name="notelp" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="4"></textarea>
                </div>
                <div class="mb-3">
                    <label>Lokasi Sawah</label>
                    <input type="text" name="lokasi_sawah" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Luas Lahan (Ha)</label>
                    <input type="number" step="0.01" name="luas_lahan" class="form-control">
                </div>
                <button class="btn btn-success">Simpan</button>
                <a href="{{ route('petani.index') }}" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>
@endsection