<?php require "includes/header.php"; ?>

<main class="container my-5">
    <section class="mb-5 shadow p-3 mx-auto" style="max-width: 500px;">
        <h2 class="mb-4 text-center">Thông tin sinh viên (POST)</h2>
        <form action="form-post.php" method="post">
            <div class="mb-3">
                <label for="student_code" class="form-label">Mã sinh viên</label>
                <input type="text" class="form-control" id="student_code" placeholder="VD: SV001" name="student_code" required>
            </div>
            <div class="mb-3">
                <label for="fullname" class="form-label">Họ và tên</label>
                <input type="text" class="form-control" id="fullname" placeholder="Nhập họ tên" name="fullname" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Điện thoại</label>
                <input type="text" class="form-control" id="phone" placeholder="Nhập số điện thoại" name="phone" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label d-block">Giới tính:</label>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="gender1" name="gender" value="1" checked>
                    <label class="form-check-label" for="gender1">Nam</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="gender2" name="gender" value="0">
                    <label class="form-check-label" for="gender2">Nữ</label>
                </div>

                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="gender1" name="gender" value="1" checked>
                    <label class="form-check-label" for="gender1">Khác</label>
                </div>
            </div>

            <div class="mb-3">
                <label for="class_name" class="form-label">Lớp</label>
                <select name="class_name" id="class_name" class="form-control">
                    <option value="C25A">Lớp CCQ2511C</option>
                    <option value="C25E">Lớp CCQ2411A/option>
                    <option value="C25F">Lớp CCQ2511D</option>
                </select>
            </div>
            
            <div class="d-flex justify-content-center gap-3">
                <button type="submit" class="btn btn-primary">Gửi</button>
                <button type="reset" class="btn btn-secondary">Làm lại</button>
            </div>
        </form>
    </section>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_code'])) {
        $student_code = $_POST['student_code'];
        $fullname = $_POST['fullname'];
        $phone = $_POST['phone'];
        $gender = $_POST['gender'] ?? '1';
        $class_name = $_POST['class_name'];

        $genderText = ($gender == "1") ? "Nam" : "Nữ";
    ?>
        <div class="card mt-4 mx-auto" style="max-width: 500px;">
            <div class="card-header bg-primary text-white">
                Thông tin đã nhập (POST)
            </div>
            <div class="card-body">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th width="35%">Mã sinh viên</th>
                        <td><?= htmlspecialchars($student_code) ?></td>
                    </tr>
                    <tr>
                        <th>Họ và tên</th>
                        <td><?= htmlspecialchars($fullname) ?></td>
                    </tr>
                    <tr>
                        <th>Điện thoại</th>
                        <td><?= htmlspecialchars($phone) ?></td>
                    </tr>
                    <tr>
                        <th>Giới tính</th>
                        <td><?= htmlspecialchars($genderText) ?></td>
                    </tr>
                    <tr>
                        <th>Lớp</th>
                        <td><?= htmlspecialchars($class_name) ?></td>
                    </tr>
                </table>
            </div>
        </div>
    <?php
    }
    ?>
</main>

<?php require "includes/footer.php"; ?>
