<?php
require_once __DIR__ . "/../models/Student.php";

$host = "localhost";
$port = 3306;
$database = "nguyenngochuy_mydb1";
$username = "root";
$password = "";

$message = "";
$msgType = "success";
$editStudent = null;
$students = [];
$keyword = trim($_GET['keyword'] ?? '');

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_GET['delete_id'])) {
        $stmt = $conn->prepare("DELETE FROM students WHERE id = :id");
        $stmt->execute([':id' => (int)$_GET['delete_id']]);
        $message = "Xóa sinh viên thành công!";
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int)($_POST['id'] ?? 0);
        $code = trim($_POST['studentcode']);
        $name = trim($_POST['fullname']);
        $phone = trim($_POST['phone']);
        $gender = $_POST['gender'];

        if ($id > 0) {
            $sql = "UPDATE students SET studentcode = :code, fullname = :name, phone = :phone, gender = :gender WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':code' => $code, ':name' => $name, ':phone' => $phone, ':gender' => $gender, ':id' => $id]);
            $message = "Cập nhật thông tin sinh viên thành công!";
        } else {
            $sql = "INSERT INTO students (studentcode, fullname, phone, gender) VALUES (:code, :name, :phone, :gender)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':code' => $code, ':name' => $name, ':phone' => $phone, ':gender' => $gender]);
            $message = "Thêm sinh viên mới thành công!";
        }
    }

    if (isset($_GET['edit_id'])) {
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([':id' => (int)$_GET['edit_id']]);
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $editStudent = new Student($row['studentcode'], $row['fullname'], $row['phone'], $row['gender']);
            $editStudent->id = (int)$row['id'];
        }
    }

    if ($keyword !== '') {
        $stmt = $conn->prepare("SELECT * FROM students WHERE fullname LIKE :name ORDER BY id DESC");
        $stmt->execute([':name' => "%$keyword%"]);
    } else {
        $stmt = $conn->query("SELECT * FROM students ORDER BY id DESC");
    }

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $sv = new Student($row['studentcode'], $row['fullname'], $row['phone'], $row['gender']);
        $sv->id = (int)$row['id'];
        $students[] = $sv;
    }
} catch (PDOException $e) {
    $message = "Lỗi: " . $e->getMessage();
    $msgType = "danger";
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Test PDO 4 - Quản lý sinh viên</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5" style="max-width: 900px;">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">DANH SÁCH SINH VIÊN (CRUD PDO)</h5>
                <a href="test-pdo4.php" class="btn btn-success btn-sm">+ Thêm mới</a>
            </div>
            <div class="card-body">
                <?php if ($message): ?>
                    <div class="alert alert-<?= $msgType ?>"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>

                <!-- Form Thêm / Sửa -->
                <form action="test-pdo4.php" method="post" class="card p-3 mb-4 bg-white border">
                    <h6 class="mb-3 text-primary"><?= $editStudent ? 'Cập nhật sinh viên' : 'Thêm sinh viên mới' ?></h6>
                    <input type="hidden" name="id" value="<?= $editStudent->id ?? 0 ?>">
                    <div class="row g-2">
                        <div class="col-md-2">
                            <input type="text" name="studentcode" class="form-control" placeholder="Mã SV" required value="<?= htmlspecialchars($editStudent->studentCode ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="fullname" class="form-control" placeholder="Họ tên" required value="<?= htmlspecialchars($editStudent->fullName ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="phone" class="form-control" placeholder="Điện thoại" value="<?= htmlspecialchars($editStudent->phone ?? '') ?>">
                        </div>
                        <div class="col-md-2">
                            <select name="gender" class="form-select">
                                <option value="1" <?= (isset($editStudent) && ($editStudent->gender == 1 || $editStudent->gender === 'Nam')) ? 'selected' : '' ?>>Nam</option>
                                <option value="0" <?= (isset($editStudent) && ($editStudent->gender == 0 || $editStudent->gender === 'Nữ')) ? 'selected' : '' ?>>Nữ</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100"><?= $editStudent ? 'Cập nhật' : 'Lưu' ?></button>
                        </div>
                    </div>
                </form>

                <!-- Form Tìm kiếm -->
                <form action="test-pdo4.php" method="get" class="row g-2 mb-3">
                    <div class="col-md-8">
                        <input type="text" name="keyword" class="form-control" placeholder="Tìm theo họ tên..." value="<?= htmlspecialchars($keyword) ?>">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                        <a href="test-pdo4.php" class="btn btn-outline-secondary">Làm mới</a>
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
                                <th class="text-center">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $i => $sv): ?>
                                <tr>
                                    <td class="text-center"><?= $i + 1 ?></td>
                                    <td><?= htmlspecialchars($sv->studentCode) ?></td>
                                    <td><?= htmlspecialchars($sv->fullName) ?></td>
                                    <td><?= htmlspecialchars($sv->phone) ?></td>
                                    <td><?= ($sv->gender == 1 || $sv->gender === 'Nam') ? 'Nam' : 'Nữ' ?></td>
                                    <td class="text-center">
                                        <a href="test-pdo4.php?edit_id=<?= $sv->id ?>" class="btn btn-warning btn-sm text-white">Sửa</a>
                                        <a href="test-pdo4.php?delete_id=<?= $sv->id ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa sinh viên này?')">Xóa</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
