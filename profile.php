<?php require 'config/init.php';$auth->require('customer');
if($_SERVER['REQUEST_METHOD']==='POST'){
  $msg=$auth->update(trim($_POST['name']),trim($_POST['phone']),$_POST['old'],$_POST['new']);
  if(!$msg){$msg='Profil disimpan.';$ok=true;}
}
$u=$auth->user();include 'includes/header.php'; ?>
<form method="post" class="box auth"><h1 class="h3">Profil</h1><?=csrf()?>
<label class="d-block mb-2">Nama<input class="form-control" name="name" required value="<?=e($u['name'])?>"></label>
<label class="d-block mb-2">Email<input class="form-control" value="<?=e($u['email'])?>" disabled></label>
<label class="d-block mb-2">No. HP<input class="form-control" name="phone" value="<?=e($u['phone'])?>"></label>
<label class="d-block mb-2">Password lama<input class="form-control" type="password" name="old"></label>
<label class="d-block mb-3">Password baru (kosongkan jika tidak diganti)<input class="form-control" type="password" name="new"></label>
<button class="btn btn-pink w-100">Simpan profil</button></form>
<?php include 'includes/footer.php';