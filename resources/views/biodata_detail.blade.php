<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Detail Biodata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-success navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">SiBio</a>
        </div>
    </nav>

    <div class="container mt-3">
        <h3>Detail Biodata</h3>

        <div class="mb-3">
            <label>Nama</label>
            <input class="form-control" type="text" value="{{ $siswa->nama_siswa }}" readonly>
        </div>

        <div class="mb-3">
            <label>Jenis Kelamin</label>
            <input class="form-control" type="text" value="{{ $siswa->jenis_kelamin }}" readonly>
        </div>

        <div class="mb-3">
            <label>Tempat Lahir</label>
            <input class="form-control" type="text" value="{{ $siswa->tempat_lahir }}" readonly>
        </div>

        <div class="mb-3">
            <label>Tanggal Lahir</label>
            <input class="form-control" type="text" value="{{ $siswa->tanggal_lahir }}" readonly>
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <textarea class="form-control" rows="3" readonly>{{ $siswa->alamat }}</textarea>
        </div>

    </div>
</body>
</html>
