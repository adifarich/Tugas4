<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Anggota Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>
    <?php
    //Include functions
    require_once 'functions_anggota.php';
    
    //Data anggota
    $anggota_list = [
        [
            "id" => "AGT-001",
            "nama" => "Budi Santoso",
            "email" => "budi@email.com",
            "telepon" => "081234567890",
            "alamat" => "Jakarta",
            "tanggal_daftar" => "2024-01-15",
            "status" => "Aktif",
            "total_pinjaman" => 5
        ],
        [
            "id" => "AGT-002",
            "nama" => "Adi Farich",
            "email" => "adi@email.com",
            "telepon" => "082345678901",
            "alamat" => "Kesesi",
            "tanggal_daftar" => "2024-02-10",
            "status" => "Aktif",
            "total_pinjaman" => 8
        ],
        [
            "id" => "AGT-003",
            "nama" => "Guntoro Yudho",
            "email" => "yudho@email.com",
            "telepon" => "083456789012",
            "alamat" => "Pekalongan",
            "tanggal_daftar" => "2024-03-05",
            "status" => "Non-Aktif",
            "total_pinjaman" => 2
        ],
        [
            "id" => "AGT-004",
            "nama" => "Anggun Cecan",
            "email" => "anggun@email.com",
            "telepon" => "084567890123",
            "alamat" => "Comal",
            "tanggal_daftar" => "2024-01-20",
            "status" => "Aktif",
            "total_pinjaman" => 10
        ],
        [
            "id" => "AGT-005",
            "nama" => "Slamet Hidayat",
            "email" => "Slamet@email.com",
            "telepon" => "085678901234",
            "alamat" => "Pekalongan",
            "tanggal_daftar" => "2024-02-25",
            "status" => "Non-Aktif",
            "total_pinjaman" => 3
        ]
    ];

    $total = hitung_total_anggota($anggota_list);
    $aktif = hitung_anggota_aktif($anggota_list);
    $nonaktif = $total - $aktif;
    $rata = hitung_rata_rata_pinjaman($anggota_list);
    $teraktif = cari_anggota_teraktif($anggota_list);

    $persen_aktif = ($aktif/$total)*100;
    $persen_nonaktif = ($nonaktif/$total)*100;
    ?>
    
    <div class="container mt-5">
        <h1 class="mb-4"><i class="bi bi-people"></i> Sistem Anggota Perpustakaan</h1>
        
        <!-- Dashboard Statistik -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white p-3">
                    <h6>Total Anggota</h6>
                    <h3><?= $total ?></h3>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-success text-white p-3">
                    <h6>Aktif</h6>
                    <h3><?= number_format($persen_aktif,1) ?>%</h3>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-danger text-white p-3">
                    <h6>Non-Aktif</h6>
                    <h3><?= number_format($persen_nonaktif,1) ?>%</h3>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-warning text-dark p-3">
                    <h6>Rata Pinjaman</h6>
                    <h3><?= number_format($rata,1) ?></h3>
                </div>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Daftar Anggota</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                            <th>Total Pinjaman</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($anggota_list as $a): ?>
                        <tr>
                            <td><?= $a['id'] ?></td>
                            <td><?= $a['nama'] ?></td>
                            <td><?= validasi_email($a['email']) ? $a['email'] : "Invalid" ?></td>
                            <td><?= $a['telepon'] ?></td>
                            <td>
                                <span class="badge <?= $a['status']=="Aktif" ? "bg-success" : "bg-danger" ?>">
                                    <?= $a['status'] ?>
                                </span>
                            </td>
                            <td><?= format_tanggal_indo($a['tanggal_daftar']) ?></td>
                            <td><?= $a['total_pinjaman'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    //Anggota Teraktif
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Anggota Teraktif</h5>
            </div>
            <div class="card-body">
                <h5><?= $teraktif['nama'] ?></h5>
                <p>Total Pinjaman: <strong><?= $teraktif['total_pinjaman'] ?></strong></p>
                <p>Status: 
                    <span class="badge <?= $teraktif['status']=="Aktif" ? "bg-success" : "bg-danger" ?>">
                        <?= $teraktif['status'] ?>
                    </span>
                </p>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>