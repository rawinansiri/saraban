<?php require_once '../app/views/layout/header.php'; ?>

<div class="flex min-h-screen">
    <?php require_once '../app/views/layout/sidebar.php'; ?>

    <main class="flex-1 p-4 lg:p-8 overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800 flex items-center">
                <span class="bg-purple-100 text-purple-600 p-2 rounded-lg mr-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </span>
                หนังสือรอเกษียน / สั่งการ
            </h1>
            <span class="bg-rose-100 text-rose-600 px-4 py-1 rounded-full text-sm font-bold">
                รอดำเนินการ: <?php echo count($docs); ?> เรื่อง
            </span>
        </div>

        <div class="glass-panel rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="text-xs text-gray-700 uppercase bg-purple-50/50 border-b border-white">
                        <tr>
                            <th class="px-6 py-3">ความเร่งด่วน</th>
                            <th class="px-6 py-3">เลขที่หนังสือ</th>
                            <th class="px-6 py-3">วันที่รับ</th>
                            <th class="px-6 py-3">เรื่อง</th>
                            <th class="px-6 py-3">จาก</th>
                            <th class="px-6 py-3 text-center">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($docs)): ?>
                            <?php foreach ($docs as $doc): ?>
                            <tr class="border-b border-white/30 hover:bg-white/40 transition">
                                <td class="px-6 py-4">
                                    <?php 
                                        $priorityClass = match($doc['priority']) {
                                            'most_urgent' => 'bg-red-500 text-white animate-pulse',
                                            'urgent' => 'bg-orange-500 text-white',
                                            default => 'bg-green-500 text-white'
                                        };
                                        $priorityText = match($doc['priority']) {
                                            'most_urgent' => 'ด่วนที่สุด',
                                            'urgent' => 'ด่วน',
                                            default => 'ปกติ'
                                        };
                                    ?>
                                    <span class="<?php echo $priorityClass; ?> px-2 py-1 rounded-md text-xs font-bold shadow-sm">
                                        <?php echo $priorityText; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-medium"><?php echo $doc['doc_no']; ?></td>
                                <td class="px-6 py-4"><?php echo date('d/m/Y', strtotime($doc['created_at'])); ?></td>
                                <td class="px-6 py-4 font-semibold text-gray-800"><?php echo $doc['topic']; ?></td>
                                <td class="px-6 py-4"><?php echo $doc['from_org']; ?></td>
                                <td class="px-6 py-4 text-center">
                                    <a href="/director/review/<?php echo $doc['id']; ?>" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white text-xs font-medium rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 shadow-md transform transition hover:-translate-y-0.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                        พิจารณา
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <p>ไม่มีเอกสารรอพิจารณาในขณะนี้</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<?php require_once '../app/views/layout/footer.php'; ?>