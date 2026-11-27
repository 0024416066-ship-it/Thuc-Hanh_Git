<?php
// Quán mở 7h - 22h: so sánh với giờ hiện tại để biết đang mở hay đóng
$hour   = date('G');                 // giờ hiện tại, 0 -> 23
$isOpen = $hour >= 7 && $hour < 22;
?>
<!-- ===== SIDEBAR ===== -->
<div class="card mb-3">
    <div class="card-body">
        <h5><i class="bi bi-clock text-gold"></i> Giờ mở cửa</h5>
        <p class="mb-2">7:00 – 22:00 mỗi ngày</p>
        <span class="badge <?= $isOpen ? 'bg-success' : 'bg-secondary' ?>">
            <?= $isOpen ? 'Đang mở cửa' : 'Đã đóng cửa' ?>
        </span>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <h5><i class="bi bi-fire text-danger"></i> Bán chạy</h5>
        <!-- Lấy 3 món đầu tiên trong mảng $drinks -->
        <?php foreach (array_slice($drinks, 0, 3) as $d): ?>
            <div class="d-flex justify-content-between border-bottom py-1">
                <span><?= $d['name'] ?></span>
                <strong><?= number_format($d['price']) ?>đ</strong>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="card bg-coffee text-white">
    <div class="card-body">
        <h5><i class="bi bi-gift text-gold"></i> Ưu đãi</h5>
        Giảm 10% khi mang ly cá nhân.
    </div>
</div>
