<?php
// app/controllers/DashboardController.php

class DashboardController extends Controller {
    
    public function __construct() {
        // ตรวจสอบว่า Login หรือยัง ถ้ายังให้กลับไปหน้า Login
        if (!isset($_SESSION['user_id'])) {
            header("Location: /");
            exit;
        }
    }

    public function index() {
        // เตรียมข้อมูล (ในอนาคตจะดึงจาก Model จริง)
        $data = [
            'total_inbound' => 120, // สมมติ: หนังสือเข้าทั้งหมด
            'total_outbound' => 45, // สมมติ: หนังสือออกทั้งหมด
            'pending' => 5,         // สมมติ: รอเกษียน
            'today_docs' => 3       // สมมติ: เข้าวันนี้
        ];

        // เรียกหน้า View
        $this->view('dashboard/index', $data);
    }
}
?>