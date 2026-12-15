<?php
$host = "localhost";
$port = 3306;
$database = "nguyenngochuy_mydb1";
$username = "root";
$password = "";

$statusMsg = "";
$isSuccess = false;
$students = [];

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
    $statusMsg = "Kết nối thất bại: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Test PDO 1 - MySQL</title>
<link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5" style="max-width: 800px;">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Test PDO 1: Kết nối & Truy vấn MySQL</h5>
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
                                        <td><?= $sv['id'] ?></td>
                                        <td><?= htmlspecialchars($sv['studentcode']) ?></td>
                                        <td><?= htmlspecialchars($sv['fullname']) ?></td>
                                        <td><?= htmlspecialchars($sv['phone']) ?></td>
                                        <td><?= ($sv['gender'] == 1 || $sv['gender'] === 'Nam') ? 'Nam' : 'Nữ' ?></td>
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
