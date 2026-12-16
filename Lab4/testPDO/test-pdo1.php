<?php
$host = "localhost";
$port = 3306;
$database = "nguyenngochuy_mydb1";
$username = "root";
$password = "";

$statusMsg = "";
$isSuccess = false;
$students = [];
$conn = null;
$stmt = null;

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $isSuccess = true;
    $statusMsg = "Kết nối MySQL thành công!";

    $sql = "SELECT * FROM students";
    $stmt = $conn->query($sql);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $isSuccess = false;
    $statusMsg = "Lỗi: " . $e->getMessage();
} finally {
    // PDO không có close(): gán null để giải phóng Statement và đóng kết nối
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Test PDO 1 - MySQL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5" style="max-width: 800px;">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Test PDO 1: Kết nối &amp; Truy vấn MySQL</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-<?= $isSuccess ? 'success' : 'danger' ?>">
                    <strong>Trạng thái:</strong> <?= htmlspecialchars($statusMsg) ?>
                </div>

                <?php if ($isSuccess): ?>
                    <h6 class="mt-4 mb-3">Dữ liệu truy vấn từ bảng <code>students</code>:</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Mã SV</th>
                                    <th>Họ và tên</th>
                                    <th>Điện thoại</th>
                                    <th>Giới tính</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $sv): ?>
                                    <tr>
                                        <td><?= (int)$sv['id'] ?></td>
                                        <td><?= htmlspecialchars($sv['studentcode']) ?></td>
                                        <td><?= htmlspecialchars($sv['fullname']) ?></td>
                                        <td><?= htmlspecialchars($sv['phone'] ?? '') ?></td>
                                        <td><?= ($sv['gender'] == 1 || $sv['gender'] === 'Nam') ? 'Nam' : 'Nữ' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$students): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-3">
                                            Bảng students chưa có dữ liệu.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>