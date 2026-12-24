<?php
session_start();
define('BASE','/photobooth/');
require __DIR__.'/Database.php';
require __DIR__.'/../classes/Auth.php';
require __DIR__.'/../classes/Booking.php';
$db=(new Database())->pdo;
$auth=new Auth($db);
$booking=new Booking($db);
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES);}
function rupiah($n){return 'Rp '.number_format((int)$n,0,',','.');}
function go($p){header('Location: '.BASE.$p);exit;}
$_SESSION['csrf']??=bin2hex(random_bytes(16));
function csrf(){return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';}
if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'],$_POST['csrf']??''))exit('Sesi form tidak valid, muat ulang halaman.');