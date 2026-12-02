<?php require "includes/header.php"; ?>

<main class="container my-5">
    <section class="mb-5 shadow p-3 mx-auto" style="max-width: 500px;">
        <h2 class="mb-4 text-center">Thông tin (POST)</h2>
        <form action="form-post.php" method="post">
            <div class="mb-3">
                <label for="fullname" class="form-label">Họ tên</label>
                <input type="text" class="form-control" id="fullname" placeholder="Họ tên" name="fullname">
            </div>
            <div class="mb-3">
                <label for="birthyear" class="form-label">Tuổi</label>
                <input type="number" class="form-control" id="birthyear" placeholder="Tuổi" name="birthyear">
            </div>
            
            <div class="mb-3">
                <label class="form-label d-block">Giới tính: </label>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="gender1" name="gender" value="1">
                    <label class="form-check-label" for="gender1">Nam</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="gender2" name="gender" value="2">
                    <label class="form-check-label" for="gender2">Nữ</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="gender3" name="gender" value="3">
                    <label class="form-check-label" for="gender3">Khác</label>
                </div>
            </div>

            <div class="mb-3">
                <label for="mclass" class="form-label">Lớp</label>
                <select name="mclass" id="mclass" class="form-control">
                    <option value="">-- Chọn lớp --</option>
                    <option value="C25A">Lớp CA2810</option>
                    <option value="C25E">Lớp CE2810</option>
                    <option value="C25F">Lớp CF2810</option>
                </select>
            </div>
            
            <div class="d-flex justify-content-center gap-3">
                <button type="submit" class="btn btn-primary">Gửi</button>
                <button type="reset" class="btn btn-secondary">Làm lại</button>
            </div>
        </form>
    </section>

    <?php
    $errors = [];
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $fullname = $_POST['fullname'] ?? '';
        $birthyear = $_POST['birthyear'] ?? '';
        $gender = $_POST['gender'] ?? '';
        $mclass = $_POST['mclass'] ?? '';

        // Validation
        if (empty(trim($fullname))) {
            $errors[] = "Họ và tên không được để trống.";
        } elseif (mb_strlen(trim($fullname)) < 5) {
            $errors[] = "Họ và tên phải có ít nhất 05 ký tự.";
        }

        if (empty(trim($birthyear))) {
            $errors[] = "Tuổi không được để trống.";
        } elseif (!is_numeric($birthyear) || $birthyear < 18 || $birthyear > 60) {
            $errors[] = "Tuổi phải là số và nằm trong khoảng từ 18 đến 60.";
        }

        if (empty($gender)) {
            $errors[] = "Giới tính bắt buộc chọn.";
        }

        if (empty($mclass)) {
            $errors[] = "Lớp bắt buộc chọn.";
        }

        if (count($errors) > 0) {
    ?>
            <div class="alert alert-danger mx-auto" style="max-width: 500px;">
                <ul class="mb-0">
                    <?php
                    foreach ($errors as $error) {
                        echo "<li>" . htmlspecialchars($error) . "</li>";
                    }
                    ?>
                </ul>
            </div>
    <?php
        } else {
            $genderText = ($gender == "1") ? "Nam" : (($gender == "2") ? "Nữ" : "Khác");
    ?>
            <div class="card mt-4 mx-auto" style="max-width: 500px;">
                <div class="card-header bg-success text-white">
                    Thông tin đã nhập thành công
                </div>
                <div class="card-body">
                    <table class="table table-bordered mb-0">
                        <tr>
                            <th width="30%">Họ và tên</th>
                            <td><?= htmlspecialchars($fullname) ?></td>
                        </tr>
                        <tr>
                            <th>Tuổi</th>
                            <td><?= htmlspecialchars($birthyear) ?></td>
                        </tr>
                        <tr>
                            <th>Giới tính</th>
                            <td><?= htmlspecialchars($genderText) ?></td>
                        </tr>
                        <tr>
                            <th>Lớp</th>
                            <td><?= htmlspecialchars($mclass) ?></td>
                        </tr>
                    </table>
                </div>
            </div>
    <?php
        }
    }
    ?>
</main>

<?php require "includes/footer.php"; ?>