<?php
$database = __DIR__ . "/data/nguyenngochuy_db.sqlite";
$statusMsg = "";
$isSuccess = false;
$students = [];

try {
    $dsn = "sqlite:$database";
    $conn = new PDO($dsn);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $isSuccess = true;
    $statusMsg = "Kết nối SQLite thành công!";

    $sql = "SELECT * FROM students";
    $stmt = $conn->query($sql);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $statusMsg = "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Test PDO 2 - SQLite</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5" style="max-width: 800px;">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Test PDO 2: Kết nối & Truy vấn SQLite</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-<?= $isSuccess ? 'success' : 'danger' ?>">
                    <strong>Trạng thái:</strong> <?= htmlspecialchars($statusMsg) ?>
                </div>

                <?php if ($isSuccess): ?>
                    <h6 class="mt-4 mb-3">Danh sách sinh viên từ file <code>nguyenngochuy_db.sqlite</code>:</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-primary">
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
