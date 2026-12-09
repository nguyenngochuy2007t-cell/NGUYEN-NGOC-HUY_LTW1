<?php
require_once "dao/StudentDAO.php";
require_once "models/Student.php";

$studentDAO = new StudentDAO();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentCode = $_POST["studentCode"] ?? '';
    $fullName = $_POST["fullName"] ?? '';
    $phone = $_POST["phone"] ?? '';
    $gender = $_POST["gender"] ?? '';

    // Validation
    if (empty(trim($studentCode)) || empty(trim($fullName)) || empty($gender)) {
        $message = "Mã sinh viên, Họ tên và Giới tính không được để trống!";
    } elseif (!empty(trim($phone)) && !preg_match("/^[0-9]{10}$/", trim($phone))) {
        $message = "Số điện thoại phải đúng định dạng (10 chữ số)!";
    } else {
        $student = new Student($studentCode, $fullName, $phone, $gender);
        
        if ($studentDAO->insert($student)) {
            header("Location: student_index.php");
            exit;
        } else {
            $message = "Thêm sinh viên thất bại! Mã sinh viên có thể đã tồn tại.";
        }
    }
}

require_once "includes/header.php";
?>

<div class="container mt-5">
    <div class="shadow p-4 mx-auto bg-light rounded" style="max-width: 500px;">
        <h2 class="text-center text-primary mb-4">Thêm sinh viên</h2>
        
        <?php if (!empty($message)) { ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php } ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label fw-bold">Mã sinh viên</label>
                <input type="text" name="studentCode" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Họ và tên</label>
                <input type="text" name="fullName" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Số điện thoại</label>
                <input type="text" name="phone" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold d-block">Giới tính</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" value="Nam" id="genderNam" checked>
                    <label class="form-check-label" for="genderNam">Nam</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" value="Nữ" id="genderNu">
                    <label class="form-check-label" for="genderNu">Nữ</label>
                </div>
            </div>
            <div class="d-flex justify-content-center gap-3 mt-4">
                <button type="submit" class="btn btn-primary px-4">Lưu</button>
                <a href="student_index.php" class="btn btn-secondary px-4">Quay lại</a>
            </div>
        </form>
    </div>
</div>

<?php require_once "includes/footer.php"; ?>