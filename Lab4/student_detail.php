<?php
require_once "dao/StudentDAO.php";

$studentDAO = new StudentDAO();

if (!isset($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = (int)$_GET["id"];
$student = $studentDAO->getById($id);

require_once "includes/header.php";
?>

<main class="container my-5">
    <section class="mb-5 shadow p-4 mx-auto bg-light rounded" style="max-width: 600px;">
        <?php if ($student == null) { ?>
            <div class="alert alert-warning text-center">
                Không tìm thấy thông tin sinh viên!
            </div>
        <?php } else { ?>
            <h2 class="mb-4 text-center text-primary">Chi tiết sinh viên</h2>
            <table class="table table-bordered table-striped">
                <tr>
                    <th width="30%">Mã sinh viên</th>
                    <td><?= htmlspecialchars($student->studentCode) ?></td>
                </tr>
                <tr>
                    <th>Họ và tên</th>
                    <td><?= htmlspecialchars($student->fullName) ?></td>
                </tr>
                <tr>
                    <th>Số điện thoại</th>
                    <td><?= htmlspecialchars($student->phone ?? '') ?></td>
                </tr>
                <tr>
                    <th>Giới tính</th>
                    <td><?= htmlspecialchars($student->gender) ?></td>
                </tr>
            </table>
        <?php } ?>
        <div class="text-center mt-4">
            <a href="student_index.php" class="btn btn-secondary px-4">Quay lại</a>
        </div>
    </section>
</main>

<?php require_once "includes/footer.php"; ?>