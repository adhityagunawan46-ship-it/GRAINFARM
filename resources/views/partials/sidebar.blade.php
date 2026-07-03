<div class="sidebar">

    <div class="logo">

        <img src="{{ asset('img/logo.jpg') }}" width="55">

        <h3>GrainFarm</h3>

    </div>

    <a href="/dashboard/admin" class="menu active">

        <i class="bi bi-house"></i>

        Dashboard

    </a>

    <h6 class="judul">MASTER DATA</h6>

    <button class="dropdown-btn">

        <span>
            <i class="bi bi-person-vcard"></i>
            Master Data
        </span>
        <i class="bi bi-chevron-down"></i>

    </button>

    <div class="dropdown-container">
        <a href="{{ route('petani.index') }}">Data Petani</a>
        <a href="/panen">Data Panen</a>

    </div>
    <a href="/pemasok" class="menu">
        <i class="bi bi-people"></i>
        Data Distributor
    </a>

    <a href="/konsumen" class="menu">
        <i class="bi bi-person"></i>
        Data Konsumen
    </a>

    <a href="/katalog" class="menu">
        <i class="bi bi-bag"></i>
        Data Beras
    </a>

    <hr>
    <h6 class="judul">TRANSAKSI</h6>
    <a href="/distribusi" class="menu">
        <i class="bi bi-truck"></i>
        Distribusi Beras
    </a>

    <button class="dropdown-btn">
        <span>
            <i class="bi bi-cart-check"></i>
            Pesanan
        </span>

        <i class="bi bi-chevron-down"></i>
    </button>

    <div class="dropdown-container">
        <a href="/pesanan-gabah">
            Pesanan Gabah
        </a>
        <a href="/pesanan-beras">
            Pesanan Beras
        </a>
    </div>

    <hr>
    <h6 class="judul">LAPORAN</h6>
    <button class="dropdown-btn">
        <span>
            <i class="bi bi-file-earmark-text"></i>
            Laporan
        </span>
        <i class="bi bi-chevron-down"></i>
    </button>
    <div class="dropdown-container">
        <a href="/laporan-transaksi">
            Laporan Transaksi
        </a>
        <a href="/laporan-produksi">
            Laporan Produksi
        </a>
    </div>

</div>