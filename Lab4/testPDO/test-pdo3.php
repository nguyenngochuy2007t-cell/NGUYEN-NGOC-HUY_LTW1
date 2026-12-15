<?php
require_once __DIR__ . "/../models/Student.php";

$host = "localhost";
$port = 3306;
$database = "nguyenngochuy_mydb1";
$username = "root";
$password = "";

$keyword = trim($_GET['keyword'] ?? '');
$students = [];
$error = "";

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($keyword !== '') {
        $sql = "SELECT * FROM students WHERE fullname LIKE :name ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':name' => "%$keyword%"]);
    } else {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        $stmt = $conn->query($sql);
    }

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $student = new Student(
            $row['studentcode'],
            $row['fullname'],
            $row['phone'],
            $row['gender']
        );
        $student->id = (int)$row['id'];
        $students[] = $student;
    }
} catch (PDOException $e) {
    $error = "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Test PDO 3 - Tìm kiếm sinh viên</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5" style="max-width: 850px;">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">DANH SÁCH SINH VIÊN (PDO Search)</h5>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form action="test-pdo3.php" method="get" class="row g-2 mb-3">
                    <div class="col-md-8">
                        <input type="text" name="keyword" class="form-control" placeholder="Nhập họ tên sinh viên..." value="<?= htmlspecialchars($keyword) ?>">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                        <a href="test-pdo3.php" class="btn btn-outline-secondary">Làm mới</a>
                    </div>
                </form>

                <p class="text-muted mb-2">Tìm thấy <strong><?= count($students) ?></strong> sinh viên</p>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center">STT</th>
                                <th>Mã SV</th>
                                <th>Họ tên</th>
                                <th>Điện thoại</th>
                                <th>Giới tính</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($students) > 0): ?>
                                <?php foreach ($students as $i => $sv): ?>
                                    <tr>
                                        <td class="text-center"><?= $i + 1 ?></td>
                                        <td><?= htmlspecialchars($sv->studentCode) ?></td>
                                        <td><?= htmlspecialchars($sv->fullName) ?></td>
                                        <td><?= htmlspecialchars($sv->phone) ?></td>
                                        <td><?= ($sv->gender == 1 || $sv->gender === 'Nam') ? 'Nam' : 'Nữ' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-danger py-3">Không tìm thấy sinh viên nào!</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
