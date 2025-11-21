<?php
// app/models/User.php

class User {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // ฟังก์ชันหา User จาก Username
    public function findUserByUsername($username) {
        $conn = $this->db->connect();
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->bindValue(':username', $username);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // ถ้าเจอข้อมูลให้ return ข้อมูลกลับไป ถ้าไม่เจอ return false
        if ($stmt->rowCount() > 0) {
            return $row;
        } else {
            return false;
        }
    }
    
    // (อนาคตเราจะเพิ่มฟังก์ชัน getUserById ที่นี่)
}
?>