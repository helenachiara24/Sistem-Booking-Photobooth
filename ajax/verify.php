<?php
require '../config/init.php';
if(($_SESSION['role']??'')!=='admin'||$_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(403);exit;}
$id=(int)($_POST['id']??0);
$db->prepare("UPDATE payments p JOIN bookings b ON b.id=p.booking_id SET p.status='verified',b.status='confirmed' WHERE p.id=? AND p.status='pending'")->execute([$id]);