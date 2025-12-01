<?php 
include 'koneksi.php';
include 'header_template.php';

// === LOGIKA TAMBAH ===
if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $hp   = $_POST['hp'];
    
    $simpan = mysqli_query($conn, "INSERT INTO pelanggan (nama_pelanggan, no_hp) 
                                   VALUES ('$nama','$hp')");
    
    if($simpan){
        echo "<script>alert('Berhasil Menambah Pelanggan!'); window.location='pelanggan.php';</script>";
    } else {
        echo "<script>alert('Gagal: ".mysqli_error($conn)."');</script>";
    }
}

// === LOGIKA HAPUS ===
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pelanggan WHERE id='$id'");
    echo "<script>window.location='pelanggan.php';</script>";
}

// === LOGIKA AMBIL DATA EDIT ===
$editData = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $editData = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pelanggan WHERE id='$id'"));
}

// === LOGIKA UPDATE ===
if(isset($_POST['update'])){
    $id   = $_POST['id'];
    $nama = $_POST['nama'];
    $hp   = $_POST['hp'];

    $update = mysqli_query($conn, "UPDATE pelanggan SET
                nama_pelanggan='$nama',
                no_hp='$hp'
              WHERE id='$id'");

    if($update){
        echo "<script>alert('Berhasil Update Pelanggan!'); window.location='pelanggan.php';</script>";
    } else {
        echo "<script>alert('Gagal Update: ".mysqli_error($conn)."');</script>";
    }
}
?>

<div class="card shadow border-0">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Daftar Pelanggan</h5>
        <button class="btn btn-light text-success fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambah">
            + Tambah Pelanggan
        </button>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr><th>No</th><th>Nama</th><th>No HP</th><th width="130px">Aksi</th></tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $data = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY id DESC");
                while($d = mysqli_fetch_assoc($data)){
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $d['nama_pelanggan'] ?></td>
                    <td><?= $d['no_hp'] ?></td>
                    <td>
                        <a href="pelanggan.php?edit=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="pelanggan.php?hapus=<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus pelanggan ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>


<!-- ================= MODAL TAMBAH ================= -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Tambah Pelanggan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Pelanggan</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>No HP</label>
                        <input type="text" name="hp" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>


<!-- ================= MODAL EDIT ================= -->
<?php if($editData){ ?>
<div class="modal fade show" id="modalEdit" style="display:block; background:rgba(0,0,0,0.5);">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-warning">
                <h5 class="modal-title">Edit Pelanggan</h5>
                <a href="pelanggan.php" class="btn-close"></a>
            </div>

            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $editData['id'] ?>">

                    <div class="mb-3">
                        <label>Nama Pelanggan</label>
                        <input type="text" name="nama" class="form-control" value="<?= $editData['nama_pelanggan'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>No HP</label>
                        <input type="text" name="hp" class="form-control" value="<?= $editData['no_hp'] ?>" required>
                    </div>

                </div>
                <div class="modal-footer">
                    <a href="pelanggan.php" class="btn btn-secondary">Batal</a>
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
