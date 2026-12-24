<?php require 'config/init.php';
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=trim($_POST['email']);
  if($auth->login($email,$_POST['password'])){
    setcookie('email',isset($_POST['remember'])?$email:'',time()+(isset($_POST['remember'])?2592000:-3600),BASE);
    go($_SESSION['role']==='admin'?'admin/dashboard.php':'index.php');
  }
  $msg='Email atau password salah.';
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Masuk - Sistem Booking Photobooth</title>
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}
body{margin:0;font-family:Quicksand,sans-serif;font-weight:500;color:#4a2c24;background:#fff7f1;display:grid;grid-template-columns:55% 45%;min-height:100vh}
.left{background:#fce9ed;display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;padding:32px}
.logo{width:86px;height:86px;border-radius:50%;border:1px dashed #d8929f;background:#f9d5dc;display:grid;place-items:center;font-size:13px;font-weight:700}
.left h1{font-size:34px;margin:28px 0 8px}
.left p{color:#7a4a3c;line-height:1.5;max-width:400px}
.illu{width:100%;max-width:400px;height:270px;margin-top:12px;border:2px dashed #d8929f;border-radius:16px;background:#fae0e5;display:grid;place-items:center;color:#8a4a55;font-size:14px}
.right{display:grid;place-items:center;padding:24px}
.card{width:100%;max-width:400px;background:#fff;border:2px solid #d9bcae;border-radius:16px;padding:36px}
.card h2{font-size:28px;margin:0}
label.field{display:block;font-size:13px;font-weight:700;margin-bottom:18px}
.input{display:flex;align-items:center;margin-top:6px;border:2px solid #d9bcae;border-radius:10px;background:#fff7f1}
.input input{flex:1;min-width:0;border:0;background:none;padding:12px 15px;font:inherit;font-size:14px;color:inherit}
.input button{border:0;background:none;padding:0 14px;font:inherit;font-size:12px;font-weight:700;color:#7a4a3c;cursor:pointer}
.row{display:flex;justify-content:space-between;font-size:13px;margin-bottom:18px}
a{color:#7a4a3c}
.submit{width:100%;border:0;border-radius:12px;background:#f4b6c5;color:#4a2c24;padding:14px;font:inherit;font-weight:700;font-size:16px;cursor:pointer}
.submit:hover{background:#eea2b5}
.center{text-align:center;font-size:14px;margin-bottom:0}
.alert{background:#f9d5dc;border-radius:8px;padding:10px;font-size:13px}
@media(max-width:800px){body{grid-template-columns:1fr}.illu{display:none}}
</style>
</head>
<body>
<section class="left">
  <div class="logo">LOGO</div>
  <h1>Sistem Booking Photobooth</h1>
  <p>Pesan photobooth untuk acaramu dengan mudah, pilih paket, jadwal, dan bayar dalam satu tempat.</p>
  <div class="illu">Ilustrasi / foto photobooth</div>
</section>
<main class="right">
  <div class="card">
    <h2>Masuk</h2>
    <p>Masuk untuk mulai booking photobooth.</p>
    <?php if($msg): ?><div class="alert"><?=e($msg)?></div><br><?php endif; ?>
    <form method="post">
      <?=csrf()?>
      <label class="field">Email
        <span class="input"><input type="email" name="email" placeholder="nama@email.com" value="<?=e($_POST['email']??$_COOKIE['email']??'')?>" required></span>
      </label>
      <label class="field">Password
        <span class="input"><input type="password" name="password" id="pw" placeholder="Minimal 8 karakter" minlength="8" required><button type="button" id="toggle">Tampilkan</button></span>
      </label>
      <div class="row">
        <label><input type="checkbox" name="remember" <?=isset($_COOKIE['email'])?'checked':''?>> Ingat saya</label>
        <a href="#" onclick="alert('Silakan hubungi admin untuk reset password.');return false">Lupa password?</a>
      </div>
      <button class="submit">Masuk</button>
    </form>
    <p class="center">Belum punya akun? <a href="register.php"><b>Daftar sekarang</b></a></p>
  </div>
</main>
<script>
const pw=document.getElementById('pw'),btn=document.getElementById('toggle');
btn.onclick=()=>{
  const show=pw.type==='password';
  pw.type=show?'text':'password';
  btn.textContent=show?'Sembunyikan':'Tampilkan';
};
</script>
</body>
</html>