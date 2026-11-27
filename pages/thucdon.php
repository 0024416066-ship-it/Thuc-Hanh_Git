<h2 class="mb-3">Thực đơn</h2>

<div class="row g-3">
    <!-- Mỗi món trong mảng $drinks thành 1 thẻ. Thêm món = thêm 1 dòng trong config.php -->
    <?php foreach ($drinks as $d): ?>
        <div class="col-sm-6 col-lg-4">
            <div class="card h-100">
                <img src="<?= $d['img'] ?>" class="card-img-top" alt="<?= $d['name'] ?>">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><?= $d['name'] ?></h6>
                    <!-- number_format(29000) => 29,000 -->
                    <span class="badge bg-coffee fs-6"><?= number_format($d['price']) ?>đ</span>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
