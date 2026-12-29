<?php
include 'config/database.php';

$email = 'admin@gmail.com';
$password = '123456789';

$stmt = $conn->prepare("UPDATE users SET password=:password, role='admin' WHERE email=:email");
$stmt->execute([':password' => password_hash($password, PASSWORD_DEFAULT), ':email' => $email]);

$stmt = $conn->prepare("SELECT * FROM users WHERE email=:email");
$stmt->execute([':email' => $email]);
$user = $stmt->fetch();

if(!$user){
    echo "Email belum terdaftar";
} elseif(password_verify($password, $user['password'])){
    echo "Berhasil, password di database sudah cocok";
} else {
    echo "Masih tidak cocok, panjang hash: ".strlen($user['password']);
}