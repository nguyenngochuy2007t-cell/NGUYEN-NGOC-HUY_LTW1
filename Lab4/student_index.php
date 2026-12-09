<?php
require_once __DIR__ . "/dao/StudentDAO.php";

$pageTitle = "Danh sách sinh viên";

$studentDAO = new StudentDAO();
$students = $studentDAO->getAll();

// Thông báo sau khi thêm/sửa/xóa thành công
$flashMessages = [
    'added'   => 'Thêm sinh viên thành công.',
    'updated' => 'Cập nhật sinh viên thành công.',
    'deleted' => 'Xóa sinh viên thành công.',
];
$msg = $_GET['msg'] ?? '';
$flash = (is_string($msg) && isset($flashMessages[$msg])) ? $flashMessages[$msg] : '';

require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <section class="mb-5">
        <?php if ($flash !== ''): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($flash) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between mb-3">
            <h4>Danh sách sinh viên</h4>
            <a href="student_add.php" class="btn btn-primary">Thêm sinh viên</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>STT</th>
                        <th>Mã SV</th>
                        <th>Họ và tên</th>
                        <th>Điện thoại</th>
                        <th>Giới tính</th>
                        <th width="230">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($students) === 0): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Chưa có sinh viên nào.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($students as $key => $student): ?>
                        <tr>
                            <td><?= $key + 1 ?></td>
                            <td><?= htmlspecialchars($student->studentCode) ?></td>
                            <td><?= htmlspecialchars($student->fullName) ?></td>
                            <td><?= htmlspecialchars($student->phone ?? '') ?></td>
                            <td><?= htmlspecialchars($student->gender) ?></td>
                            <td>
                                <a href="student_detail.php?id=<?= $student->id ?>" class="btn btn-info btn-sm">Chi tiết</a>
                                <a href="student_edit.php?id=<?= $student->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <!-- Xóa bằng POST, xác nhận bằng confirm() (assets/script.js) -->
                                <form action="student_delete.php" method="post" class="d-inline js-confirm-delete" data-name="<?= htmlspecialchars($student->fullName) ?>">
                                    <input type="hidden" name="id" value="<?= $student->id ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>