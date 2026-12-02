<?php require "includes/header.php"; ?>

<main class="container my-5">
    <section class="mb-5 shadow p-3 mx-auto" style="max-width: 600px;">
        <h2 class="mb-4 text-center">Thông tin cá nhân nâng cao (POST & Validation)</h2>
        <form action="form-post-validation-more.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="fullname" class="form-label">Họ tên</label>
                <input type="text" class="form-control" id="fullname" placeholder="Họ tên" name="fullname">
            </div>
            
            <div class="mb-3">
                <label for="birthyear" class="form-label">Tuổi</label>
                <input type="number" class="form-control" id="birthyear" placeholder="Tuổi" name="birthyear">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="text" class="form-control" id="email" placeholder="example@email.com" name="email">
            </div>

            <div class="mb-3">
                <label for="dob" class="form-label">Ngày sinh</label>
                <input type="date" class="form-control" id="dob" name="dob">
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

            <div class="mb-3">
                <label class="form-label d-block">Sở thích: </label>
                <div class="form-check form-check-inline">
                    <input type="checkbox" class="form-check-input" id="hobby1" name="hobbies[]" value="Đọc sách">
                    <label class="form-check-label" for="hobby1">Đọc sách</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="checkbox" class="form-check-input" id="hobby2" name="hobbies[]" value="Chơi thể thao">
                    <label class="form-check-label" for="hobby2">Chơi thể thao</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="checkbox" class="form-check-input" id="hobby3" name="hobbies[]" value="Nghe nhạc">
                    <label class="form-check-label" for="hobby3">Nghe nhạc</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="checkbox" class="form-check-input" id="hobby4" name="hobbies[]" value="Du lịch">
                    <label class="form-check-label" for="hobby4">Du lịch</label>
                </div>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Địa chỉ</label>
                <textarea class="form-control" id="address" name="address" rows="3" placeholder="Nhập địa chỉ"></textarea>
            </div>

            <div class="mb-3">
                <label for="avatar" class="form-label">Ảnh đại diện</label>
                <input class="form-control" type="file" id="avatar" name="avatar">
                <div class="form-text">Định dạng hỗ trợ: jpg, jpeg, png, gif, webp. Tối đa 200KB.</div>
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
        $email = $_POST['email'] ?? '';
        $dob = $_POST['dob'] ?? '';
        $gender = $_POST['gender'] ?? '';
        $mclass = $_POST['mclass'] ?? '';
        $hobbies = $_POST['hobbies'] ?? [];
        $address = $_POST['address'] ?? '';

        // Validation Họ tên
        if (empty(trim($fullname))) {
            $errors[] = "Họ và tên không được để trống.";
        } elseif (mb_strlen(trim($fullname)) < 5) {
            $errors[] = "Họ và tên phải có ít nhất 05 ký tự.";
        }

        // Validation Tuổi
        if (empty(trim($birthyear))) {
            $errors[] = "Tuổi không được để trống.";
        } elseif (!is_numeric($birthyear) || $birthyear < 18 || $birthyear > 60) {
            $errors[] = "Tuổi phải là số và nằm trong khoảng từ 18 đến 60.";
        }

        // Validation Email
        if (empty(trim($email))) {
            $errors[] = "Email không được để trống.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Email không đúng định dạng hợp lệ.";
        }

        // Validation Ngày sinh
        if (empty(trim($dob))) {
            $errors[] = "Ngày sinh không được để trống.";
        }

        // Validation Giới tính
        if (empty($gender)) {
            $errors[] = "Giới tính bắt buộc chọn.";
        }

        // Validation Lớp
        if (empty($mclass)) {
            $errors[] = "Lớp bắt buộc chọn.";
        }

        // Validation Sở thích
        if (empty($hobbies) || count($hobbies) == 0) {
            $errors[] = "Phải chọn ít nhất một sở thích.";
        }

        // Validation Địa chỉ
        if (empty(trim($address))) {
            $errors[] = "Địa chỉ không được để trống.";
        }

        // Validation File Upload (Avatar)
        if (empty($_FILES['avatar']['name'])) {
            $errors[] = "Ảnh đại diện bắt buộc chọn.";
        } else {
            $fileName = $_FILES['avatar']['name'];
            $fileSize = $_FILES['avatar']['size'];
            $fileError = $_FILES['avatar']['error'];
            
            if ($fileError === 0) {
                // Kiểm tra đuôi file
                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                
                if (!in_array($fileExt, $allowed)) {
                    $errors[] = "Chỉ chấp nhận các định dạng ảnh: jpg, jpeg, png, gif, webp.";
                }
                
                // Kiểm tra dung lượng (200KB = 200 * 1024 bytes = 204800 bytes)
                if ($fileSize > 204800) {
                    $errors[] = "Kích thước ảnh không được vượt quá 200KB.";
                }
            } else {
                $errors[] = "Đã có lỗi xảy ra trong quá trình upload ảnh.";
            }
        }

        // Hiển thị kết quả
        if (count($errors) > 0) {
    ?>
            <div class="alert alert-danger mx-auto" style="max-width: 600px;">
                <h5 class="alert-heading">Đã xảy ra lỗi:</h5>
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
            $hobbiesText = implode(", ", $hobbies);
    ?>
            <div class="card mt-4 mx-auto" style="max-width: 600px;">
                <div class="card-header bg-success text-white">
                    Thông tin đã nhập thành công
                </div>
                <div class="card-body">
                    <table class="table table-bordered mb-0">
                        <tr><th width="35%">Họ và tên</th><td><?= htmlspecialchars($fullname) ?></td></tr>
                        <tr><th>Tuổi</th><td><?= htmlspecialchars($birthyear) ?></td></tr>
                        <tr><th>Email</th><td><?= htmlspecialchars($email) ?></td></tr>
                        <tr><th>Ngày sinh</th><td><?= htmlspecialchars($dob) ?></td></tr>
                        <tr><th>Giới tính</th><td><?= htmlspecialchars($genderText) ?></td></tr>
                        <tr><th>Lớp</th><td><?= htmlspecialchars($mclass) ?></td></tr>
                        <tr><th>Sở thích</th><td><?= htmlspecialchars($hobbiesText) ?></td></tr>
                        <tr><th>Địa chỉ</th><td><?= nl2br(htmlspecialchars($address)) ?></td></tr>
                        <tr><th>Tên file ảnh</th><td><?= htmlspecialchars($_FILES['avatar']['name']) ?></td></tr>
                    </table>
                </div>
            </div>
    <?php
        }
    }
    ?>
</main>

<?php require "includes/footer.php"; ?>