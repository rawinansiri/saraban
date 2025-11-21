<?php
// public/index.php

// เริ่มต้น Session
session_start();

// Auto-load ไฟล์ Class ต่างๆ ที่เราสร้าง (แบบ Manual ง่ายๆ ก่อน)
require_once '../app/config/Database.php';
require_once '../app/core/Telegram.php';
require_once '../app/core/Controller.php';

// ตรวจสอบ URL เพื่อหาว่าผู้ใช้ต้องการไปหน้าไหน (Basic Routing)
$url = isset($_GET['url']) ? $_GET['url'] : 'login';

// แยก URL เป็นส่วนๆ (เช่น dashboard/index)
$url = rtrim($url, '/');
$urlParts = explode('/', $url);

// กำหนด Controller เริ่มต้น
$controllerName = isset($urlParts[0]) ? ucfirst($urlParts[0]) . 'Controller' : 'AuthController';
$methodName = isset($urlParts[1]) ? $urlParts[1] : 'index';

// ตรวจสอบว่ามีไฟล์ Controller หรือไม่
if (file_exists('../app/controllers/' . $controllerName . '.php')) {
    require_once '../app/controllers/' . $controllerName . '.php';
    $controller = new $controllerName();
    
    // ตรวจสอบว่ามี Method ใน Controller หรือไม่
    if (method_exists($controller, $methodName)) {
        // เรียกใช้งาน Method พร้อมส่งพารามิเตอร์ส่วนที่เหลือ
        call_user_func_array([$controller, $methodName], array_slice($urlParts, 2));
    } else {
        echo "Method not found";
    }
} else {
    // ถ้าไม่เจอให้ไปหน้า Login (หรือหน้า 404)
    require_once '../app/controllers/AuthController.php';
    $auth = new AuthController();
    $auth->index();
}
?>