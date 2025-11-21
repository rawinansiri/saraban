<?php
// app/controllers/DocumentsController.php

class DocumentsController extends Controller {
    private $docModel;
    private $telegram;

    public function __construct() {
        // ตรวจสอบสิทธิ์: ต้อง Login และเป็น staff หรือ admin เท่านั้น
        if (!isset($_SESSION['user_id'])) {
            header("Location: /");
            exit;
        }
        
        // ถ้าไม่ใช่ admin หรือ staff ให้เด้งออก (Security check)
        if (!in_array($_SESSION['role'], ['admin', 'staff'])) {
            echo "Access Denied";
            exit;
        }

        $this->docModel = $this->model('Document');
        $this->telegram = new Telegram();
    }

    // หน้าฟอร์มรับหนังสือเข้า
    public function receive() {
        // ดึงรายการล่าสุดมาแสดงประกอบ
        $latestDocs = $this->docModel->getLatestInbound();
        $this->view('documents/receive', ['latestDocs' => $latestDocs]);
    }

    // ฟังก์ชันประมวลผลการบันทึก (AJAX เรียกมาที่นี่)
    public function store_receive() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            // 1. จัดการอัปโหลดไฟล์
            $filePath = null;
            if (isset($_FILES['doc_file']) && $_FILES['doc_file']['error'] == 0) {
                $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
                $filename = $_FILES['doc_file']['name'];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                
                if (in_array($ext, $allowed)) {
                    // ตั้งชื่อไฟล์ใหม่เพื่อไม่ให้ซ้ำ: timestamp_random.ext
                    $newFilename = time() . '_' . rand(1000, 9999) . '.' . $ext;
                    $uploadDir = '../public/uploads/';
                    
                    if (move_uploaded_file($_FILES['doc_file']['tmp_name'], $uploadDir . $newFilename)) {
                        $filePath = $newFilename;
                    }
                }
            }

            // 2. เตรียมข้อมูล
            $data = [
                'doc_no' => $_POST['doc_no'],
                'doc_date' => $_POST['doc_date'],
                'topic' => $_POST['topic'],
                'from_org' => $_POST['from_org'],
                'to_org' => $_POST['to_org'],
                'priority' => $_POST['priority'],
                'file_path' => $filePath
            ];

            // 3. บันทึกลงฐานข้อมูล
            $docId = $this->docModel->create($data);

            if ($docId) {
                // 4. บันทึก Log Action
                $this->docModel->logAction($docId, 'register', 'ลงทะเบียนรับหนังสือ');

                // 5. ส่งแจ้งเตือน Telegram
                $priorityText = match($_POST['priority']) {
                    'urgent' => '🔥 ด่วน',
                    'most_urgent' => '🔥🔥 ด่วนที่สุด',
                    default => 'ปกติ'
                };

                $msg = "📩 <b>มีหนังสือเข้าใหม่</b>\n";
                $msg .= "เลขที่: " . $data['doc_no'] . "\n";
                $msg .= "เรื่อง: " . $data['topic'] . "\n";
                $msg .= "จาก: " . $data['from_org'] . "\n";
                $msg .= "ความเร่งด่วน: " . $priorityText . "\n";
                $msg .= "โดย: " . $_SESSION['fullname'];
                
                $this->telegram->send($msg);

                echo json_encode(['status' => 'success', 'message' => 'ลงทะเบียนเรียบร้อยแล้ว']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'เกิดข้อผิดพลาดในการบันทึกฐานข้อมูล']);
            }
        }
    }
}
?>