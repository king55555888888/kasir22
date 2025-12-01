<?php
include 'koneksi.php';
if(isset($_POST['login'])){
    $user = $_POST['user'];
    $pass = $_POST['pass'];
    // Login sederhana (password plain text untuk demo)
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$user' AND password='$pass'");
    if(mysqli_num_rows($cek) > 0){
        $_SESSION['login'] = true;
        header("Location: dashboard.php");
    } else {
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #4e54c8, #8f94fb); height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Poppins', sans-serif; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); overflow: hidden; }
        .btn-primary { background: #4e54c8; border: none; }
    </style>
</head>
<body>
    <div class="card p-5" style="width: 400px;">
        <h3 class="text-center fw-bold mb-4" style="color: #4e54c8;"> 😾KASIR Kalcer ID😾</h3>
        <?php if(isset($error)) echo "<div class='alert alert-danger'>Username/Password Salah</div>"; ?>
        <form method="POST">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="user" class="form-control" placeholder="admin" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="pass" class="form-control" placeholder="admin" required>
            </div>
            <button name="login" class="btn btn-primary w-100 py-2 rounded-pill">MASUK KE MENU KASIR KALCER</button>
        </form>
    </div>
</body>
</html>