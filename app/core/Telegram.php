<?php
// app/core/Telegram.php

class Telegram {
    // **สำคัญ** คุณต้องสร้าง Bot ใน Telegram ผ่าน @BotFather แล้วนำ Token มาใส่ตรงนี้
    private $botToken = '8261605253:AAGsh_Iu3r3wTfZ8mr8zxcsdB3IzSJG4jcU'; 
    
    // Chat ID สำหรับกลุ่มกลาง หรือสามารถส่งหา User รายคนได้ถ้าระบบรองรับ
    private $defaultChatId = '8476402008';

    public function send($message, $chatId = null) {
        $targetChatId = $chatId ?? $this->defaultChatId;
        
        // URL สำหรับส่งข้อความไปยัง Telegram API
        $url = "https://api.telegram.org/bot" . $this->botToken . "/sendMessage";
        
        $data = [
            'chat_id' => $targetChatId,
            'text' => $message,
            'parse_mode' => 'HTML' // รองรับตัวหนา ตัวเอียง
        ];

        // ใช้ CURL ส่ง Request (ทำงานเบื้องหลัง)
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // สำหรับ Localhost บางทีต้องปิด SSL Verify
        
        $result = curl_exec($ch);
        curl_close($ch);
        
        return $result;
    }
}
?>