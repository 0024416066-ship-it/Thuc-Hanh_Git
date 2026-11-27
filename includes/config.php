<?php
// ===== config.php: dữ liệu dùng chung cho TOÀN BỘ website =====
// Sửa ở đây 1 lần => mọi trang tự cập nhật theo

date_default_timezone_set('Asia/Ho_Chi_Minh');   // giờ Việt Nam cho hàm date()

$siteName = 'Góc Cà Phê';
$slogan   = 'Một tách cà phê, một góc bình yên';

// Thanh menu: 'tên file trong pages/' => 'chữ hiển thị'
$nav = [
    'home'    => 'Trang chủ',
    'thucdon' => 'Thực đơn',
    'lienhe'  => 'Liên hệ',
];

// Danh sách đồ uống (dùng ở trang chủ, trang thực đơn và sidebar)
// Ảnh lưu trong thư mục assets/img/
$drinks = [
    ['name' => 'Cà phê đen',        'price' => 25000, 'img' => 'assets/img/ca-phe-den.jpg'],
    ['name' => 'Cà phê sữa đá',     'price' => 29000, 'img' => 'assets/img/ca-phe-sua-da.jpg'],
    ['name' => 'Bạc xỉu',           'price' => 32000, 'img' => 'assets/img/bac-xiu.jpg'],
    ['name' => 'Cappuccino',        'price' => 45000, 'img' => 'assets/img/cappuccino.jpg'],
    ['name' => 'Cold Brew',         'price' => 49000, 'img' => 'assets/img/cold-brew.jpg'],
    ['name' => 'Trà chanh mật ong', 'price' => 35000, 'img' => 'assets/img/tra-chanh.jpg'],
];
