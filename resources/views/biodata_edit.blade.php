<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Biodata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-success navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">SiBio</a>
        </div>
    </nav>

    <div class="container mt-3">
        <h3>Edit Biodata</h3>

        <form action="/biodata/{{ $siswa->id_siswa }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama_siswa" 
                       value="{{ $siswa->nama_siswa }}" 
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select">
                    <option value="Laki-laki" {{ $siswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ $siswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" 
                       value="{{ $siswa->tempat_lahir }}" 
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" 
                       value="{{ $siswa->tanggal_lahir }}" 
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3">{{ $siswa->alamat }}</textarea>
            </div>

            <button class="btn btn-primary">Update</button>
        </form>
    </div>
</body>
</html>
