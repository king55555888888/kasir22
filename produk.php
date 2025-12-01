<?php 
include 'koneksi.php';
include 'header_template.php';

// --- LOGIKA TAMBAH PRODUK ---
if(isset($_POST['simpan'])){
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    $simpan = mysqli_query($conn, "INSERT INTO produk (nama_produk, harga, stok) 
                                   VALUES ('$nama','$harga','$stok')");

    if($simpan){
        echo "<script>alert('Berhasil Menambah Produk!'); window.location='produk.php';</script>";
    } else {
        echo "<script>alert('Gagal: ".mysqli_error($conn)."');</script>";
    }
}

// --- LOGIKA HAPUS PRODUK ---
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM produk WHERE id='$id'");
    echo "<script>window.location='produk.php';</script>";
}

// --- LOGIKA AMBIL DATA UNTUK EDIT ---
$editData = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $editData = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'"));
}

// --- LOGIKA UPDATE PRODUK ---
if(isset($_POST['update'])){
    $id    = $_POST['id'];
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    $update = mysqli_query($conn, "UPDATE produk SET
                nama_produk='$nama',
                harga='$harga',
                stok='$stok'
              WHERE id='$id'");

    if($update){
        echo "<script>alert('Produk berhasil diperbarui!'); window.location='produk.php';</script>";
    } else {
        echo "<script>alert('Gagal update: ".mysqli_error($conn)."');</script>";
    }
}
?>

<div class="card shadow border-0">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Daftar Produk</h5>
        <button class="btn btn-light text-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambah">
            + Tambah Produk
        </button>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th width="130px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $data = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
                while($d = mysqli_fetch_assoc($data)){
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $d['nama_produk'] ?></td>
                    <td>Rp <?= number_format($d['harga']) ?></td>
                    <td><?= $d['stok'] ?></td>
                    <td>
                        <a href="produk.php?edit=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="produk.php?hapus=<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL TAMBAH PRODUK -->
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Produk Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Produk</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Harga (angka saja)</label>
                        <input type="number" name="harga" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Stok Awal</label>
                        <input type="number" name="stok" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>


<!-- MODAL EDIT PRODUK -->
<?php if($editData){ ?>
<div class="modal fade show" id="modalEdit" style="display:block; background:rgba(0,0,0,0.5);">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Edit Produk</h5>
                <a href="produk.php" class="btn-close"></a>
            </div>

            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $editData['id'] ?>">

                    <div class="mb-3">
                        <label>Nama Produk</label>
                        <input type="text" name="nama" class="form-control" value="<?= $editData['nama_produk'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Harga</label>
                        <input type="number" name="harga" class="form-control" value="<?= $editData['harga'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control" value="<?= $editData['stok'] ?>" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <a href="produk.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" name="update" class="btn btn-warning">Simpan Perubahan</button>
                </div>
            </form>

        </div>
    </div>
</div>
<?php } ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php if($editData){ ?>
<script>
    var myModal = new bootstrap.Modal(document.getElementById('modalEdit'));
    myModal.show();
</script>
<?php } ?>

</div></div></div></body></html>
