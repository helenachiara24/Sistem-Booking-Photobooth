<?php
class Auth{
    private $conn;
    public function __construct($conn){
        $this -> conn = $conn;
    }

    public function getByEmail($email){
        $stmt = $this -> conn -> prepare("SELECT * FROM users WHERE email=:email");
        $stmt -> execute ([':email' => $email]);
        return $stmt -> fetch();
    }

    public function getById($id){
        $stmt = $this -> conn -> prepare("SELECT * FROM users WHERE id =:id");
        $stmt -> execute([':id' => $id]);
        return $stmt -> fetch();
    }

    public function save($nama, $email, $phone, $password){
        $stmt = $this->conn->prepare("INSERT INTO users (name, email, phone, password) VALUES (:name, :email, :phone, :password)");
        return $stmt->execute([':name' => $nama, ':email' => $email, ':phone' => $phone, ':password' => password_hash($password, PASSWORD_DEFAULT)]);
    }

    public function cekPassword($email, $password){
        $user = $this -> getByEmail($email);
        if (!$user || !password_verify($password, $user['password'])){
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        return true;
    }

    public function update($id, $nama, $phone, $password){
    $stmt = $this->conn->prepare("UPDATE users SET name=:name, phone=:phone, password=:password WHERE id=:id");
    return $stmt->execute([':name' => $nama, ':phone' => $phone, ':password' => $password, ':id' => $id]);
    }
}