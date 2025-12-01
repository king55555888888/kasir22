<?php 
include 'koneksi.php'; 
// Proses Simpan Transaksi (PHP)
if(isset($_POST['proses_bayar'])){
    $pelanggan_id = $_POST['pelanggan_id'];
    $diskon       = $_POST['diskon']; // Tangkap nilai diskon
    $bayar        = $_POST['bayar'];
    $kembalian    = $_POST['kembalian'];
    $total_final  = $_POST['total_final']; // Ini adalah Total setelah diskon
    $cart_data    = json_decode($_POST['cart_data'], true);
    
    // Generate No Transaksi
    $no_trx = "TRX-" . date("YmdHis");
    $tanggal = date("Y-m-d H:i:s");

    // Insert Header Transaksi (Tambahkan kolom diskon)
    mysqli_query($conn, "INSERT INTO transaksi (no_transaksi, tanggal, total_bayar, diskon, jumlah_uang, kembalian, id_pelanggan) 
                        VALUES ('$no_trx', '$tanggal', '$total_final', '$diskon', '$bayar', '$kembalian', '$pelanggan_id')");
    
    // Insert Detail & Kurangi Stok
    foreach($cart_data as $item){
        $id_produk = $item['id'];
        $qty = $item['qty'];
        $subtotal = $item['price'] * $qty;
        
        mysqli_query($conn, "INSERT INTO transaksi_detail (no_transaksi, id_produk, qty, subtotal) 
                            VALUES ('$no_trx', '$id_produk', '$qty', '$subtotal')");
        mysqli_query($conn, "UPDATE produk SET stok = stok - $qty WHERE id='$id_produk'");
    }
    
    // Redirect ke struk
    echo "<script>window.location='struk.php?no=$no_trx';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kasir Kalcer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .product-card { cursor: pointer; transition: 0.2s; border: 1px solid #eee; }
        .product-card:hover { border-color: #4e54c8; background: #f8f9fa; transform: scale(1.02); }
        .scroll-area { height: 60vh; overflow-y: auto; } /* Sedikit dikurangi biar footer muat */
        .bg-gradient-primary { background: linear-gradient(to right, #4e54c8, #8f94fb); }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-3">
    <div class="container-fluid px-4">
        <span class="navbar-brand fw-bold">🛒 SELLING EAT AND COFFE</span>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">Kembali ke Admin</a>
    </div>
</nav>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <input type="text" id="searchProduct" class="form-control" placeholder="🔍 Cari nama produk...">
                </div>
                <div class="card-body bg-light scroll-area">
                    <div class="row g-3" id="product-list">
                        <?php 
                        $prod = mysqli_query($conn, "SELECT * FROM produk WHERE stok > 0");
                        while($p = mysqli_fetch_assoc($prod)){
                        ?>
                        <div class="col-md-4 col-lg-3 product-item" data-name="<?= strtolower($p['nama_produk']) ?>">
                            <div class="card product-card h-100 text-center p-3" 
                                 onclick="addToCart(<?= $p['id'] ?>, '<?= $p['nama_produk'] ?>', <?= $p['harga'] ?>)">
                                <div class="fw-bold mb-1"><?= $p['nama_produk'] ?></div>
                                <div class="text-primary fw-bold"><?= formatRp($p['harga']) ?></div>
                                <div class="text-muted small mt-2">Stok: <?= $p['stok'] ?></div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100">
                <div class="card-header bg-white fw-bold">
                    Pilih Pelanggan
                    <select id="pelanggan" class="form-select mt-2">
                        <option value="1">Pelanggan Umum</option>
                        <?php 
                        $plg = mysqli_query($conn, "SELECT * FROM pelanggan");
                        while($c = mysqli_fetch_assoc($plg)){
                            echo "<option value='$c[id]'>$c[nama_pelanggan]</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="card-body scroll-area border-bottom" id="cart-container">
                    <div class="text-center text-muted mt-5 py-5">
                        <i>Keranjang Kosong</i>
                    </div>
                </div>
                
                <div class="card-footer bg-white p-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Subtotal:</span>
                        <span class="fw-bold" id="subtotal-text">Rp 0</span>
                    </div>
                    
                    <div class="input-group mb-2">
                        <span class="input-group-text bg-warning text-white fw-bold">Diskon (Rp)</span>
                        <input type="number" id="input-diskon" class="form-control" placeholder="0" value="0">
                    </div>

                    <div class="d-flex justify-content-between mb-2 fs-5 border-top pt-2">
                        <span>Total Akhir:</span>
                        <span class="fw-bold text-primary" id="total-text">Rp 0</span>
                    </div>
                    
                    <div class="mb-2">
                        <label>Bayar Tunai (Rp)</label>
                        <input type="number" id="input-bayar" class="form-control" placeholder="0">
                    </div>
                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>Kembalian:</span>
                        <span id="kembalian-text">Rp 0</span>
                    </div>

                    <form method="POST" id="form-checkout">
                        <input type="hidden" name="cart_data" id="cart_data_input">
                        <input type="hidden" name="total_final" id="total_final_input">
                        <input type="hidden" name="diskon" id="diskon_input"> <input type="hidden" name="bayar" id="bayar_input">
                        <input type="hidden" name="kembalian" id="kembalian_input">
                        <input type="hidden" name="pelanggan_id" id="pelanggan_input">
                        <button type="button" onclick="prosesBayar()" class="btn btn-success w-100 py-2 fw-bold">BAYAR & CETAK</button>
                        <button type="submit" name="proses_bayar" id="btn-submit-real" style="display:none;"></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let cart = [];

    function addToCart(id, name, price) {
        let existing = cart.find(item => item.id === id);
        if (existing) {
            existing.qty++;
        } else {
            cart.push({ id, name, price, qty: 1 });
        }
        renderCart();
    }

    function renderCart() {
        let container = document.getElementById('cart-container');
        let subtotal = 0;
        
        if (cart.length === 0) {
            container.innerHTML = '<div class="text-center text-muted mt-5 py-5"><i>Keranjang Kosong</i></div>';
            document.getElementById('subtotal-text').innerText = 'Rp 0';
            document.getElementById('subtotal-text').setAttribute('data-val', 0);
            hitungKembalian(); // Update hitungan
            return;
        }

        let html = '<ul class="list-group list-group-flush">';
        cart.forEach((item, index) => {
            let itemTotal = item.price * item.qty;
            subtotal += itemTotal;
            html += `
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-bold">${item.name}</div>
                    <small>${item.qty} x ${item.price.toLocaleString('id-ID')}</small>
                </div>
                <div class="text-end">
                    <div class="fw-bold">Rp ${itemTotal.toLocaleString('id-ID')}</div>
                    <button class="btn btn-sm btn-outline-danger py-0 px-2" onclick="removeItem(${index})">-</button>
                </div>
            </li>`;
        });
        html += '</ul>';
        container.innerHTML = html;
        
        // Update Subtotal
        document.getElementById('subtotal-text').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
        document.getElementById('subtotal-text').setAttribute('data-val', subtotal);
        
        // Panggil fungsi hitung ulang (karena subtotal berubah)
        hitungKembalian(); 
    }

    function removeItem(index) {
        cart.splice(index, 1);
        renderCart();
    }

    // Event Listener untuk update hitungan saat ngetik bayar atau diskon
    document.getElementById('input-bayar').addEventListener('input', hitungKembalian);
    document.getElementById('input-diskon').addEventListener('input', hitungKembalian);

    function hitungKembalian() {
        // Ambil nilai Subtotal
        let subtotal = parseInt(document.getElementById('subtotal-text').getAttribute('data-val')) || 0;
        
        // Ambil nilai Diskon
        let diskon = parseInt(document.getElementById('input-diskon').value) || 0;
        
        // Pastikan diskon tidak lebih besar dari subtotal
        if(diskon > subtotal) {
            diskon = subtotal;
            // Opsional: document.getElementById('input-diskon').value = subtotal; 
        }

        // Hitung Total Akhir (Subtotal - Diskon)
        let totalAkhir = subtotal - diskon;

        // Ambil uang Pembayaran
        let bayar = parseInt(document.getElementById('input-bayar').value) || 0;
        
        // Hitung Kembalian
        let kembalian = bayar - totalAkhir;

        // Update Tampilan HTML
        document.getElementById('total-text').innerText = 'Rp ' + totalAkhir.toLocaleString('id-ID');
        let textKembalian = kembalian >= 0 ? 'Rp ' + kembalian.toLocaleString('id-ID') : '-';
        document.getElementById('kembalian-text').innerText = textKembalian;
        
        // Simpan ke Input Hidden untuk dikirim ke PHP
        document.getElementById('total_final_input').value = totalAkhir;
        document.getElementById('diskon_input').value = diskon;
        document.getElementById('bayar_input').value = bayar;
        document.getElementById('kembalian_input').value = kembalian;
    }

    function prosesBayar() {
        let totalAkhir = parseInt(document.getElementById('total_final_input').value) || 0;
        let bayar = parseInt(document.getElementById('input-bayar').value) || 0;

        if (cart.length === 0) {
            alert("Keranjang masih kosong!");
            return;
        }
        if (bayar < totalAkhir) {
            alert("Uang pembayaran kurang!");
            return;
        }

        // Siapkan data JSON dan ID Pelanggan
        document.getElementById('cart_data_input').value = JSON.stringify(cart);
        document.getElementById('pelanggan_input').value = document.getElementById('pelanggan').value;
        
        // Submit Form
        document.getElementById('btn-submit-real').click();
    }

    // Fitur Search
    document.getElementById('searchProduct').addEventListener('keyup', function() {
        let val = this.value.toLowerCase();
        let items = document.querySelectorAll('.product-item');
        items.forEach(item => {
            if(item.getAttribute('data-name').includes(val)) item.style.display = 'block';
            else item.style.display = 'none';
        });
    });
</script>
</body>
</html>