<?php
// ตรวจสอบ Session เพื่อความปลอดภัย
if (!isset($_SESSION['user_id'])) { exit; }

$role = $_SESSION['role']; // admin, staff, director, teacher
$current_page = $_SERVER['REQUEST_URI'];
?>

<!-- Mobile Menu Button (จะแสดงเฉพาะมือถือ) -->
<div class="lg:hidden p-4 pb-0">
    <button id="mobile-menu-btn" class="p-2 rounded-lg bg-white/50 text-pink-600 hover:bg-pink-100 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>
</div>

<!-- Sidebar Container -->
<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 transform -translate-x-full lg:translate-x-0 lg:static lg:block transition-transform duration-300 ease-in-out">
    <div class="h-full m-4 ml-4 mr-0 glass-panel rounded-2xl flex flex-col overflow-hidden">
        
        <!-- Logo / User Profile -->
        <div class="p-6 text-center border-b border-white/30">
            <div class="w-20 h-20 mx-auto bg-gradient-to-tr from-pink-400 to-rose-400 rounded-full flex items-center justify-center mb-3 shadow-lg text-white text-2xl font-bold">
                <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
            </div>
            <h3 class="font-bold text-gray-800 truncate"><?php echo $_SESSION['fullname']; ?></h3>
            <p class="text-xs text-pink-600 uppercase tracking-wider font-semibold mt-1">
                <?php echo $_SESSION['role']; ?>
            </p>
        </div>

        <!-- Menu Items -->
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            
            <!-- เมนูสำหรับทุกคน -->
            <a href="/dashboard" class="flex items-center px-4 py-3 rounded-xl transition-all group <?php echo strpos($current_page, '/dashboard') !== false ? 'bg-pink-500 text-white shadow-md' : 'hover:bg-pink-50 text-gray-600 hover:text-pink-600'; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
                หน้าหลัก
            </a>

            <!-- เมนูสำหรับ เจ้าหน้าที่ (Staff) และ Admin -->
            <?php if (in_array($role, ['staff', 'admin'])): ?>
            <div class="pt-4 pb-1 px-4 text-xs font-semibold text-gray-400 uppercase">งานสารบรรณ</div>
            
            <a href="/documents/receive" class="flex items-center px-4 py-3 rounded-xl transition-all group hover:bg-pink-50 text-gray-600 hover:text-pink-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2m-4-1v8m0 0l3-3m-3 3L9 8m-5 5h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293h3.172a1 1 0 00.707-.293l2.414-2.414a1 1 0 01.707-.293H20" />
                </svg>
                รับหนังสือเข้า
            </a>
            
            <a href="/documents/create" class="flex items-center px-4 py-3 rounded-xl transition-all group hover:bg-pink-50 text-gray-600 hover:text-pink-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
                สร้างหนังสือออก
            </a>
            <?php endif; ?>

            <!-- เมนูสำหรับ ผู้อำนวยการ (Director) -->
            <?php if ($role == 'director' || $role == 'admin'): ?>
            <div class="pt-4 pb-1 px-4 text-xs font-semibold text-gray-400 uppercase">ผู้บริหาร</div>
            <!-- แก้ไข Link ตรงนี้จาก /documents/approve เป็น /director ครับ -->
            <a href="/director" class="flex items-center px-4 py-3 rounded-xl transition-all group <?php echo strpos($current_page, '/director') !== false ? 'bg-pink-500 text-white shadow-md' : 'hover:bg-pink-50 text-gray-600 hover:text-pink-600'; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                รอเกษียน/สั่งการ
                <!-- Badge แจ้งเตือน (แบบ Mockup) -->
                <span class="ml-auto bg-rose-500 text-white py-0.5 px-2 rounded-full text-xs">!</span>
            </a>
            <?php endif; ?>

            <!-- เมนูค้นหา (ทุกคน) -->
            <div class="pt-4 pb-1 px-4 text-xs font-semibold text-gray-400 uppercase">ทั่วไป</div>
            <a href="/search" class="flex items-center px-4 py-3 rounded-xl transition-all group hover:bg-pink-50 text-gray-600 hover:text-pink-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                ค้นหาเอกสาร
            </a>

        </nav>

        <!-- Logout -->
        <div class="p-4 border-t border-white/30">
            <a href="/auth/logout" class="flex items-center px-4 py-3 rounded-xl transition-all bg-rose-50 hover:bg-rose-100 text-rose-600 font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                ออกจากระบบ
            </a>
        </div>
    </div>
</aside>

<!-- Overlay สำหรับปิด Sidebar ในมือถือ -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black/20 backdrop-blur-sm z-40 hidden lg:hidden"></div>

<script>
    // Script ควบคุมการเปิด/ปิด Sidebar ในมือถือ
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    function toggleSidebar() {
        const isClosed = sidebar.classList.contains('-translate-x-full');
        if (isClosed) {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        }
    }

    mobileBtn.addEventListener('click', toggleSidebar);
    overlay.addEventListener('click', toggleSidebar);
</script>