<?php
// app/core/Controller.php

class Controller {
    // ฟังก์ชันสำหรับเรียกใช้ Model
    public function model($model) {
        // ตรวจสอบไฟล์และ require
        require_once '../app/models/' . $model . '.php';
        // ส่งคืน Object ของ Model นั้น
        return new $model();
    }

    // ฟังก์ชันสำหรับเรียกใช้ View (หน้าจอ)
    public function view($view, $data = []) {
        // ตรวจสอบว่ามีไฟล์ View อยู่จริงไหม
        if (file_exists('../app/views/' . $view . '.php')) {
            // แตก array $data ให้เป็นตัวแปร (เช่น ['name'=>'John'] กลายเป็น $name = 'John')
            extract($data);
            require_once '../app/views/' . $view . '.php';
        } else {
            die("View does not exist.");
        }
    }
}
?>