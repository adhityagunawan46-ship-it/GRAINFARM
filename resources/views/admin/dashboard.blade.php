@extends('layouts.admin')

@section('title','Dashboard Admin')

@section('content')

<div class="container-fluid">

    <div class="row">

        <!-- Card Petani -->
        <div class="col-lg-3 mb-4">

            <div class="card dashboard-card">

                <div class="card-body">

                    <h6>Total Petani</h6>

                    <h2>{{ $totalPetani }}</h2>

                    <i class="bi bi-person-fill dashboard-icon"></i>

                </div>

            </div>

        </div>


        <!-- Card Panen -->
        <div class="col-lg-3 mb-4">

            <div class="card dashboard-card">

                <div class="card-body">

                    <h6>Total Panen</h6>

                    <h2>{{ $totalPanen }}</h2>

                    <i class="bi bi-basket-fill dashboard-icon"></i>

                </div>

            </div>

        </div>

        <!-- Card Luas Sawah -->
        <div class="col-lg-3 mb-4">

            <div class="card dashboard-card">

                <div class="card-body">

                    <h6>Total Luas Lahan</h6>

                    <h2>{{ $totalLahan }} Ha</h2>

                    <i class="bi bi-globe dashboard-icon"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="row">

        <!-- Aktivitas -->
        <div class="col-lg-8">

            <div class="card">

                <div class="card-header">

                    Aktivitas Terbaru

                </div>

                <div class="card-body">

                    <table class="table table-striped">

                        <thead>

                            <tr>

                                <th>No</th>

                                <th>Aktivitas</th>

                                <th>Status</th>

                            </tr>

                        </thead>

                        <tbody>

                            <tr>

                                <td>1</td>

                                <td>Data Petani ditambahkan</td>

                                <td><span class="badge bg-success">Selesai</span></td>

                            </tr>

                            <tr>

                                <td>2</td>

                                <td>Data Distribusi diperbarui</td>

                                <td><span class="badge bg-warning">Proses</span></td>

                            </tr>

                            <tr>

                                <td>3</td>

                                <td>Data Panen masuk</td>

                                <td><span class="badge bg-primary">Baru</span></td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <!-- Ringkasan -->
        <div class="col-lg-4">

            <div class="card">

                <div class="card-header">

                    Ringkasan

                </div>

                <div class="card-body">

                    <p>Total Petani :
                        <strong>{{ $totalPetani }}</strong>
                    </p>

                    <p>Total Panen :
                        <strong>{{ $totalPanen }}</strong>
                    </p>

                    <p>Total Luas :
                        <strong>{{ $totalLahan }} Ha</strong>
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection