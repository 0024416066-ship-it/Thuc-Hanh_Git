<!-- Trang chủ: CHỈ chứa nội dung riêng, không có header/footer -->
<div class="hero mb-4">
    <h1 class="display-5 fw-bold"><?= $siteName ?></h1>
    <p class="lead"><?= $slogan ?></p>
    <a href="index.php?page=thucdon" class="btn btn-gold btn-lg">Xem thực đơn</a>
</div>

<!-- 3 điểm nổi bật: icon + chữ -->
<div class="row text-center mb-4">
    <div class="col-4"><i class="bi bi-cup-straw fs-1 text-gold"></i><p>Hạt rang mộc</p></div>
    <div class="col-4"><i class="bi bi-wifi fs-1 text-gold"></i><p>Wifi miễn phí</p></div>
    <div class="col-4"><i class="bi bi-music-note-beamed fs-1 text-gold"></i><p>Không gian yên tĩnh</p></div>
</div>

<h3 class="mb-3">Món nổi bật</h3>
<div class="row g-3">
    <!-- Lấy 3 món đầu tiên trong mảng $drinks -->
    <?php foreach (array_slice($drinks, 0, 3) as $d): ?>
        <div class="col-md-4">
            <div class="card h-100">
                <img src="<?= $d['img'] ?>" class="card-img-top" alt="<?= $d['name'] ?>">
                <div class="card-body">
                    <h6><?= $d['name'] ?></h6>
                    <span class="text-gold fw-bold"><?= number_format($d['price']) ?>đ</span>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
