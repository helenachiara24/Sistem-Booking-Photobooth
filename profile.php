<?php
$role = 'customer';
include 'config/init.php';
include 'classes/auth.php';

$user = new Auth($conn);
$row = $user->getById($_SESSION['user_id']);

if(isset($_POST['submit'])){
    $nama = trim($_POST['nama']);
    $phone = trim($_POST['phone']);
    $lama = $_POST['lama'];
    $baru = $_POST['baru'];
    $hash = $row['password'];

    if($nama == ''){
        $msg = "Nama wajib diisi";
    } elseif($baru != '' && !password_verify($lama, $hash)){
        $msg = "Password lama salah";
    } elseif($baru != '' && strlen($baru) < 8){
        $msg = "Password baru minimal 8 karakter";
    } else {
        if($baru != ''){
            $hash = password_hash($baru, PASSWORD_DEFAULT);
        }
        $user->update($row['id'], $nama, $phone, $hash);
        $_SESSION['name'] = $nama;
        header("Location: profile.php");
        exit;
    }
}

include 'includes/header.php';
?>
<div class="box auth">
    <h1 class="h3">Profil</h1>
    <?php if(isset($msg)){ ?><p class="text-danger"><?= $msg ?></p><?php } ?>
    <form method="POST">
        <label class="d-block mb-2">Nama<input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['name']) ?>" required></label>
        <label class="d-block mb-2">Email<input type="email" class="form-control" value="<?= htmlspecialchars($row['email']) ?>" disabled></label>
        <label class="d-block mb-2">No. HP<input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($row['phone'] ?? '') ?>"></label>
        <label class="d-block mb-2">Password lama<input type="password" name="lama" class="form-control"></label>
        <label class="d-block mb-3">Password baru (kosongkan jika tidak diganti)<input type="password" name="baru" class="form-control"></label>
        <button type="submit" name="submit" class="btn btn-pink w-100">Simpan profil</button>
    </form>
</div>
<?php include 'includes/footer.php'; ?>