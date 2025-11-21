<?php require_once '../app/views/layout/header.php'; ?>

<div class="flex min-h-screen">
    <?php require_once '../app/views/layout/sidebar.php'; ?>

    <main class="flex-1 p-4 lg:p-8 overflow-y-auto">
        
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800 flex items-center">
                <span class="bg-pink-100 text-pink-600 p-2 rounded-lg mr-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2m-4-1v8m0 0l3-3m-3 3L9 8m-5 5h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293h3.172a1 1 0 00.707-.293l2.414-2.414a1 1 0 01.707-.293H20" />
                    </svg>
                </span>
                ลงทะเบียนหนังสือเข้า
            </h1>
        </div>

        <!-- Form Card -->
        <div class="glass-panel rounded-2xl p-6 mb-8">
            <form id="receiveForm" enctype="multipart/form-data">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    
                    <!-- เลขที่หนังสือ -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">เลขที่หนังสือ</label>
                        <input type="text" name="doc_no" class="glass-input w-full px-4 py-2 rounded-lg" required placeholder="เช่น ศธ 0423...">
                    </div>

                    <!-- ลงวันที่ -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">ลงวันที่</label>
                        <input type="date" name="doc_date" class="glass-input w-full px-4 py-2 rounded-lg" required value="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <!-- เรื่อง -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">เรื่อง</label>
                        <input type="text" name="topic" class="glass-input w-full px-4 py-2 rounded-lg" required placeholder="ระบุชื่อเรื่อง...">
                    </div>

                    <!-- จากหน่วยงาน -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">จากหน่วยงาน</label>
                        <input type="text" name="from_org" class="glass-input w-full px-4 py-2 rounded-lg" required>
                    </div>

                    <!-- เรียน -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">เรียน (ถึงใคร)</label>
                        <input type="text" name="to_org" class="glass-input w-full px-4 py-2 rounded-lg" value="ผู้อำนวยการโรงเรียนเตรียมอุดมศึกษา ภาคเหนือ">
                    </div>

                    <!-- ความเร่งด่วน -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">ความเร่งด่วน</label>
                        <select name="priority" class="glass-input w-full px-4 py-2 rounded-lg">
                            <option value="normal">ปกติ</option>
                            <option value="urgent" class="text-orange-500 font-bold">ด่วน</option>
                            <option value="most_urgent" class="text-red-600 font-bold">ด่วนที่สุด</option>
                        </select>
                    </div>

                    <!-- อัปโหลดไฟล์ -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">แนบไฟล์ (PDF/รูปภาพ)</label>
                        <input type="file" name="doc_file" class="glass-input w-full px-4 py-2 rounded-lg border-dashed border-2 border-gray-300 cursor-pointer text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-pink-50 file:text-pink-700 hover:file:bg-pink-100">
                    </div>

                </div>

                <div class="flex justify-end gap-3">
                    <button type="reset" class="px-6 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-white/50 transition">ล้างค่า</button>
                    <button type="submit" class="px-6 py-2 rounded-lg bg-pink-500 text-white font-semibold shadow-md hover:bg-pink-600 transition transform hover:-translate-y-0.5">
                        ลงทะเบียนรับ
                    </button>
                </div>
            </form>
        </div>

        <!-- ตารางแสดงรายการล่าสุด (Mini List) -->
        <h3 class="text-lg font-bold text-gray-800 mb-4">รายการที่ลงทะเบียนล่าสุด</h3>
        <div class="glass-panel rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="text-xs text-gray-700 uppercase bg-pink-50/50 border-b border-white">
                        <tr>
                            <th class="px-6 py-3">เลขที่หนังสือ</th>
                            <th class="px-6 py-3">วันที่</th>
                            <th class="px-6 py-3">เรื่อง</th>
                            <th class="px-6 py-3">จาก</th>
                            <th class="px-6 py-3">ความเร่งด่วน</th>
                            <th class="px-6 py-3">สถานะ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($latestDocs)): ?>
                            <?php foreach ($latestDocs as $doc): ?>
                            <tr class="border-b border-white/30 hover:bg-white/30">
                                <td class="px-6 py-4 font-medium text-gray-900"><?php echo $doc['doc_no']; ?></td>
                                <td class="px-6 py-4"><?php echo date('d/m/Y', strtotime($doc['doc_date'])); ?></td>
                                <td class="px-6 py-4 truncate max-w-xs"><?php echo $doc['topic']; ?></td>
                                <td class="px-6 py-4"><?php echo $doc['from_org']; ?></td>
                                <td class="px-6 py-4">
                                    <?php 
                                        $priorityClass = match($doc['priority']) {
                                            'most_urgent' => 'bg-red-100 text-red-800',
                                            'urgent' => 'bg-orange-100 text-orange-800',
                                            default => 'bg-green-100 text-green-800'
                                        };
                                        $priorityText = match($doc['priority']) {
                                            'most_urgent' => 'ด่วนที่สุด',
                                            'urgent' => 'ด่วน',
                                            default => 'ปกติ'
                                        };
                                    ?>
                                    <span class="<?php echo $priorityClass; ?> px-2.5 py-0.5 rounded-full text-xs font-medium">
                                        <?php echo $priorityText; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded">ลงทะเบียนแล้ว</span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">ยังไม่มีข้อมูลหนังสือเข้า</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<script>
    // Script สำหรับส่งฟอร์ม
    document.getElementById('receiveForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        // แสดง Loading
        Swal.fire({
            title: 'กำลังบันทึก...',
            text: 'กรุณารอสักครู่',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        fetch('/documents/store_receive', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'สำเร็จ',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload(); // รีโหลดหน้าเพื่อแสดงข้อมูลใหม่ในตาราง
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'ผิดพลาด',
                    text: data.message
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

<?php require_once '../app/views/layout/footer.php'; ?>