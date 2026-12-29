<?php
include 'config/init.php';
include 'classes/auth.php';

if (isset($_POST['submit'])){
    $user = new auth($conn);
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    if($nama == '' || !filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = 'Nama dan email harus diisi dengan benar.';
    } else {
        $phone = trim($_POST['phone']);
        $password = trim($_POST['password']);
        if($nama == '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($_POST['password']) < 8){
            $msg = "Isi nama, email yang valid, dan password minimal 8 karakter";
        } elseif($_POST['password'] !== $_POST['confirm']){
            $msg = "Konfirmasi password tidak sama";
        } elseif($user->getByEmail($email)){
            $msg = "Email sudah terdaftar";
        } else {
            $user->save($nama, $email, trim($_POST['phone']), $_POST['password']);
            header("Location: login.php");
            exit;
        }
    }
}

$authPage = true;
include 'includes/header.php';
?>
<div class = "box auth">
    <h1 class="h3">Daftar akun</h1>
    <?php if(isset($msg)){
        ?>
    <p class="text-danger><?= $msg ?></p>
    <?php } ?>
    <form method="POST" id = "regForm">
        <form method="POST" id="regForm">
        <label class="d-block mb-2">Nama<input type="text" name="nama" class="form-control" required></label>
        <label class="d-block mb-2">Email<input type="email" name="email" class="form-control" required></label>
        <label class="d-block mb-2">No. HP<input type="text" name="phone" class="form-control"></label>
        <label class="d-block mb-2">Password<input type="password" name="password" class="form-control" required></label>
        <label class="d-block mb-3">Ulangi password<input type="password" name="confirm" class="form-control" required></label>
        <button type="submit" name="submit" class="btn btn-pink w-100">Daftar</button>
    </form>
    
</div>
<?php include 'includes/footer.php'; ?>