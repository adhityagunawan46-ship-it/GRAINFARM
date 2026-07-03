@extends('layouts.admin')

@section('title','Edit Data Petani')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h4>Edit Data Petani</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('petani.update',$petani->id_petani) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Petani</label>
                    <input type="text" name="nama_petani" class="form-control" value="{{ $petani->nama_petani }}">
                </div>

                <div class="mb-3">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-control">
                        <option value="Laki-laki" {{ $petani->jenis_kelamin=='Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ $petani->jenis_kelamin=='Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>No Telepon</label>
                    <input type="text" name="notelp" class="form-control" value="{{ $petani->notelp }}">
                </div>

                <div class="mb-3">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="4">{{ $petani->alamat }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Lokasi Sawah</label>
                    <input type="text" name="lokasi_sawah" class="form-control" value="{{ $petani->lokasi_sawah }}">
                </div>

                <div class="mb-3">
                    <label>Luas Lahan (Ha)</label>
                    <input type="number" step="0.01" name="luas_lahan" class="form-control" value="{{ $petani->luas_lahan }}">
                </div>
                <button class="btn btn-success">Update</button>
                <a href="{{ route('petani.index') }}" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>
@endsection