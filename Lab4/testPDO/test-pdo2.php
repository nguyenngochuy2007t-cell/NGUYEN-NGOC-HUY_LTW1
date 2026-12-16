<?php
// Kiểm tra PDO Driver (xem xong có thể comment lại):
// print_r(PDO::getAvailableDrivers());

$database  = __DIR__ . "/data/nguyenngochuy_db.sqlite";
$statusMsg = "";
$isSuccess = false;
$students  = [];
$conn = null;
$stmt = null;

try {
    if (!in_array("sqlite", PDO::getAvailableDrivers(), true)) {
        throw new PDOException("Chưa bật extension=pdo_sqlite trong php.ini (nhớ khởi động lại Apache).");
    }
    if (!is_dir(__DIR__ . "/data")) {
        throw new PDOException("Chưa có thư mục testPDO/data. Hãy tạo thư mục này trước.");
    }

    $dsn  = "sqlite:$database";
    $conn = new PDO($dsn);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $isSuccess = true;
    $statusMsg = "Kết nối SQLite thành công!";

    $stmt = $conn->query("SELECT * FROM students");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $msg = $e->getMessage();
    if (strpos($msg, "no such table") !== false) {
        // Đã kết nối được nhưng file .sqlite chưa có bảng students
        $statusMsg = "Kết nối SQLite thành công, nhưng chưa có bảng students. "
                   . "Hãy chạy file data/student_db.sql trong DB Browser for SQLite.";
    } else {
        $isSuccess = false;
        $statusMsg = "Lỗi: " . $msg;
    }
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Test PDO 2 - SQLite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5" style="max-width: 800px;">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Test PDO 2: Kết nối &amp; Truy vấn SQLite</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-<?= $isSuccess ? 'success' : 'danger' ?>">
                    <strong>Trạng thái:</strong> <?= htmlspecialchars($statusMsg) ?>
                </div>

                <?php if ($students): ?>
                    <h6 class="mt-4 mb-3">Dữ liệu truy vấn từ bảng <code>students</code> (<?= count($students) ?> bản ghi):</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <thead class="table-dark">
                                <tr><th>ID</th><th>Mã SV</th><th>Họ và tên</th><th>Điện thoại</th><th>Giới tính</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $sv): ?>
                                    <tr>
                                        <td><?= (int)$sv['id'] ?></td>
                                        <td><?= htmlspecialchars($sv['studentcode']) ?></td>
                                        <td><?= htmlspecialchars($sv['fullname']) ?></td>
                                        <td><?= htmlspecialchars($sv['phone'] ?? '') ?></td>
                                        <td><?= htmlspecialchars($sv['gender']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>