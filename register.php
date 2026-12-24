<?php require 'config/init.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $msg=($_POST['password']!==$_POST['confirm'])?'Konfirmasi password tidak sama.':$auth->register(trim($_POST['name']),trim($_POST['email']),trim($_POST['phone']),$_POST['password']);
  if(!$msg) go('login.php?registered=1');
}
$authPage=true;include 'includes/header.php'; ?>
<form method="post" id="regForm"><h1 class="h3">Daftar akun</h1><?=csrf()?>
<?php foreach(['name'=>['Nama','text'],'email'=>['Email','email'],'phone'=>['No. HP','tel'],'password'=>['Password (min. 8)','password'],'confirm'=>['Ulangi password','password']] as $n=>[$l,$t]): ?>
<label class="d-block mb-2"><?=$l?><input class="form-control" type="<?=$t?>" name="<?=$n?>" required value="<?=$t!=='password'?e($_POST[$n]??''):''?>"></label>
<?php endforeach; ?><button class="btn btn-pink w-100">Daftar</button><p class="text-center mt-3">Sudah punya akun? <a href="login.php">Masuk</a></p></form>
<?php include 'includes/footer.php';