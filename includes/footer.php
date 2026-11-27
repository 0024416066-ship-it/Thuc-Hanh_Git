<!-- ===== FOOTER ===== -->
<!-- mt-auto: đẩy footer xuống đáy trang dù nội dung ngắn -->
<footer class="bg-coffee text-white mt-auto py-4">
    <div class="container d-md-flex justify-content-between text-center">
        <div><i class="bi bi-cup-hot-fill text-gold"></i> <?= $siteName ?> – <?= $slogan ?></div>
        <!-- date('Y') lấy năm hiện tại => sang năm mới tự đổi -->
        <div>&copy; <?= date('Y') ?> Nhóm 1 · ĐH CNTT24B-CS</div>
    </div>
</footer>

<!-- JS của Bootstrap: cần cho nút menu 3 gạch hoạt động -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
