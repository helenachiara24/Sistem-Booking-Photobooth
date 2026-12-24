<?php
class Database{
  public PDO $pdo;
  public function __construct(){
    $this->pdo=new PDO('mysql:host=localhost;dbname=photobooth_db;charset=utf8mb4','root','',
      [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
  }
}