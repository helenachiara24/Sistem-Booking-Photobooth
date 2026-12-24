<?php
require '../config/init.php';
if(empty($_SESSION['user_id'])){http_response_code(401);exit;}
$rows=$booking->search($_SESSION['role']==='admin'?null:(int)$_SESSION['user_id'],array_filter($_GET,'is_string'));
header('Content-Type: application/json');
echo json_encode(['rows'=>$rows,'summary'=>$booking->summary($rows)]);