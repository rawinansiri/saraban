<?php require_once '../app/views/layout/header.php'; ?>

<div class="flex min-h-screen">
    <?php require_once '../app/views/layout/sidebar.php'; ?>

    <main class="flex-1 p-4 lg:p-8 overflow-y-auto">
        
        <!-- Breadcrumb -->
        <div class="mb-6 flex items-center text-sm text-gray-500">
            <a href="/director" class="hover:text-purple-600">หนังสือรอเกษียน</a>
            <span class="mx-2">/</span>
            <span class="text-gray-800 font-medium">พิจารณาสั่งการ</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Column ซ้าย: รายละเอียดหนังสือ -->
            <div class="lg:col-span-2 space-y-6">
                <div class="glass-panel rounded-2xl p-6">
                    <div class="flex justify-between items-start mb-4">
                        <h2 class="text-xl font-bold text-gray-800 leading-relaxed">
                            <?php echo $doc['topic']; ?>
                        </h2>
                        <?php 
                            $priorityColor = match($doc['priority']) {
                                'most_urgent' => 'bg-red-100 text-red-700',
                                'urgent' => 'bg-orange-100 text-orange-700',
                                default => 'bg-green-100 text-green-700'
                            };
                        ?>
                        <span class="<?php echo $priorityColor; ?> px-3 py-1 rounded-lg text-xs font-bold whitespace-nowrap ml-2">
                            <?php echo $doc['priority'] == 'most_urgent' ? 'ด่วนที่สุด' : ($doc['priority'] == 'urgent' ? 'ด่วน' : 'ปกติ'); ?>
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 text-sm text-gray-600 mb-6">
                        <div>
                            <p class="text-gray-400 mb-1">เลขที่หนังสือ</p>
                            <p class="font-semibold"><?php echo $doc['doc_no']; ?></p>
                        </div>
                        <div>
                            <p class="text-gray-400 mb-1">ลงวันที่</p>
                            <p class="font-semibold"><?php echo date('d/m/Y', strtotime($doc['doc_date'])); ?></p>
                        </div>
                        <div>
                            <p class="text-gray-400 mb-1">จากหน่วยงาน</p>
                            <p class="font-semibold"><?php echo $doc['from_org']; ?></p>
                        </div>
                        <div>
                            <p class="text-gray-400 mb-1">เรียน</p>
                            <p class="font-semibold"><?php echo $doc['to_org']; ?></p>
                        </div>
                    </div>

                    <!-- ปุ่มเปิดไฟล์แนบ -->
                    <?php if (!empty($doc['file_path'])): ?>
                    <div class="p-4 bg-gray-50/50 rounded-xl border border-gray-200 flex items-center justify-between">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <div>
                                <p class="text-sm font-bold text-gray-700">ไฟล์เอกสารแนบ</p>
                                <p class="text-xs text-gray-500">คลิกเพื่อเปิดอ่าน</p>
                            </div>
                        </div>
                        <a href="/uploads/<?php echo $doc['file_path']; ?>" target="_blank" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                            เปิดดูเอกสาร
                        </a>
                    </div>
                    <?php else: ?>
                    <div class="p-4 bg-gray-50/50 rounded-xl border border-gray-200 text-center text-gray-500 text-sm">
                        ไม่มีไฟล์แนบ
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Timeline ประวัติ -->
                <div class="glass-panel rounded-2xl p-6">
                    <h3 class="font-bold text-gray-800 mb-4">ประวัติการดำเนินการ</h3>
                    <ol class="relative border-l border-gray-200 ml-3">
                        <?php foreach ($history as $log): ?>
                        <li class="mb-6 ml-6">
                            <span class="absolute flex items-center justify-center w-6 h-6 bg-pink-100 rounded-full -left-3 ring-4 ring-white">
                                <svg class="w-3 h-3 text-pink-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            </span>
                            <h3 class="flex items-center mb-1 text-sm font-semibold text-gray-900">
                                <?php echo $log['fullname']; ?> 
                                <span class="bg-gray-100 text-gray-600 text-xs font-medium mr-2 px-2.5 py-0.5 rounded ml-3">
                                    <?php echo $log['role']; ?>
                                </span>
                            </h3>
                            <time class="block mb-2 text-xs font-normal leading-none text-gray-400">
                                <?php echo $log['created_at']; ?>
                            </time>
                            <p class="mb-4 text-sm font-normal text-gray-500">
                                <?php echo $log['comment'] ?: 'ดำเนินการ: ' . $log['action_type']; ?>
                            </p>
                        </li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            </div>

            <!-- Column ขวา: แบบฟอร์มสั่งการ (Sticky) -->
            <div class="lg:col-span-1">
                <div class="glass-panel rounded-2xl p-6 sticky top-6 border-t-4 border-purple-500 shadow-xl">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">ส่วนสั่งการของผู้บริหาร</h3>
                    
                    <form id="commandForm">
                        <input type="hidden" name="doc_id" value="<?php echo $doc['id']; ?>">
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">ผลการพิจารณา</label>
                                <div class="grid grid-cols-2 gap-3">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="command_type" value="acknowledge" class="peer sr-only">
                                        <div class="rounded-lg border border-gray-300 p-3 text-center peer-checked:border-purple-600 peer-checked:bg-purple-50 peer-checked:text-purple-600 transition hover:bg-gray-50">
                                            <div class="font-semibold">ทราบ</div>
                                            <div class="text-xs text-gray-500">แจ้งเวียน/เก็บ</div>
                                        </div>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="command_type" value="command" class="peer sr-only" checked>
                                        <div class="rounded-lg border border-gray-300 p-3 text-center peer-checked:border-purple-600 peer-checked:bg-purple-50 peer-checked:text-purple-600 transition hover:bg-gray-50">
                                            <div class="font-semibold">สั่งการ</div>
                                            <div class="text-xs text-gray-500">มีคำสั่งเพิ่มเติม</div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">ความเห็น / คำสั่งการ</label>
                                <textarea name="comment" rows="5" class="glass-input w-full px-4 py-3 rounded-lg text-sm" placeholder="ระบุคำสั่งการ หรือความเห็น... (เช่น มอบหมายกลุ่มงานวิชาการ)"></textarea>
                            </div>

                            <button type="submit" class="w-full py-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-bold rounded-lg shadow-lg hover:from-purple-700 hover:to-indigo-700 transform transition hover:-translate-y-0.5">
                                บันทึกผลการพิจารณา
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </main>
</div>

<script>
    document.getElementById('commandForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: 'ยืนยันการสั่งการ?',
            text: "เมื่อบันทึกแล้ว สถานะจะถูกส่งกลับไปยังเจ้าหน้าที่",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#9333ea', // Purple
            cancelButtonColor: '#d33',
            confirmButtonText: 'ยืนยัน, บันทึกเลย!',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = new FormData(this);
                
                fetch('/director/save_command', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire('บันทึกสำเร็จ!', data.message, 'success').then(() => {
                            window.location.href = '/director'; // กลับไปหน้ารายการ
                        });
                    } else {
                        Swal.fire('ผิดพลาด', 'เกิดข้อผิดพลาดบางอย่าง', 'error');
                    }
                });
            }
        });
    });
</script>

<?php require_once '../app/views/layout/footer.php'; ?>