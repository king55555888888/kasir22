<?php 
include 'koneksi.php';
include 'header_template.php';
?>

<div class="card shadow border-0">
    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i>Riwayat Transaksi</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>No. Transaksi</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total Belanja</th>
                        <th>Bayar</th>
                        <th>Kembalian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    // Query Join untuk mengambil nama pelanggan juga
                    $query = "SELECT transaksi.*, pelanggan.nama_pelanggan 
                              FROM transaksi 
                              LEFT JOIN pelanggan ON transaksi.id_pelanggan = pelanggan.id 
                              ORDER BY transaksi.id DESC";
                    
                    $data = mysqli_query($conn, $query);

                    while($d = mysqli_fetch_assoc($data)){
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><span class="badge bg-info text-dark"><?= $d['no_transaksi'] ?></span></td>
                        <td><?= date('d/m/Y H:i', strtotime($d['tanggal'])) ?></td>
                        <td><?= $d['nama_pelanggan'] == null ? 'Umum' : $d['nama_pelanggan'] ?></td>
                        <td class="fw-bold text-primary">Rp <?= number_format($d['total_bayar']) ?></td>
                        <td>Rp <?= number_format($d['jumlah_uang']) ?></td>
                        <td>Rp <?= number_format($d['kembalian']) ?></td>
                        <td class="text-center">
                            <a href="struk.php?no=<?= $d['no_transaksi'] ?>" target="_blank" class="btn btn-primary btn-sm">
                                <i class="bi bi-printer-fill"></i> Cetak
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</div></div></div></body></html>