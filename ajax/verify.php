<?php
$role = 'admin'l
include '../config/init.php';
if(isset($_POST['id'])){
    $stmt = $conn -> prepare("UPDATE patments p join bookings b on b.id=p.booking_id
    set p.status='verified', b.status='confirmed' where p.id =: id and p.status = 'pending'");
    $stmt -> execute([':id' => $_POST['id']]);
}