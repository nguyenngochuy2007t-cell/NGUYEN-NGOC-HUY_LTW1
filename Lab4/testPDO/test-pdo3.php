<?php
require_once __DIR__ . "/../models/Student.php";

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }

$keyword  = trim($_GET["keyword"] ?? "");
$students = [];
$error    = "";
$conn = null;
$stmt = null;

try {
    $dsn  = "mysql:host=localhost;port=3306;dbname=nguyenngochuy_mydb1;charset=utf8mb4";
    $conn = new PDO($dsn, "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Named Parameter + LIKE. Từ khóa rỗng => "%%" => hiển thị toàn bộ danh sách.
    $sql  = "SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([":keyword" => "%" . $keyword . "%"]);

    // Ánh xạ từng dòng thành đối tượng Student
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $s = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
        $s->id = (int)$row["id"];
        $s->createdAt = $row["created_at"];
        $students[] = $s;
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
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Danh sách sinh viên</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
<div class="page-wrap">
  <div class="panel">
    <h1 class="page-title mb-3">DANH SÁCH SINH VIÊN</h1>

    <form method="get" class="d-flex gap-2">
      <input type="text" name="keyword" class="form-control" placeholder="Nhập họ tên cần tìm"
             value="<?= e($keyword) ?>">
      <button type="submit" class="btn btn-primary text-nowrap">Tìm kiếm</button>
    </form>

    <?php if ($error): ?>
      <div class="alert alert-danger mt-3"><?= e($error) ?></div>
    <?php else: ?>
      <p class="result-count">Tìm thấy <?= count($students) ?> sinh viên</p>
      <div class="table-responsive">
        <table class="table table-students">
          <thead>
            <tr><th>STT</th><th>Mã SV</th><th>Họ tên</th><th>Điện thoại</th><th>Giới tính</th></tr>
          </thead>
          <tbody>
          <?php foreach ($students as $i => $s): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><?= e($s->studentCode) ?></td>
              <td><?= e($s->fullName) ?></td>
              <td><?= e($s->phone) ?></td>
              <td><?= e($s->gender) ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$students): ?>
            <tr><td colspan="5" class="empty-state">Không có sinh viên phù hợp. Thử từ khóa khác.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>