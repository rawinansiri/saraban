<?php
// app/controllers/AuthController.php

class AuthController extends Controller {
    private $userModel;
    private $telegram;

    public function __construct() {
        // เรียกใช้ User Model
        $this->userModel = $this->model('User');
        $this->telegram = new Telegram();
    }

    // แสดงหน้า Login
    public function index() {
        // ถ้า Login อยู่แล้ว ให้เด้งไปหน้า Dashboard (เราจะสร้าง Part หน้า)
        if (isset($_SESSION['user_id'])) {
            header("Location: /dashboard"); 
            exit;
        }
        
        // เรียก View: views/auth/login.php
        $this->view('auth/login');
    }

    // ประมวลผลการ Login
    public function login() {
        // ตรวจสอบว่าเป็น Method POST หรือไม่
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // รับค่าและกรองข้อมูลเบื้องต้น
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);

            // ค้นหา User ในฐานข้อมูล
            $loggedInUser = $this->userModel->findUserByUsername($username);

            if ($loggedInUser) {
                // ตรวจสอบรหัสผ่าน (Hash)
                // หมายเหตุ: รหัสผ่านใน Seed คือ 123456 ซึ่งถูก Hash ไว้แล้วใน DB
                if (password_verify($password, $loggedInUser['password'])) {
                    // สร้าง Session
                    $_SESSION['user_id'] = $loggedInUser['id'];
                    $_SESSION['username'] = $loggedInUser['username'];
                    $_SESSION['fullname'] = $loggedInUser['fullname'];
                    $_SESSION['role'] = $loggedInUser['role'];
                    $_SESSION['department'] = $loggedInUser['department_name'];

                    // แจ้งเตือนผ่าน Telegram
                    $msg = "🔐 <b>Login Alert</b>\n";
                    $msg .= "User: " . $loggedInUser['fullname'] . "\n";
                    $msg .= "Role: " . $loggedInUser['role'] . "\n";
                    $msg .= "Time: " . date('Y-m-d H:i:s');
                    $this->telegram->send($msg);

                    // ส่ง response กลับเป็น JSON (เพื่อให้ JavaScript ฝั่งหน้าเว็บทำงานต่อ)
                    echo json_encode(['status' => 'success', 'message' => 'Login สำเร็จ']);
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'รหัสผ่านไม่ถูกต้อง']);
                }
            } else {
                echo json_encode(['status' => 'error', 'message' => 'ไม่พบชื่อผู้ใช้งานนี้']);
            }
        }
    }

    // ออกจากระบบ
    public function logout() {
        session_destroy();
        header('Location: /');
    }
}
?>