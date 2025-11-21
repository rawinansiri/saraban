-- ตารางเก็บข้อมูลผู้ใช้งาน (ครู, เจ้าหน้าที่, ผู้อำนวยการ)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    role ENUM('admin', 'staff', 'director', 'teacher') DEFAULT 'teacher',
    telegram_chat_id VARCHAR(50) NULL, -- สำหรับส่งแจ้งเตือนส่วนตัว
    department_name VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ตารางเก็บเอกสาร (หนังสือเข้า/ออก)
CREATE TABLE documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doc_no VARCHAR(50) NOT NULL, -- เลขที่หนังสือ
    doc_date DATE NOT NULL, -- ลงวันที่
    receive_no VARCHAR(50) NULL, -- เลขรับ (สำหรับหนังสือเข้า)
    receive_date DATETIME NULL, -- วันที่รับ
    topic VARCHAR(255) NOT NULL, -- เรื่อง
    from_org VARCHAR(255) NOT NULL, -- จากหน่วยงาน
    to_org VARCHAR(255) NOT NULL, -- เรียน
    doc_type ENUM('inbound', 'outbound') DEFAULT 'inbound', -- ประเภท: เข้า/ออก
    priority ENUM('normal', 'urgent', 'most_urgent') DEFAULT 'normal', -- ความเร่งด่วน
    status ENUM('registered', 'pending_review', 'commanded', 'finished') DEFAULT 'registered',
    file_path VARCHAR(255) NULL, -- ที่เก็บไฟล์ PDF
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- ตารางการเกษียนหนังสือ/สั่งการ (Workflow)
CREATE TABLE doc_actions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doc_id INT NOT NULL,
    actor_id INT NOT NULL, -- ผู้กระทำ (เช่น ธุรการเสนอ, ผอ.สั่งการ)
    action_type ENUM('register', 'review', 'command', 'acknowledge', 'finish') NOT NULL,
    comment TEXT NULL, -- ความเห็น/คำสั่งการ
    to_user_id INT NULL, -- กรณีส่งต่อให้บุคคลระบุชื่อ
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (doc_id) REFERENCES documents(id),
    FOREIGN KEY (actor_id) REFERENCES users(id)
);

-- เพิ่ม User เบื้องต้น (Password: 123456)
-- admin (ดูแลระบบ), staff (ธุรการ), director (ผอ.), teacher (ครู)
INSERT INTO users (username, password, fullname, role, department_name) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ผู้ดูแลระบบ', 'admin', 'ICT'),
('staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'เจ้าหน้าที่ ธุรการ', 'staff', 'งานสารบรรณ'),
('director', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ผู้อำนวยการ', 'director', 'ผู้บริหาร'),
('teacher', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ครูสมชาย ใจดี', 'teacher', 'หมวดวิทยาศาสตร์');