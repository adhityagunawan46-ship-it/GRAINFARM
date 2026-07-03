@extends('layouts.admin')

@section('title','Edit Data Panen')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h4>Edit Data Panen</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('panen.update',$panen->id_panen) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Petani</label>
                    <select name="id_petani" class="form-control">
                        @foreach($petani as $item)
                        <option value="{{ $item->id_petani }}" {{ $panen->id_petani==$item->id_petani ? 'selected' : '' }}>
                        {{ $item->nama_petani }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Tanggal Tanam</label>
                    <input type="date" name="tgl_tanam" class="form-control" value="{{ $panen->tgl_tanam }}">
                </div>

                <div class="mb-3">
                    <label>Estimasi Panen</label>
                    <input type="date" name="estimasi_panen" class="form-control" value="{{ $panen->estimasi_panen }}">
                </div>

                <div class="mb-3">
                    <label>Tanggal Panen</label>
                    <input type="date" name="tgl_panen" class="form-control" value="{{ $panen->tgl_panen }}">
                </div>

                <div class="mb-3">
                    <label>Hasil Panen (Kg)</label>
                    <input type="number" name="hasil_panen" class="form-control" value="{{ $panen->hasil_panen }}">
                </div>

                <div class="mb-3">
                    <label>Status Panen</label>
                    <select name="status_panen" class="form-control">
                        <option value="Belum Panen" {{ $panen->status_panen=='Belum Panen' ? 'selected' : '' }}>Belum Panen</option>
                        <option value="Sudah Panen" {{ $panen->status_panen=='Sudah Panen' ? 'selected' : '' }}>Sudah Panen</option>
                    </select>
                </div>
                <div class="mb-3">
                <label>Periode Panen</label>
                    <select name="periode_panen" class="form-control">
                    <option value="MT 1" {{ $panen->periode_panen=='MT 1'?'selected':'' }}>MT 1</option>
                    <option value="MT 2" {{ $panen->periode_panen=='MT 2'?'selected':'' }}>MT 2</option>
                    <option value="MT 3" {{ $panen->periode_panen=='MT 3'?'selected':'' }}>MT 3</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Harga Gabah</label>
                    <input type="number" step="0.01" name="harga_gabah" class="form-control" value="{{ $panen->harga_gabah }}">
                </div>

                <button class="btn btn-success">Update</button>
                <a href="{{ route('panen.index') }}" class="btn btn-secondary">Kembali</a>

            </form>

        </div>

    </div>

</div>
@endsection