<?php
include 'config/init.php';
include 'classes/auth.php';

if(isset($_POST['submit'])){
    $user = new Auth($conn);
    if($user->cekPassword(trim($_POST['email']), $_POST['password'])){
        header("Location: ".($_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'index.php'));
        exit;
    }
    $msg = "Email atau password salah";
}

$authPage = true;
include 'includes/header.php';
?>
<div class="box auth">
    <h1 class="h3">Masuk</h1>
    <?php if(isset($msg)){ ?><p class="text-danger"><?= $msg ?></p><?php } ?>
    <form method="POST" action="login.php">
        <label class="d-block mb-2">Email<input type="email" name="email" class="form-control" required></label>
        <label for="pw">Password</label>
        <div class="input-group mb-3">
            <input type="password" name="password" id="pw" class="form-control" required>
            <button type="button" class="btn btn-outline-secondary toggle">Tampilkan</button>
        </div>
        <button type="submit" name="submit" class="btn btn-pink w-100">Masuk</button>
    </form>
    <p class="mt-3">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
</div>
<?php include 'includes/footer.php'; ?>