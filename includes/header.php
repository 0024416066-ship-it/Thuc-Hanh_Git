<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <!-- Bắt buộc để Bootstrap responsive trên điện thoại -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?> | <?= $siteName ?></title>
    <!-- Bootstrap 5 + bộ icon Bootstrap Icons (CDN) + CSS riêng -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- ===== HEADER + MENU ===== -->
<nav class="navbar navbar-expand-md navbar-dark bg-coffee sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-cup-hot-fill text-gold"></i> <?= $siteName ?>
        </a>

        <!-- Nút 3 gạch: chỉ hiện khi màn hình nhỏ -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuChinh">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuChinh">
            <ul class="navbar-nav ms-auto">
                <?php foreach ($nav as $key => $label): ?>
                    <li class="nav-item">
                        <!-- Trang đang xem thì thêm class "active" để tô sáng -->
                        <a class="nav-link <?= $key == $page ? 'active fw-bold' : '' ?>"
                           href="index.php?page=<?= $key ?>"><?= $label ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</nav>
