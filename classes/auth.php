<?php
class Auth{
  public function __construct(private PDO $db){}
  private function run($sql,$p){$s=$this->db->prepare($sql);$s->execute($p);return $s;}
  public function register($name,$email,$phone,$pass){
    if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<8) return 'Isi nama, email valid, dan password minimal 8 karakter.';
    if($this->run('SELECT id FROM users WHERE email=?',[$email])->fetch()) return 'Email sudah terdaftar.';
    $this->run('INSERT INTO users(name,email,phone,password) VALUES(?,?,?,?)',[$name,$email,$phone,password_hash($pass,PASSWORD_DEFAULT)]);
    return null;
  }
  public function login($email,$pass){
    $u=$this->run('SELECT * FROM users WHERE email=?',[$email])->fetch();
    if(!$u||!password_verify($pass,$u['password'])) return false;
    session_regenerate_id(true);
    $_SESSION['user_id']=$u['id'];$_SESSION['role']=$u['role'];$_SESSION['name']=$u['name'];
    return true;
  }
  public function require(string $role){
    if(empty($_SESSION['user_id'])) go('login.php');
    if($_SESSION['role']!==$role){http_response_code(403);exit('Kamu tidak punya akses ke halaman ini.');}
  }
  public function user(){return $this->run('SELECT * FROM users WHERE id=?',[$_SESSION['user_id']])->fetch();}
  public function update($name,$phone,$old,$new){
    if($name==='') return 'Nama wajib diisi.';
    $u=$this->user();$hash=$u['password'];
    if($new!==''){
      if(!password_verify($old,$hash)) return 'Password lama salah.';
      if(strlen($new)<8) return 'Password baru minimal 8 karakter.';
      $hash=password_hash($new,PASSWORD_DEFAULT);
    }
    $this->run('UPDATE users SET name=?,phone=?,password=? WHERE id=?',[$name,$phone,$hash,$u['id']]);
    $_SESSION['name']=$name;return null;
  }
}