<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
$host = "localhost";
$user = "root";
$pass = "";
$db   = "web1_pertemuan09";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Pengaturan 
$batas = 10; 
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;

$previous = $halaman - 1;
$next = $halaman + 1;

// Hitung total data produk
$data_semua = mysqli_query($koneksi, "SELECT * FROM produk"); 
$jumlah_data = mysqli_num_rows($data_semua);
$total_halaman = ceil($jumlah_data / $batas);

// Ambil data produk dengan JOIN ke tabel kategori dan batasi per halaman
// Catatan: Jika nama kolom di tabel kategori Anda bukan 'nama_kategori', sesuaikan bagian 'kategori.nama_kategori'
$query = mysqli_query($koneksi, "SELECT produk.*, kategori.nama_kategori 
                                 FROM produk 
                                 LEFT JOIN kategori ON produk.id_kategori = kategori.id_kategori 
                                 ORDER BY produk.id_produk ASC 
                                 LIMIT $halaman_awal, $batas");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding: 30px;
            color: #334155;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
        }
        h2 {
            color: #0d9488;
            margin-bottom: 10px;
        }
        hr {
            border: 0;
            height: 2px;
            background-color: #0d9488;
            margin-bottom: 20px;
        }
        .btn-group {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .btn {
            background-color: #0d9488;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.2s;
        }
        .btn:hover {
            background-color: #0f766e;
        }
        .table-wrapper {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead {
            background-color: #0d9488;
            color: white;
        }
        th, td {
            padding: 14px 16px;
            text-align: left;
            font-size: 14px;
        }
        tbody tr {
            border-bottom: 1px solid #f1f5f9;
        }
        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .badge-edit {
            background-color: #d1fae5;
            color: #065f46;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-hapus {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }
        /* Styling Pagination */
        .pagination {
            margin-top: 25px;
            display: flex;
            justify-content: center;
            gap: 6px;
            flex-wrap: wrap;
        }
        .pagination a {
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            background-color: #e2e8f0;
            color: #334155;
            transition: 0.2s;
        }
        .pagination a:hover {
            background-color: #cbd5e1;
        }
        .pagination a.active {
            background-color: #0d9488;
            color: white;
            font-weight: bold;
        }
        .info-halaman {
            text-align: center;
            margin-top: 10px;
            font-size: 13px;
            color: #64748b;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Daftar Produk</h2>
    <hr>

    <div class="btn-group">
        <a href="tambah.php" class="btn">Tambah produk</a>
        <a href="pelanggan.php" class="btn">Data Pelanggan</a>
        <span style="color: #cbd5e1;">|</span>
        <a href="jenis_pelanggan.php" class="btn">Jenis Pelanggan</a>
        <a href="logout.php" style="background-color: #d32f2f; color: white; padding: 10px 16px; text-decoration: none; border-radius: 5px; font-weight: 600; font-size: 14px; margin-left: 8px;">Logout</a>

    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>NAMA</th>
                    <th>MEREK</th>
                    <th>KATEGORI</th>
                    <th>HARGA</th>
                    <th>STOK</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($query)) : ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama_produk']); ?></td>
                    <td><?= htmlspecialchars($row['merek']); ?></td>
                    <td><?= htmlspecialchars($row['nama_kategori'] ?? '-'); ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td><?= $row['stok']; ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id_produk']; ?>" class="badge-edit">Edit</a>
                        <span style="color: #cbd5e1;">|</span>
                        <a href="hapus.php?id=<?= $row['id_produk']; ?>" class="badge-hapus" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Navigasi Halaman (Pagination) -->
    <div class="pagination">
        <?php if ($halaman > 1) : ?>
            <a href="?halaman=<?= $previous; ?>">&laquo; Prev</a>
        <?php endif; ?>

        <?php for ($x = 1; $x <= $total_halaman; $x++) : ?>
            <a href="?halaman=<?= $x; ?>" class="<?= ($halaman == $x) ? 'active' : ''; ?>">
                <?= $x; ?>
            </a>
        <?php endfor; ?>

        <?php if ($halaman < $total_halaman) : ?>
            <a href="?halaman=<?= $next; ?>">Next &raquo;</a>
        <?php endif; ?>
    </div>

    <div class="info-halaman">
        Menampilkan halaman <?= $halaman; ?> dari <?= $total_halaman; ?> (Total <?= $jumlah_data; ?> produk)
    </div>
</div>

</body>
</html>
