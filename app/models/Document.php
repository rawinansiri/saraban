<?php
// app/models/Document.php

class Document {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // บันทึกหนังสือใหม่ (Create)
    public function create($data) {
        $conn = $this->db->connect();
        
        // SQL สำหรับเพิ่มข้อมูลในตาราง documents
        $sql = "INSERT INTO documents (doc_no, doc_date, topic, from_org, to_org, doc_type, priority, file_path, created_by) 
                VALUES (:doc_no, :doc_date, :topic, :from_org, :to_org, :doc_type, :priority, :file_path, :created_by)";
        
        $stmt = $conn->prepare($sql);
        
        $stmt->bindValue(':doc_no', $data['doc_no']);
        $stmt->bindValue(':doc_date', $data['doc_date']);
        $stmt->bindValue(':topic', $data['topic']);
        $stmt->bindValue(':from_org', $data['from_org']);
        $stmt->bindValue(':to_org', $data['to_org']);
        $stmt->bindValue(':doc_type', 'inbound'); // บังคับเป็นขาเข้า
        $stmt->bindValue(':priority', $data['priority']);
        $stmt->bindValue(':file_path', $data['file_path']);
        $stmt->bindValue(':created_by', $_SESSION['user_id']);

        if ($stmt->execute()) {
            return $conn->lastInsertId(); // ส่งคืน ID ของเอกสารที่เพิ่งสร้าง
        } else {
            return false;
        }
    }

    // บันทึกประวัติการทำงาน (Log Action)
    public function logAction($doc_id, $action_type, $comment = null, $to_user_id = null) {
        $conn = $this->db->connect();
        $sql = "INSERT INTO doc_actions (doc_id, actor_id, action_type, comment, to_user_id) 
                VALUES (:doc_id, :actor_id, :action_type, :comment, :to_user_id)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':doc_id', $doc_id);
        $stmt->bindValue(':actor_id', $_SESSION['user_id']);
        $stmt->bindValue(':action_type', $action_type);
        $stmt->bindValue(':comment', $comment);
        $stmt->bindValue(':to_user_id', $to_user_id);
        
        return $stmt->execute();
    }

    // ดึงรายการหนังสือเข้าล่าสุด 5 รายการ (เพื่อแสดงในหน้าลงทะเบียน)
    public function getLatestInbound($limit = 5) {
        $conn = $this->db->connect();
        $sql = "SELECT * FROM documents WHERE doc_type = 'inbound' ORDER BY created_at DESC LIMIT :limit";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // ... (ต่อจากโค้ดเดิม)

    // ดึงเอกสารที่รอผู้บริหารสั่งการ (สถานะ registered หรือ pending_review)
    public function getPendingForDirector() {
        $conn = $this->db->connect();
        // เรียงตามความเร่งด่วนก่อน (most_urgent มาก่อน) แล้วตามด้วยวันที่มาก่อน
        $sql = "SELECT * FROM documents 
                WHERE status IN ('registered', 'pending_review') 
                ORDER BY FIELD(priority, 'most_urgent', 'urgent', 'normal'), created_at ASC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // ดึงรายละเอียดเอกสารตาม ID
    public function getDocById($id) {
        $conn = $this->db->connect();
        $stmt = $conn->prepare("SELECT * FROM documents WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    // ดึงประวัติการดำเนินการของเอกสารนี้ (Timeline)
    public function getDocHistory($doc_id) {
        $conn = $this->db->connect();
        $sql = "SELECT a.*, u.fullname, u.role, u.department_name 
                FROM doc_actions a 
                LEFT JOIN users u ON a.actor_id = u.id 
                WHERE a.doc_id = :doc_id 
                ORDER BY a.created_at ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':doc_id', $doc_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // อัปเดตสถานะเอกสาร
    public function updateStatus($id, $status) {
        $conn = $this->db->connect();
        $stmt = $conn->prepare("UPDATE documents SET status = :status WHERE id = :id");
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }
}
?>