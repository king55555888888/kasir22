<?php 
include 'koneksi.php';
include 'header_template.php'; 

// --- LOGIKA RESET DATA (HATI-HATI) ---
if(isset($_POST['reset_data'])){
    $reset1 = mysqli_query($conn, "TRUNCATE TABLE transaksi");
    $reset2 = mysqli_query($conn, "TRUNCATE TABLE transaksi_detail");

    if($reset1 && $reset2){
        echo "<script>
            Swal.fire('Berhasil', 'Semua data pendapatan & transaksi telah di-reset menjadi 0.', 'success')
            .then(() => window.location='dashboard.php');
        </script>";
    } else {
        echo "<script>Swal.fire('Gagal', 'Terjadi kesalahan database.', 'error');</script>";
    }
}

// --- LOGIKA FILTER TANGGAL ---
// Cek apakah ada request filter dari URL
$periode_pilih = isset($_GET['periode']) ? $_GET['periode'] : ''; // Format: YYYY-MM

if(!empty($periode_pilih)){
    // JIKA ADA FILTER (Query pakai WHERE)
    $q_pendapatan = "SELECT SUM(total_bayar) as total FROM transaksi WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$periode_pilih'";
    $q_transaksi  = "SELECT * FROM transaksi WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$periode_pilih'";
    
    // Ubah format tanggal jadi teks enak dibaca (Contoh: December 2025)
    $label_periode = date('F Y', strtotime($periode_pilih));
} else {
    // JIKA TIDAK ADA FILTER (Semua Waktu)
    $q_pendapatan = "SELECT SUM(total_bayar) as total FROM transaksi";
    $q_transaksi  = "SELECT * FROM transaksi";
    $label_periode = "Semua Waktu";
}

// --- EKSEKUSI QUERY STATISTIK ---
$pendapatan_query = mysqli_query($conn, $q_pendapatan);
$pendapatan = mysqli_fetch_assoc($pendapatan_query)['total'] ?? 0;

$total_transaksi = mysqli_num_rows(mysqli_query($conn, $q_transaksi));

// Data Master (Pelanggan & Produk) biasanya dihitung total keseluruhan, bukan per bulan
$pelanggan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pelanggan"));
?>

<div class="alert text-white shadow-sm mb-4 border-0" style="background: linear-gradient(to right, #4e54c8, #8f94fb);">
    <div class="row align-items-center">
        <div class="col-md-6 mb-3 mb-md-0">
            <div class="d-flex align-items-center">
                <div class="fs-1 me-3"><i class="bi bi-emoji-smile-fill"></i></div>
                <div>
                    <h4 class="alert-heading fw-bold mb-0">Halo, Kasir Kalcer</h4>
                    <p class="mb-0 opacity-75">Laporan Keuangan: <b><?= $label_periode ?></b></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <form method="GET" class="d-flex gap-2 justify-content-md-end">
                <div class="input-group" style="max-width: 300px;">
                    <span class="input-group-text bg-white border-0 fw-bold text-primary">Periode</span>
                    <input type="month" name="periode" class="form-control border-0" value="<?= $periode_pilih ?>" onchange="this.form.submit()">
                </div>
                <?php if(!empty($periode_pilih)): ?>
                    <a href="dashboard.php" class="btn btn-light text-primary fw-bold" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 overflow-hidden">
            <div class="card-body p-4 position-relative">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-2">
                        <i class="bi bi-cash-coin fs-4"></i>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill"><?= $label_periode ?></span>
                </div>
                <h6 class="text-muted text-uppercase fw-bold small">Pendapatan</h6>
                <h2 class="fw-bold mb-0 text-dark"><?= formatRp($pendapatan) ?></h2>
                <i class="bi bi-wallet2 position-absolute text-muted opacity-10" style="font-size: 7rem; right: -35px; bottom: -30px;"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 overflow-hidden">
            <div class="card-body p-4 position-relative">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-2">
                        <i class="bi bi-bag-check-fill fs-4"></i>
                    </div>
                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill"><?= $label_periode ?></span>
                </div>
                <h6 class="text-muted text-uppercase fw-bold small">Jumlah Transaksi</h6>
                <h2 class="fw-bold mb-0 text-dark"><?= $total_transaksi ?> <span class="fs-6 text-muted fw-normal">Nota</span></h2>
                <i class="bi bi-receipt position-absolute text-muted opacity-10" style="font-size: 7rem; right: -20px; bottom: -30px;"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 overflow-hidden">
            <div class="card-body p-4 position-relative">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill">Total Database</span>
                </div>
                <h6 class="text-muted text-uppercase fw-bold small">Total Pelanggan</h6>
                <h2 class="fw-bold mb-0 text-dark"><?= $pelanggan ?> <span class="fs-6 text-muted fw-normal">Orang</span></h2>
                <i class="bi bi-person-heart position-absolute text-muted opacity-10" style="font-size: 8rem; right: -20px; bottom: -30px;"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i>Riwayat <?= $label_periode ?></h6>
                <a href="riwayat.php" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>No TRX</th><th>Tanggal</th><th>Total</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            // Query Tabel Bawah juga ikut Filter Tanggal
                            if(!empty($periode_pilih)){
                                $q_tabel = "SELECT * FROM transaksi WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$periode_pilih' ORDER BY id DESC LIMIT 5";
                            } else {
                                $q_tabel = "SELECT * FROM transaksi ORDER BY id DESC LIMIT 5";
                            }
                            
                            $trx = mysqli_query($conn, $q_tabel);
                            
                            if(mysqli_num_rows($trx) == 0){
                                echo "<tr><td colspan='4' class='text-center py-4 text-muted'>Tidak ada transaksi pada periode ini</td></tr>";
                            }
                            while($t = mysqli_fetch_assoc($trx)){ ?>
                            <tr>
                                <td class="fw-bold text-primary">#<?= $t['no_transaksi'] ?></td>
                                <td class="small"><?= date('d M Y, H:i', strtotime($t['tanggal'])) ?></td>
                                <td class="fw-bold"><?= formatRp($t['total_bayar']) ?></td>
                                <td><span class="badge bg-success rounded-pill px-3">Sukses</span></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-danger text-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Zona Reset</h6>
            </div>
            <div class="card-body text-center">
                <div class="py-4">
                    <i class="bi bi-trash3 text-danger" style="font-size: 3rem;"></i>
                    <h5 class="mt-3 fw-bold">Reset Data Kasir?</h5>
                    <p class="text-muted small">
                        Tindakan ini akan menghapus <b>SEMUA</b> riwayat pendapatan dan transaksi menjadi 0. Data Produk & Pelanggan <b>TIDAK</b> akan terhapus.
                    </p>
                    <button class="btn btn-danger w-100 fw-bold rounded-pill py-2" data-bs-toggle="modal" data-bs-target="#modalReset">
                        RESET SEKARANG
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalReset" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fw-bold">KONFIRMASI PENGHAPUSAN</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body text-center p-4">
                    <div class="mb-3">⚠️</div>
                    <p class="mb-0 fw-bold">Apakah Anda yakin ingin mereset semua data transaksi?</p>
                    <p class="text-muted small">Data yang dihapus tidak dapat dikembalikan lagi!</p>
                </div>
                <div class="modal-footer justify-content-center bg-light">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="reset_data" class="btn btn-danger px-4 fw-bold">YA, HAPUS SEMUA</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</div></div></div></body></html>