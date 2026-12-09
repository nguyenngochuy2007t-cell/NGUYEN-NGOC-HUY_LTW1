<?php
require_once "dao/StudentDAO.php";
require_once "models/Student.php";

$studentDAO = new StudentDAO();
$message = "";

if (!isset($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = (int)$_GET["id"];
$student = $studentDAO->getById($id);

if (!$student) {
    header("Location: student_index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentCode = $_POST["studentCode"] ?? '';
    $fullName = $_POST["fullName"] ?? '';
    $phone = $_POST["phone"] ?? '';
    $gender = $_POST["gender"] ?? '';

    if (empty(trim($studentCode)) || empty(trim($fullName)) || empty($gender)) {
        $message = "Mã sinh viên, Họ tên và Giới tính không được để trống!";
    } elseif (!empty(trim($phone)) && !preg_match("/^[0-9]{10}$/", trim($phone))) {
        $message = "Số điện thoại phải đúng định dạng (10 chữ số)!";
    } else {
        $updatedStudent = new Student($studentCode, $fullName, $phone, $gender);
        $updatedStudent->id = $id;
        
        if ($studentDAO->update($updatedStudent)) {
            header("Location: student_index.php");
            exit;
        } else {
            $message = "Cập nhật thông tin sinh viên thất bại!";
        }
    }
}

require_once "includes/header.php";
?>

<div class="container mt-5">
    <div class="shadow p-4 mx-auto bg-light rounded" style="max-width: 500px;">
        <h2 class="text-center text-warning mb-4">Cập nhật sinh viên</h2>
        
        <?php if (!empty($message)) { ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php } ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label fw-bold">Mã sinh viên</label>
                <input type="text" name="studentCode" class="form-control" value="<?= htmlspecialchars($student->studentCode) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Họ và tên</label>
                <input type="text" name="fullName" class="form-control" value="<?= htmlspecialchars($student->fullName) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Số điện thoại</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($student->phone ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold d-block">Giới tính</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" value="Nam" id="genderNam" <?= ($student->gender == 'Nam') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="genderNam">Nam</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" value="Nữ" id="genderNu" <?= ($student->gender == 'Nữ') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="genderNu">Nữ</label>
                </div>
            </div>
            <div class="d-flex justify-content-center gap-3 mt-4">
                <button type="submit" class="btn btn-warning px-4 text-white fw-bold">Lưu cập nhật</button>
                <a href="student_index.php" class="btn btn-secondary px-4">Quay lại</a>
            </div>
        </form>
    </div>
</div>

<?php require_once "includes/footer.php"; ?>