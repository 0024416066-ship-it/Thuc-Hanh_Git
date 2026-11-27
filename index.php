<?php
// ===== index.php: "BỘ ĐIỀU HƯỚNG" (ROUTER) - mọi trang đều đi qua file này =====

require_once 'includes/config.php';   // nạp cấu hình chung (tên quán, menu, đồ uống)

// 1. Lấy tên trang từ URL. VD: index.php?page=thucdon  =>  $page = 'thucdon'
$page = $_GET['page'] ?? 'home';      // không có ?page=  => mặc định là 'home'

// 2. Chỉ cho phép các trang có trong $nav (whitelist) => chống gọi file lung tung
if (array_key_exists($page, $nav)) {
    $title = $nav[$page];
} else {
    $page  = '404';
    $title = 'Không tìm thấy trang';
}

// 3. Ghép các mảnh layout lại thành 1 trang hoàn chỉnh
require 'includes/header.php';        // phần đầu: <head> + thanh menu
?>
<div class="container my-4">
    <div class="row">
        <!-- Nội dung chính: 8/12 cột (màn hình nhỏ thì chiếm hết 12 cột) -->
        <main class="col-lg-8 mb-4">
            <?php require "pages/$page.php"; ?>
        </main>

        <!-- Sidebar: 4/12 cột -->
        <aside class="col-lg-4">
            <?php include 'includes/sidebar.php'; ?>
        </aside>
    </div>
</div>
<?php
require 'includes/footer.php';        // phần cuối: chân trang + năm tự động
