<?php
session_start();
require_once __DIR__ . "/../models/Student.php";

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }

function getConn(): PDO {
    $dsn  = "mysql:host=localhost;port=3306;dbname=nguyenngochuy_mydb1;charset=utf8mb4";
    $conn = new PDO($dsn, "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $conn;
}

function flash(string $type, string $msg): void { $_SESSION["flash"] = [$type, $msg]; }

$keyword = trim($_GET["keyword"] ?? "");
$editId  = isset($_GET["edit"]) ? (int)$_GET["edit"] : 0;
$showAdd = isset($_GET["add"]);
$conn = null;

/* ---------- Xử lý INSERT / UPDATE / DELETE (POST) ---------- */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    try {
        $conn = getConn();

        if ($action === "insert" || $action === "update") {
            $code   = trim($_POST["studentcode"] ?? "");
            $name   = trim($_POST["fullname"] ?? "");
            $phone  = trim($_POST["phone"] ?? "");
            $gender = $_POST["gender"] ?? "";

            if ($code === "" || $name === "" || !in_array($gender, ["Nam", "Nữ"], true)) {
                throw new InvalidArgumentException("Vui lòng nhập mã sinh viên, họ tên và giới tính.");
            }

            if ($action === "insert") {
                $stmt = $conn->prepare(
                    "INSERT INTO students (studentcode, fullname, phone, gender)
                     VALUES (:code, :name, :phone, :gender)");
                $stmt->execute([":code" => $code, ":name" => $name, ":phone" => $phone, ":gender" => $gender]);
                flash("success", "Đã thêm sinh viên $name.");
            } else {
                $stmt = $conn->prepare(
                    "UPDATE students
                     SET studentcode = :code, fullname = :name, phone = :phone, gender = :gender
                     WHERE id = :id");
                $stmt->execute([":code" => $code, ":name" => $name, ":phone" => $phone,
                                ":gender" => $gender, ":id" => (int)$_POST["id"]]);
                flash("success", "Đã cập nhật sinh viên $name.");
            }
        } elseif ($action === "delete") {
            $stmt = $conn->prepare("DELETE FROM students WHERE id = :id");
            $stmt->execute([":id" => (int)$_POST["id"]]);
            flash($stmt->rowCount() ? "success" : "warning",
                  $stmt->rowCount() ? "Đã xóa sinh viên." : "Không tìm thấy sinh viên cần xóa.");
        }
    } catch (InvalidArgumentException $ex) {
        flash("warning", $ex->getMessage());
    } catch (PDOException $ex) {
        flash("danger", $ex->getCode() === "23000"
            ? "Mã sinh viên đã tồn tại. Hãy nhập mã khác."
            : "Lỗi: " . $ex->getMessage());
    } finally {
        $stmt = null;
        $conn = null;
    }
    // Post/Redirect/Get: tránh gửi lại form khi tải lại trang
    header("Location: test-pdo4.php" . ($keyword !== "" ? "?keyword=" . urlencode($keyword) : ""));
    exit;
}

/* ---------- Đọc dữ liệu: danh sách / tìm kiếm / sinh viên đang sửa ---------- */
$students = [];
$editing  = null;
$error    = "";
$stmt = null;

try {
    $conn = getConn();

    $stmt = $conn->prepare("SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id");
    $stmt->execute([":keyword" => "%" . $keyword . "%"]);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $s = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
        $s->id = (int)$row["id"];
        $s->createdAt = $row["created_at"];
        $students[] = $s;
    }

    if ($editId > 0) {
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([":id" => $editId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $editing = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
            $editing->id = (int)$row["id"];
        }
    }
} catch (PDOException $ex) {
    $error = "Lỗi: " . $ex->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}

$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);
$formOpen = $showAdd || $editing !== null;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Quản lý sinh viên (PDO)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
<div class="page-wrap">
  <div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="page-title">DANH SÁCH SINH VIÊN</h1>
      <a href="?add=1" class="btn btn-success">+ Thêm sinh viên</a>
    </div>

    <?php if ($flash): ?>
      <div class="alert alert-<?= e($flash[0]) ?> alert-dismissible fade show" role="alert">
        <?= e($flash[1]) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
      </div>
    <?php endif; ?>

    <?php if ($formOpen): ?>
      <form method="post" class="form-panel">
        <h2 class="h6 mb-3"><?= $editing ? "Sửa sinh viên" : "Thêm sinh viên" ?></h2>
        <input type="hidden" name="action" value="<?= $editing ? "update" : "insert" ?>">
        <?php if ($editing): ?><input type="hidden" name="id" value="<?= $editing->id ?>"><?php endif; ?>
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label" for="studentcode">Mã SV</label>
            <input class="form-control" id="studentcode" name="studentcode" required
                   value="<?= e($editing->studentcode ?? "") ?>">
          </div>
          <div class="col-md-8">
            <label class="form-label" for="fullname">Họ tên</label>
            <input class="form-control" id="fullname" name="fullname" required
                   value="<?= e($editing->fullname ?? "") ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label" for="phone">Điện thoại</label>
            <input class="form-control" id="phone" name="phone" value="<?= e($editing->phone ?? "") ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label" for="gender">Giới tính</label>
            <select class="form-select" id="gender" name="gender" required>
              <?php foreach (["Nam", "Nữ"] as $g): ?>
                <option value="<?= $g ?>" <?= ($editing->gender ?? "Nam") === $g ? "selected" : "" ?>><?= $g ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="mt-3 d-flex gap-2">
          <button class="btn btn-primary" type="submit"><?= $editing ? "Lưu thay đổi" : "Thêm sinh viên" ?></button>
          <a class="btn btn-outline-secondary" href="test-pdo4.php">Hủy</a>
        </div>
      </form>
    <?php endif; ?>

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
            <tr><th>STT</th><th>Mã SV</th><th>Họ tên</th><th>Giới tính</th><th>Thao tác</th></tr>
          </thead>
          <tbody>
          <?php foreach ($students as $i => $s): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><?= e($s->studentCode) ?></td>
              <td><?= e($s->fullName) ?></td>
              <td><?= e($s->gender) ?></td>
              <td class="text-nowrap">
                <a class="btn btn-action btn-edit"
                   href="?edit=<?= $s->id ?><?= $keyword !== "" ? "&keyword=" . urlencode($keyword) : "" ?>">Sửa</a>
                <form method="post" class="d-inline"
                      onsubmit="return confirm('Xóa sinh viên <?= e($s->fullName) ?>?');">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= $s->id ?>">
                  <button class="btn btn-action btn-danger" type="submit">Xóa</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$students): ?>
            <tr><td colspan="5" class="empty-state">Chưa có sinh viên nào. Bấm “Thêm sinh viên” để tạo mới.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>