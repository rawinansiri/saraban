<?php
// app/config/Database.php

class Database {
    private $host = 'db'; // ชื่อ service ใน docker-compose
    private $db_name = 'db_edms';
    private $username = 'user';
    private $password = 'password';
    public $conn;

    public function connect() {
        $this->conn = null;

        try {
            // สร้างการเชื่อมต่อแบบ PDO (ปลอดภัยจาก SQL Injection)
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8";
            $this->conn = new PDO($dsn, $this->username, $this->password);
            
            // ตั้งค่าให้แจ้งเตือนเมื่อเกิด Error
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // ตั้งค่าการดึงข้อมูลเป็นแบบ Associative Array
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
        } catch(PDOException $e) {
            echo "Connection Error: " . $e->getMessage();
        }

        return $this->conn;
    }
}
?>