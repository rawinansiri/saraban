<?php require_once '../app/views/layout/header.php'; ?>

<div class="flex items-center justify-center min-h-screen p-4">
    
    <!-- Card Login แบบ Glassmorphism -->
    <div class="glass-panel w-full max-w-md rounded-2xl p-8 relative overflow-hidden">
        
        <!-- วงกลมตกแต่งด้านหลัง (Decorative) -->
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-pink-400 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
        <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-purple-400 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000"></div>

        <div class="relative z-10">
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-pink-100 rounded-full mb-4 shadow-inner">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-pink-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">ระบบงานสารบรรณ</h2>
                <p class="text-sm text-gray-500">โรงเรียนเตรียมอุดมศึกษา ภาคเหนือ</p>
            </div>

            <form id="loginForm" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">ชื่อผู้ใช้งาน</label>
                    <input type="text" name="username" class="glass-input w-full px-4 py-2 rounded-lg text-gray-700 placeholder-gray-400" placeholder="username" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">รหัสผ่าน</label>
                    <input type="password" name="password" class="glass-input w-full px-4 py-2 rounded-lg text-gray-700 placeholder-gray-400" placeholder="••••••" required>
                </div>
                
                <button type="submit" class="w-full py-3 px-4 bg-gradient-to-r from-pink-500 to-rose-500 hover:from-pink-600 hover:to-rose-600 text-white font-semibold rounded-lg shadow-lg transform transition hover:-translate-y-0.5 focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                    เข้าสู่ระบบ
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    // Script จัดการการ Login ด้วย AJAX
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault(); // ป้องกันฟอร์ม refresh หน้า
        
        const formData = new FormData(this);
        
        fetch('/auth/login', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'ยินดีต้อนรับ',
                    text: 'กำลังเข้าสู่ระบบ...',
                    timer: 1500,
                    showConfirmButton: false,
                    background: 'rgba(255, 255, 255, 0.9)',
                }).then(() => {
                    window.location.href = '/dashboard'; // เดี๋ยวเราจะสร้างหน้านี้ใน Part ถัดไป
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'ผิดพลาด',
                    text: data.message,
                    confirmButtonColor: '#EC4899'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'เกิดข้อผิดพลาด',
                text: 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้'
            });
        });
    });
</script>

</body>
</html>