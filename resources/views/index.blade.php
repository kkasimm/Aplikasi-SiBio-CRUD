<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda - SiBio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-success" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">SiBio</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="/">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/biodata">Biodata</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row mt-4 g-4">
            <h3 class="fw-bold">Selamat Datang, Admin! 🎉</h3>
            <p class="text-muted">Dashboard ringkas aplikasi biodata siswa</p>

            <!-- Card Jumlah Siswa -->
            <div class="col-md-4 d-flex">
                <div class="card shadow-sm border-0 h-100 w-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Jumlah Siswa</h5>
                        <h2 class="fw-bold text-success">{{ $jumlah }}</h2>
                        <p class="text-muted mb-3">Total data tersimpan</p>
                        <div class="mt-auto">
                            <a href="/biodata" class="btn btn-success w-100">Lihat Data</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Tambah Data -->
            <div class="col-md-4 d-flex">
                <div class="card shadow-sm border-0 h-100 w-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Tambah Siswa</h5>
                        <p class="text-muted mb-3">Ingin menambah data cepat?</p>
                        <div class="mt-auto">
                            <a href="/biodata/create" class="btn btn-primary w-100">Tambah Sekarang</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Info Sistem -->
            <div class="col-md-4 d-flex">
                <div class="card shadow-sm border-0 h-100 w-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Info Sistem</h5>
                        <p class="text-muted">Aplikasi SiBio berjalan lancar 🚀</p>
                        <p class="small">Tetap semangat admin, data yang rapi bikin hidup lebih happy 😎</p>
                        <div class="mt-auto"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <nav class="navbar bg-body-tertiary fixed-bottom">
        <div class="container-fluid d-flex justify-content-between">
            <span>Aplikasi Biodata Siswa</span>
            <span>Dibuat oleh: Kasim Gamtenk</span>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>