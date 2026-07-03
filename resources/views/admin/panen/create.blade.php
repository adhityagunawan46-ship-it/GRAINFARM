@extends('layouts.admin')

@section('title','Tambah Data Panen')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h4>Tambah Data Panen</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('panen.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Nama Petani</label>
                    <select name="id_petani" class="form-control">
                        <option value="">--Pilih Petani--</option>
                        @foreach($petani as $item)
                        <option value="{{ $item->id_petani }}">
                        {{ $item->nama_petani }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Tanggal Tanam</label>
                    <input type="date" name="tgl_tanam" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Estimasi Panen</label>
                    <input type="date" name="estimasi_panen" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Tanggal Panen</label>
                    <input type="date" name="tgl_panen" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Hasil Panen (Kg)</label>
                    <input type="number" name="hasil_panen" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Status Panen</label>
                    <select name="status_panen" class="form-control">
                        <option value="">-- Pilih Status --</option>
                        <option value="Belum Panen">Belum Panen</option>
                        <option value="Sudah Panen">Sudah Panen</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Periode Panen</label>
                    <select name="periode_panen" class="form-control">
                        <option value="">-- Pilih Periode --</option>
                        <option value="MT 1">MT 1</option>
                        <option value="MT 2">MT 2</option>
                        <option value="MT 3">MT 3</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Varietas Padi</label>
                    <input type="text" name="varietas_padi" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Harga Gabah</label>
                    <input type="number" step="0.01" name="harga_gabah" class="form-control">
                </div>

                <button class="btn btn-success">Simpan</button>
                <a href="{{ route('panen.index') }}" class="btn btn-secondary">Kembali</a>

            </form>

        </div>

    </div>

</div>
@endsection