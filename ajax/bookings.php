<?php
$role = 'semua';
include '../config/init.php';
include '../classes/booking.php';

$booking = new booking($conn);
$userId = $_SESSION['role'] === 'admin' ? NULL : $_SESSION['user_id'];
$rows = $booking -> getBooking($userId, $_GET);
header('Content-type: application/json');
echo json_encode(['rows' => $rows, 'summary' => $booking -> getRingkasan($rows)]);