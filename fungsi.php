<?php

function teks($nilai)                                         
{
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

function hitungTotal($daftar, $kolom = null)                  
{
    $total = 0;                                   
    foreach ($daftar as $item) {                              
        $total += ($kolom === null) ? $item : $item[$kolom];  
    }
    return $total;                                
}


function statusBahan($gram)                                 
{
    if ($gram < 500) {                                       
        return ['teks' => 'Menipis', 'kelas' => 'badge-merah'];  
    } elseif ($gram < 1000) {                                
        return ['teks' => 'Cukup',   'kelas' => 'badge-kuning'];
    } else {                                               
        return ['teks' => 'Aman',    'kelas' => 'badge-hijau'];
    }
}

function tampilForm($judul, $keterangan, $aksi, $labelItem, $pilihan, $satuan, $teksTombol, $halamanAktif = 'dasbor')
{
    ?>
    <form method="post" class="kartu">
        <h3><?= teks($judul) ?></h3>                       
        <p class="subteks"><?= teks($keterangan) ?></p>
        <input type="hidden" name="aksi" value="<?= teks($aksi) ?>">
        <input type="hidden" name="hal" value="<?= teks($halamanAktif) ?>">

        <label>
            Tanggal
            <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>
        </label>

        <label>
            <?= teks($labelItem) ?>
            <select name="nama">
                <?php foreach (array_keys($pilihan) as $nama): ?>  
                    <option value="<?= teks($nama) ?>"><?= teks($nama) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            Jumlah (<?= teks($satuan) ?>)
            <input type="number" name="jumlah" min="1" max="100000" value="1" required>
        </label>

        <button type="submit"><?= teks($teksTombol) ?></button>
    </form>
    <?php
}

function tampilPanelStokBahan($stokBahan, $bahanMax)
{
    ?>
    <div class="kartu">
        <h2>Stok Bahan Baku</h2>
        <?php foreach ($stokBahan as $nama => $gram): ?>
            <?php $status = statusBahan($gram); ?>
            <div class="bahan">
                <div class="baris">
                    <strong><?= teks($nama) ?></strong>
                    <span>
                        <small class="badge <?= teks($status['kelas']) ?>"><?= teks($status['teks']) ?></small>
                        <?= number_format($gram, 0, ',', '.') ?> g
                    </span>
                </div>
                <div class="bar"><div style="width: <?= round($gram / $bahanMax * 100) ?>%"></div></div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php
}

function tampilPanelProduk($stokProduk)
{
    ?>
    <div class="kartu">
        <h2>Produk Siap Jual</h2>
        <table>
            <tr><th>Nama Roti</th><th>Stok</th></tr>
            <?php foreach ($stokProduk as $nama => $jumlah): ?>
                <tr>
                    <td><?= teks($nama) ?></td>
                    <td><strong><?= teks($jumlah) ?></strong> buah</td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?php
}

function tampilPanelAntrean($antrean, $halamanAktif = 'dasbor', $bisaAksi = true)
{
    $tagPembuka = $bisaAksi ? '<form method="post" class="kartu queue">' : '<div class="kartu queue">';
    $tagPenutup = $bisaAksi ? '</form>' : '</div>';
    echo $tagPembuka;
    ?>
        <h2>Antrean Produksi</h2>
        <p class="subteks">Pesanan pertama masuk diproses lebih dulu.</p>

        <?php if (!$antrean->kosong()): ?>
            <ol>
                <?php foreach ($antrean->isi as $i => $item): ?>
                    <li>
                        <?= teks($item['nama']) ?> · <strong><?= teks($item['jumlah']) ?> buah</strong>
                        <small class="tgl-item"><?= teks($item['tanggal'] ?? '-') ?></small>
                        <?= $i === 0 ? '<small class="badge badge-hijau">Depan</small>' : '' ?>
                    </li>
                <?php endforeach; ?>
            </ol>
            <?php if ($bisaAksi): ?>
                <input type="hidden" name="aksi" value="proses">
                <input type="hidden" name="hal" value="<?= teks($halamanAktif) ?>">
                <label>
                    Tanggal Proses
                    <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>
                </label>
                <button type="submit">Proses Antrean Pertama</button>
            <?php endif; ?>
        <?php else: ?>
            <p class="subteks">Belum ada pesanan di antrean.</p>
        <?php endif; ?>
    <?= $tagPenutup ?>
    <?php
}

function tampilPanelPenjualan($penjualan, $halamanAktif = 'dasbor', $bisaAksi = true)
{
    $tagPembuka = $bisaAksi ? '<form method="post" class="kartu stack">' : '<div class="kartu stack">';
    $tagPenutup = $bisaAksi ? '</form>' : '</div>';
    echo $tagPembuka;
    ?>
        <h2>Riwayat Penjualan</h2>
        <p class="subteks">Penjualan terakhir berada di paling atas.</p>

        <?php if (!$penjualan->kosong()): ?>
            <ol>
                <?php foreach (array_reverse($penjualan->isi) as $i => $item): ?>
                    <li>
                        <?= teks($item['nama']) ?> · <strong><?= teks($item['jumlah']) ?> buah</strong>
                        <small class="tgl-item"><?= teks($item['tanggal'] ?? '-') ?></small>
                        <?= $i === 0 ? '<small class="badge badge-kuning">Terbaru</small>' : '' ?>
                    </li>
                <?php endforeach; ?>
            </ol>
            <?php if ($bisaAksi): ?>
                <input type="hidden" name="aksi" value="batal">
                <input type="hidden" name="hal" value="<?= teks($halamanAktif) ?>">
                <button type="submit">Batalkan Penjualan Terakhir</button>
            <?php endif; ?>
        <?php else: ?>
            <p class="subteks">Belum ada penjualan tercatat.</p>
        <?php endif; ?>
    <?= $tagPenutup ?>
    <?php
}

function tampilTabelRiwayat($judul, $subteks, $daftar, $labelItem, $satuan, $pesanKosong)
{
    ?>
    <div class="kartu">
        <h2><?= teks($judul) ?></h2>
        <p class="subteks"><?= teks($subteks) ?></p>
        <?php if (!empty($daftar)): ?>
            <table>
                <tr><th>Tanggal</th><th><?= teks($labelItem) ?></th><th>Jumlah</th></tr>
                <?php foreach (array_reverse($daftar) as $item): ?>
                    <tr>
                        <td><?= teks($item['tanggal'] ?? '-') ?></td>
                        <td><?= teks($item['nama']) ?></td>
                        <td><strong><?= number_format((int)$item['jumlah'], 0, ',', '.') ?></strong> <?= teks($satuan) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p class="subteks"><?= teks($pesanKosong) ?></p>
        <?php endif; ?>
    </div>
    <?php
}