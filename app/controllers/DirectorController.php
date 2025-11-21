<?php
class DirectorController extends Controller {
    private $docModel;
    private $telegram;

    public function __construct() {
        // ตรวจสอบสิทธิ์: ต้องเป็น director หรือ admin เท่านั้น
        if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['director', 'admin'])) {
            header("Location: /dashboard");
            exit;
        }

        $this->docModel = $this->model('Document');
        $this->telegram = new Telegram();
    }

    // หน้าแสดงรายการหนังสือรอสั่งการ
    public function index() {
        $pendingDocs = $this->docModel->getPendingForDirector();
        $this->view('director/index', ['docs' => $pendingDocs]);
    }

    // หน้าดูรายละเอียดและสั่งการ (รับ ID เอกสาร)
    public function review($id) {
        $doc = $this->docModel->getDocById($id);
        $history = $this->docModel->getDocHistory($id);

        if (!$doc) {
            echo "ไม่พบเอกสาร";
            exit;
        }

        $this->view('director/review', ['doc' => $doc, 'history' => $history]);
    }

    // บันทึกคำสั่งการ
    public function save_command() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $doc_id = $_POST['doc_id'];
            $command_type = $_POST['command_type']; // acknowledge, command
            $comment = $_POST['comment'];

            // 1. บันทึก Action ลงประวัติ
            // action_type: ถ้าเลือก 'เพื่อทราบ' เป็น acknowledge, ถ้าสั่งการเป็น command
            $action = ($command_type == 'acknowledge') ? 'acknowledge' : 'command';
            
            $this->docModel->logAction($doc_id, $action, $comment);

            // 2. อัปเดตสถานะเอกสารเป็น 'commanded' (สั่งการแล้ว) เพื่อส่งกลับไปธุรการ
            $this->docModel->updateStatus($doc_id, 'commanded');

            // 3. ดึงข้อมูลเอกสารเพื่อส่งแจ้งเตือน
            $doc = $this->docModel->getDocById($doc_id);

            // 4. แจ้งเตือน Telegram
            $msg = "👨‍💼 <b>ผู้บริหารสั่งการแล้ว</b>\n";
            $msg .= "เรื่อง: " . $doc['topic'] . "\n";
            $msg .= "ผลการพิจารณา: " . ($command_type == 'acknowledge' ? 'เพื่อทราบ' : 'สั่งการ') . "\n";
            if (!empty($comment)) {
                $msg .= "ความเห็น: " . $comment . "\n";
            }
            $msg .= "สถานะ: ส่งกลับเจ้าหน้าที่ดำเนินการ";
            
            $this->telegram->send($msg);

            echo json_encode(['status' => 'success', 'message' => 'บันทึกการสั่งการเรียบร้อย']);
        }
    }
}
?>