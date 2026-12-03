<?php
include 'cek_login.php';
include 'koneksi.php';

// Pengaturan pagination (5 baris per halaman)
$perPage = 5;
$page = (int) ($_GET['page'] ?? 1);
if ($page < 1) {
    $page = 1;
}

$hasilTotal = mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM mahasiswa');
$totalData  = (int) mysqli_fetch_assoc($hasilTotal)['total'];
$totalHalaman = max(1, (int) ceil($totalData / $perPage));
if ($page > $totalHalaman) {
    $page = $totalHalaman;
}
$offset = ($page - 1) * $perPage;

// Ambil data mahasiswa per halaman memakai prepared statement
$stmt = mysqli_prepare($koneksi, 'SELECT id, nim, nama, jurusan, email FROM mahasiswa ORDER BY id ASC LIMIT ? OFFSET ?');
mysqli_stmt_bind_param($stmt, 'ii', $perPage, $offset);
mysqli_stmt_execute($stmt);
$dataMahasiswa = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$jumlahTampil = count($dataMahasiswa);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="table-wrapper">
            <div class="table-title">
                <div>
                    <h2>Kelola <strong>Data Mahasiswa</strong></h2>
                    <div class="user-info">
                        Selamat datang, <strong><?= htmlspecialchars($_SESSION['login']) ?></strong>
                    </div>
                </div>
                <div class="action-bar">
                    <button type="submit" form="formHapus" class="btn btn-danger" onclick="return cekHapusTerpilih();">Hapus</button>
                    <a href="tambah.php" class="btn btn-success">+ Tambah Data</a>
                    <a href="cetak_pdf.php" class="btn btn-info">Ekspor PDF</a>
                    <a href="logout.php" class="btn btn-secondary">Logout</a>
                </div>
            </div>

            <form id="formHapus" action="hapus.php" method="post">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="col-check"><input type="checkbox" id="pilihSemua"></th>
                                <th class="col-no">No</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Jurusan</th>
                                <th>Email</th>
                                <th class="col-actions">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($jumlahTampil === 0): ?>
                                <tr>
                                    <td colspan="7" class="empty-row">Belum ada data mahasiswa.</td>
                                </tr>
                            <?php else: ?>
                                <?php $no = $offset + 1; ?>
                                <?php foreach ($dataMahasiswa as $row): ?>
                                    <tr>
                                        <td class="col-check">
                                            <input type="checkbox" class="pilih-baris" name="ids[]" value="<?= (int) $row['id'] ?>">
                                        </td>
                                        <td class="col-no"><?= $no++ ?></td>
                                        <!-- Amankan output dengan htmlspecialchars() untuk mencegah XSS -->
                                        <td><?= htmlspecialchars($row['nim']) ?></td>
                                        <td><?= htmlspecialchars($row['nama']) ?></td>
                                        <td><?= htmlspecialchars($row['jurusan']) ?></td>
                                        <td><?= htmlspecialchars($row['email']) ?></td>
                                        <td class="col-actions">
                                            <a href="edit.php?id=<?= (int) $row['id'] ?>" class="icon-link icon-edit" title="Edit">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zm17.71-10.21a1 1 0 0 0 0-1.42l-2.34-2.34a1 1 0 0 0-1.42 0l-1.83 1.83 3.75 3.75 1.84-1.82z"/></svg>
                                            </a>
                                            <a href="hapus.php?id=<?= (int) $row['id'] ?>" class="icon-link icon-delete" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?');">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </form>

            <div class="table-footer">
                <div class="hint-text">
                    Menampilkan <strong><?= $jumlahTampil ?></strong> dari <strong><?= $totalData ?></strong> data
                </div>

                <ul class="pagination">
                    <?php if ($page > 1): ?>
                        <li><a href="?page=<?= $page - 1 ?>">Previous</a></li>
                    <?php else: ?>
                        <li class="disabled"><span>Previous</span></li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalHalaman; $i++): ?>
                        <?php if ($i === $page): ?>
                            <li class="active"><span><?= $i ?></span></li>
                        <?php else: ?>
                            <li><a href="?page=<?= $i ?>"><?= $i ?></a></li>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($page < $totalHalaman): ?>
                        <li><a href="?page=<?= $page + 1 ?>">Next</a></li>
                    <?php else: ?>
                        <li class="disabled"><span>Next</span></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>

    <script>
        var pilihSemua = document.getElementById('pilihSemua');
        var checkboxBaris = document.querySelectorAll('.pilih-baris');

        if (pilihSemua) {
            pilihSemua.onclick = function () {
                for (var i = 0; i < checkboxBaris.length; i++) {
                    checkboxBaris[i].checked = pilihSemua.checked;
                }
            };
        }

        function cekHapusTerpilih() {
            for (var i = 0; i < checkboxBaris.length; i++) {
                if (checkboxBaris[i].checked) {
                    return confirm('Yakin ingin menghapus data yang dipilih?');
                }
            }
            alert('Pilih minimal satu data terlebih dahulu.');
            return false;
        }
    </script>
</body>
</html>
