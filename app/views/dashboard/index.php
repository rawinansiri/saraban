<?php require_once '../app/views/layout/header.php'; ?>

<div class="flex min-h-screen">
    
    <!-- 1. เรียกใช้ Sidebar -->
    <?php require_once '../app/views/layout/sidebar.php'; ?>

    <!-- 2. ส่วนเนื้อหาหลัก (Main Content) -->
    <main class="flex-1 p-4 lg:p-8 overflow-y-auto">
        
        <!-- Header Bar ส่วนบน -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">แดชบอร์ด</h1>
                <p class="text-gray-500 mt-1">ยินดีต้อนรับคุณ <span class="text-pink-600 font-semibold"><?php echo $_SESSION['fullname']; ?></span></p>
            </div>
            <div class="mt-4 md:mt-0">
                <span class="glass-input px-4 py-2 rounded-lg text-sm text-gray-600 font-medium">
                    📅 วันนี้: <?php echo date('d/m/Y'); ?>
                </span>
            </div>
        </div>

        <!-- Cards สรุปสถิติ -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Card 1: หนังสือเข้า -->
            <div class="glass-panel rounded-2xl p-6 hover:shadow-lg transition transform hover:-translate-y-1 border-l-4 border-blue-400">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">หนังสือเข้าทั้งหมด</p>
                        <h3 class="text-2xl font-bold text-gray-800"><?php echo $total_inbound; ?></h3>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-full text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 2: หนังสือออก -->
            <div class="glass-panel rounded-2xl p-6 hover:shadow-lg transition transform hover:-translate-y-1 border-l-4 border-green-400">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">หนังสือออกทั้งหมด</p>
                        <h3 class="text-2xl font-bold text-gray-800"><?php echo $total_outbound; ?></h3>
                    </div>
                    <div class="p-3 bg-green-100 rounded-full text-green-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 3: รอสั่งการ -->
            <div class="glass-panel rounded-2xl p-6 hover:shadow-lg transition transform hover:-translate-y-1 border-l-4 border-rose-400">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">รอเกษียน/สั่งการ</p>
                        <h3 class="text-2xl font-bold text-rose-600"><?php echo $pending; ?></h3>
                    </div>
                    <div class="p-3 bg-rose-100 rounded-full text-rose-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 4: วันนี้ -->
            <div class="glass-panel rounded-2xl p-6 hover:shadow-lg transition transform hover:-translate-y-1 border-l-4 border-purple-400">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">รับเข้าวันนี้</p>
                        <h3 class="text-2xl font-bold text-gray-800"><?php echo $today_docs; ?></h3>
                    </div>
                    <div class="p-3 bg-purple-100 rounded-full text-purple-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- ส่วนแสดงกราฟ และ ข้อมูลล่าสุด -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Chart -->
            <div class="glass-panel rounded-2xl p-6 lg:col-span-2">
                <h3 class="font-bold text-gray-800 mb-4">สถิติรับ-ส่งหนังสือ (ปี 2567)</h3>
                <div class="h-64">
                    <canvas id="docChart"></canvas>
                </div>
            </div>

            <!-- รายการล่าสุด -->
            <div class="glass-panel rounded-2xl p-6">
                <h3 class="font-bold text-gray-800 mb-4">หนังสือเข้าล่าสุด</h3>
                <ul class="space-y-3">
                    <!-- Mock Data รายการ -->
                    <li class="flex items-start p-2 hover:bg-white/40 rounded-lg transition">
                        <span class="w-2 h-2 mt-2 mr-2 bg-pink-500 rounded-full"></span>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-700 truncate">เชิญร่วมประชุมวิชาการ...</p>
                            <p class="text-xs text-gray-500">สพม. เชียงใหม่ • 10:30 น.</p>
                        </div>
                    </li>
                    <li class="flex items-start p-2 hover:bg-white/40 rounded-lg transition">
                        <span class="w-2 h-2 mt-2 mr-2 bg-pink-500 rounded-full"></span>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-700 truncate">แจ้งกำหนดการสอบ...</p>
                            <p class="text-xs text-gray-500">กระทรวงศึกษาฯ • เมื่อวาน</p>
                        </div>
                    </li>
                    <li class="flex items-start p-2 hover:bg-white/40 rounded-lg transition">
                        <span class="w-2 h-2 mt-2 mr-2 bg-gray-300 rounded-full"></span>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-700 truncate">ขอความอนุเคราะห์ใช้สถานที่</p>
                            <p class="text-xs text-gray-500">ชุมชนท้องถิ่น • 18 พ.ย.</p>
                        </div>
                    </li>
                </ul>
                <button class="w-full mt-4 py-2 text-sm text-pink-600 border border-pink-600 rounded-lg hover:bg-pink-50 transition">
                    ดูทั้งหมด
                </button>
            </div>

        </div>

    </main>
</div>

<?php require_once '../app/views/layout/footer.php'; ?>

<!-- Chart.js Script -->
<script>
    const ctx = document.getElementById('docChart').getContext('2d');
    const docChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.'],
            datasets: [{
                label: 'หนังสือเข้า',
                data: [12, 19, 3, 5, 2, 3],
                borderColor: 'rgb(236, 72, 153)', // Pink
                backgroundColor: 'rgba(236, 72, 153, 0.1)',
                tension: 0.4,
                fill: true
            },
            {
                label: 'หนังสือออก',
                data: [5, 8, 12, 4, 6, 8],
                borderColor: 'rgb(59, 130, 246)', // Blue
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>