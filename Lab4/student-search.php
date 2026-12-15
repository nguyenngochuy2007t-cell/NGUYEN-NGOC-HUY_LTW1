<?php
require "includes/header.php";

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "nguyenngochuy_mydb1";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// 1. Lấy danh sách tên cột thực tế trong bảng students để tránh lỗi SQL
$columns = [];
$colRes = $conn->query("SHOW COLUMNS FROM students");
while ($col = $colRes->fetch_assoc()) {
    $columns[] = $col['Field'];
}

// Xác định chính xác tên các cột đang có trong DB
$codeCol   = in_array('studentcode', $columns) ? 'studentcode' : (in_array('student_code', $columns) ? 'student_code' : (in_array('masv', $columns) ? 'masv' : $columns[1]));
$nameCol   = in_array('fullname', $columns) ? 'fullname' : (in_array('name', $columns) ? 'name' : 'hoten');
$phoneCol  = in_array('phone', $columns) ? 'phone' : 'sdt';
$genderCol = in_array('gender', $columns) ? 'gender' : (in_array('sex', $columns) ? 'sex' : 'gioitinh');

// 2. Lấy tên file hiện tại tự động (tránh lỗi 404 do nhầm dấu - và _)
$currentPage = htmlspecialchars(basename($_SERVER['PHP_SELF']));

$keyword = trim($_GET['keyword'] ?? '');
$students = [];

if ($keyword !== '') {
    // Chỉ tìm kiếm trên các cột chắc chắn tồn tại
    $searchFields = [];
    if (in_array($codeCol, $columns))  $searchFields[] = "$codeCol LIKE ?";
    if (in_array($nameCol, $columns))  $searchFields[] = "$nameCol LIKE ?";
    if (in_array($phoneCol, $columns)) $searchFields[] = "$phoneCol LIKE ?";

    $sql = "SELECT * FROM students WHERE " . implode(" OR ", $searchFields) . " ORDER BY id DESC";
    $stmt = $conn->prepare($sql);

    $types = str_repeat("s", count($searchFields));
    $params = array_fill(0, count($searchFields), "%" . $keyword . "%");
    $stmt->bind_param($types, ...$params);
} else {
    $sql = "SELECT * FROM students ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
}

$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}
$stmt->close();
$conn->close();
?>

<main class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Tìm kiếm sinh viên</h2>
        <a href="student_index.php" class="btn btn-secondary">Quay lại danh sách</a>
    </div>

    <!-- Form tìm kiếm: tự động submit về chính trang hiện tại -->
    <form action="<?= $currentPage ?>" method="get" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="keyword" class="form-control" 
                   placeholder="Nhập mã SV, họ tên hoặc số điện thoại..." 
                   value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
            <a href="<?= $currentPage ?>" class="btn btn-outline-secondary">Làm mới</a>
        </div>
    </form>

    <!-- Bảng kết quả -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th class="text-center">STT</th>
                    <th>Mã SV</th>
                    <th>Họ và tên</th>
                    <th>Điện thoại</th>
                    <th>Giới tính</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($students) > 0): ?>
                    <?php foreach ($students as $index => $sv): ?>
                        <tr>
                            <td class="text-center"><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($sv[$codeCol] ?? '') ?></td>
                            <td><?= htmlspecialchars($sv[$nameCol] ?? '') ?></td>
                            <td><?= htmlspecialchars($sv[$phoneCol] ?? '') ?></td>
                            <td>
                                <?php 
                                $gt = $sv[$genderCol] ?? '';
                                echo ($gt == 1 || strtolower((string)$gt) === 'nam') ? 'Nam' : 'Nữ';
                                ?>
                            </td>
                            <td>
                                <a href="student_detail.php?id=<?= $sv['id'] ?>" class="btn btn-info btn-sm text-white">Chi tiết</a>
                                <a href="student_edit.php?id=<?= $sv['id'] ?>" class="btn btn-warning btn-sm text-white">Sửa</a>
                                <a href="student_delete.php?id=<?= $sv['id'] ?>" class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa sinh viên này?');">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-danger py-3">
                            Không tìm thấy sinh viên nào phù hợp với từ khóa "<strong><?= htmlspecialchars($keyword) ?></strong>".
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php require "includes/footer.php"; ?>
