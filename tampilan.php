<?php
require_once __DIR__ . '/classes/DaftarTransaksi.php';
require_once __DIR__ . '/classes/AntreanProduksi.php';
require_once __DIR__ . '/classes/RiwayatPenjualan.php';
require_once __DIR__ . '/classes/Persediaan.php';
require_once __DIR__ . '/fungsi.php';

$halaman         = $halaman         ?? 'dasbor';
$tanggal         = $tanggal         ?? date('d M Y');
$pesan           = $pesan           ?? '';
$gagal           = $gagal           ?? false;
$stok            = $stok            ?? new Persediaan();
$antrean         = $antrean         ?? new AntreanProduksi();
$penjualan       = $penjualan       ?? new RiwayatPenjualan();
$resep           = $resep           ?? require __DIR__ . '/resep.php';
$riwayatBahan    = $riwayatBahan    ?? [];
$riwayatProduksi = $riwayatProduksi ?? [];
$totalProduk     = $totalProduk     ?? 0;
$totalTerjual    = $totalTerjual    ?? 0;
$bahanMax        = $bahanMax        ?? 1;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Baketory · Bakery Inventory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="wadah baris">
        <a class="merek" href="?hal=dasbor">Baketory</a>
        <nav>
            <a href="?hal=dasbor"    class="<?= $halaman === 'dasbor'    ? 'aktif' : '' ?>">Dasbor</a>
            <a href="?hal=bahan"     class="<?= $halaman === 'bahan'     ? 'aktif' : '' ?>">Bahan</a>
            <a href="?hal=produksi"  class="<?= $halaman === 'produksi'  ? 'aktif' : '' ?>">Produksi</a>
            <a href="?hal=penjualan" class="<?= $halaman === 'penjualan' ? 'aktif' : '' ?>">Penjualan</a>
            <a href="?hal=resep"     class="<?= $halaman === 'resep'     ? 'aktif' : '' ?>">Resep</a>
        </nav>
        <div class="baris">
            <span class="tanggal"><?= teks($tanggal) ?></span>
            <form method="post">
                <input type="hidden" name="aksi" value="reset">
                <button type="submit" class="sekunder">Reset</button>
            </form>
        </div>
    </div>
</header>

<main class="wadah">


    <?php if ($pesan !== ''): ?>
       
        <p class="pesan <?= $gagal ? 'gagal' : '' ?>"><?= teks($pesan) ?></p>
    <?php endif; ?>

  
    <?php if ($halaman === 'dasbor'): ?>

        <section class="grid-4">
            <div class="kartu stat"><span>Bahan Baku</span><strong><?= count($stok->bahan) ?></strong></div>
            <div class="kartu stat"><span>Roti Siap Jual</span><strong><?= $totalProduk ?></strong></div>
            <div class="kartu stat"><span>Antrean Produksi</span><strong><?= count($antrean->isi) ?></strong></div>
            <div class="kartu stat sorot"><span>Roti Terjual</span><strong><?= $totalTerjual ?></strong></div>
        </section>

        <section class="grid-2">
            <?php
            tampilPanelStokBahan($stok->bahan, $bahanMax);
            tampilPanelProduk($stok->produk);
            ?>
        </section>

        <section class="grid-2">
            <?php
            tampilPanelAntrean($antrean, 'dasbor', false);
            tampilPanelPenjualan($penjualan, 'dasbor', false);
            ?>
        </section>

    <?php elseif ($halaman === 'bahan'): ?>

        <section class="grid-2">
            <?php
            tampilPanelStokBahan($stok->bahan, $bahanMax);
            tampilForm('Tambah Bahan Masuk', 'Catat stok bahan masuk.', 'masuk', 'Bahan', $stok->bahan, 'gram', 'Tambah Bahan', 'bahan');
            ?>
        </section>

        <section class="blok-bawah">
            <?php
            tampilTabelRiwayat(
                'Riwayat Bahan Masuk',
                'Daftar penambahan stok bahan baku terbaru.',
                $riwayatBahan,
                'Nama Bahan',
                'g',
                'Belum ada riwayat bahan masuk.'
            );
            ?>
        </section>

    <?php elseif ($halaman === 'produksi'): ?>

        <section class="grid-2">
            <?php
            tampilForm('Tambah Antrean Produksi', 'Masukkan pesanan produksi roti.', 'antre', 'Roti', $stok->produk, 'buah', 'Masuk Antrean', 'produksi');
            tampilPanelAntrean($antrean, 'produksi');
            ?>
        </section>

        <section class="grid-2">
            <?php
            tampilPanelProduk($stok->produk);
            tampilTabelRiwayat(
                'Riwayat Produksi Selesai',
                'Daftar produksi roti yang telah selesai diproses.',
                $riwayatProduksi,
                'Nama Roti',
                'buah',
                'Belum ada produksi yang selesai.'
            );
            ?>
        </section>

    <?php elseif ($halaman === 'penjualan'): ?>

        <section class="grid-2">
            <?php
            tampilForm('Catat Penjualan Roti', 'Catat transaksi penjualan roti.', 'jual', 'Roti', $stok->produk, 'buah', 'Jual Roti', 'penjualan');
            tampilPanelProduk($stok->produk);
            ?>
        </section>

        <section class="blok-bawah">
            <?php tampilPanelPenjualan($penjualan, 'penjualan'); ?>
        </section>

    <?php else: ?>

        <section class="grid-3">
            <?php foreach ($resep as $namaRoti => $takaran):  ?>
                <div class="kartu">
                    <h2><?= teks($namaRoti) ?></h2>
                    <p class="subteks">Takaran per 1 buah roti</p>
                    <table>
                        <tr><th>Bahan</th><th>Berat</th></tr>
                        <?php foreach ($takaran as $namaBahan => $gram):  ?>
                            <tr><td><?= teks($namaBahan) ?></td><td><?= teks($gram) ?> g</td></tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php endforeach; ?>
        </section>

    <?php endif; ?>
</main>

<footer class="wadah baris">
    <strong>Baketory</strong>
    <span>Tugas Akhir Praktikum Pemrograman Dasar</span>
</footer>

</body>
</html>
