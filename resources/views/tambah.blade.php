<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">PT. Rangga</span>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-sm">
                    <div class="card-header">
                        Tambah Karyawan Baru
                    </div>

                    <div class="card-body">
                        <form action="{{ url('/tambah') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" placeholder="Ex: Pria Solo"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Posisi / Jabatan</label>
                                <select name="posisi" class="form-select" required>
                                    <option value="">Pilih Posisi</option>
                                    <option value="Project Manager">Project Manager</option>
                                    <option value="Programmer">Programmer</option>
                                    <option value="Designer">Designer</option>
                                    <option value="Staff">Staff</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Gaji (IDR)</label>
                                <input type="number" name="gaji" class="form-control" placeholder="Ex: 5000000" min="0"
                                    step="0.01" required>
                                <small class="text-muted">
                                    Masukkan angka tanpa tanda titik atau koma.
                                </small>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ url('/') }}" class="btn btn-secondary btn-sm">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-primary btn-sm">
                                    Simpan Data
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>