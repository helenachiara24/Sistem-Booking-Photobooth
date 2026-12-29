<?php
session_start();
include __DIR__.'/database.php';

if(isset($role)){
    if(!isset($_SESSION['user_id'])){
        header("Location: ".($base ?? '')."login.php");
        exit;
    }
    if($role !== 'semua' && $_SESSION['role'] !== $role){
        die("Kamu tidak punya akses ke halaman ini.");
    }
}
?>