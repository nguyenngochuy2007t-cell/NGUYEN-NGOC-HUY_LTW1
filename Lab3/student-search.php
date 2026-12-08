<?php require __DIR__ . "/includes/header.php"; ?>

<?php
// Khởi tạo mảng tĩnh chứa 20 sinh viên
$studentData = [
    ["name" => "Nguyễn Văn A", "age" => 21, "gender" => "Nam", "class" => "CA2810", "email" => "nva@example.com"],
    ["name" => "Trần Thị B", "age" => 20, "gender" => "Nữ", "class" => "CE2810", "email" => "ttb@example.com"],
    ["name" => "Lê Văn C", "age" => 22, "gender" => "Nam", "class" => "CF2810", "email" => "lvc@example.com"],
    ["name" => "Phạm Thị D", "age" => 19, "gender" => "Nữ", "class" => "CA2810", "email" => "ptd@example.com"],
    ["name" => "Hoàng Văn E", "age" => 20, "gender" => "Nam", "class" => "CE2810", "email" => "hve@example.com"],
    ["name" => "Ngô Thị F", "age" => 21, "gender" => "Nữ", "class" => "CF2810", "email" => "ntf@example.com"],
    ["name" => "Đinh Văn G", "age" => 22, "gender" => "Nam", "class" => "CA2810", "email" => "dvg@example.com"],
    ["name" => "Vũ Thị H", "age" => 20, "gender" => "Nữ", "class" => "CE2810", "email" => "vth@example.com"],
    ["name" => "Lý Văn I", "age" => 19, "gender" => "Nam", "class" => "CF2810", "email" => "lvi@example.com"],
    ["name" => "Châu Thị K", "age" => 21, "gender" => "Nữ", "class" => "CA2810", "email" => "ctk@example.com"],
    ["name" => "Bùi Văn L", "age" => 22, "gender" => "Nam", "class" => "CE2810", "email" => "bvl@example.com"],
    ["name" => "Đỗ Thị M", "age" => 20, "gender" => "Nữ", "class" => "CF2810", "email" => "dtm@example.com"],
    ["name" => "Hồ Văn N", "age" => 21, "gender" => "Nam", "class" => "CA2810", "email" => "hvn@example.com"],
    ["name" => "Dương Thị O", "age" => 19, "gender" => "Nữ", "class" => "CE2810", "email" => "dto@example.com"],
    ["name" => "Tôn Văn P", "age" => 22, "gender" => "Nam", "class" => "CF2810", "email" => "tvp@example.com"],
    ["name" => "Lương Thị Q", "age" => 20, "gender" => "Nữ", "class" => "CA2810", "email" => "ltq@example.com"],
    ["name" => "Đào Văn R", "age" => 21, "gender" => "Nam", "class" => "CE2810", "email" => "dvr@example.com"],
    ["name" => "Tạ Thị S", "age" => 19, "gender" => "Nữ", "class" => "CF2810", "email" => "tts@example.com"],
    ["name" => "Phùng Văn T", "age" => 22, "gender" => "Nam", "class" => "CA2810", "email" => "pvt@example.com"],
    ["name" => "Mai Thị U", "age" => 20, "gender" => "Nữ", "class" => "CE2810", "email" => "mtu@example.com"]
];

// Biến lưu điều kiện tìm kiếm
$searchName = isset($_GET['search_name']) ? trim($_GET['search_name']) : '';
$searchGender = isset($_GET['search_gender']) ? $_GET['search_gender'] : '';
$searchClass = isset($_GET['search_class']) ? $_GET['search_class'] : '';

$results = [];

// Xử lý tìm kiếm khi có submit
if (isset($_GET['btn_search'])) {
    foreach ($studentData as $student) {
        $match = true;

        // Lọc theo tên (chứa từ khóa, không phân biệt hoa thường)
        if ($searchName !== '') {
            if (mb_stripos($student['name'], $searchName) === false) {
                $match = false;
            }
        }

        // Lọc theo giới tính
        if ($searchGender !== '') {
            if ($student['gender'] !== $searchGender) {
                $match = false;
            }
        }

        // Lọc theo lớp
        if ($searchClass !== '') {
            if ($student['class'] !== $searchClass) {
                $match = false;
            }
        }

        if ($match) {
            $results[] = $student;
        }
    }
} else {
    // Nếu chưa tìm kiếm, hiển thị toàn bộ
    $results = $studentData;
}
?>

<main class="container my-5">
    <!-- Form tìm kiếm -->
    <section class="mb-5 shadow p-4 mx-auto bg-light rounded" style="max-width: 800px;">
        <h2 class="mb-4 text-center text-primary">Tìm kiếm sinh viên</h2>
        <form action="student-search.php" method="get">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="search_name" class="form-label fw-bold">Họ và tên</label>
                    <input type="text" class="form-control" id="search_name" name="search_name" value="<?= htmlspecialchars($searchName) ?>" placeholder="Nhập tên cần tìm">
                </div>
                
                <div class="col-md-4">
                    <label class="form-label fw-bold d-block">Giới tính</label>
                    <div class="form-check form-check-inline mt-2">
                        <input class="form-check-input" type="radio" name="search_gender" id="gender_all" value="" <?= ($searchGender == '') ? 'checked' : '' ?>>
                        <label class="form-check-label" for="gender_all">Tất cả</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="search_gender" id="gender_male" value="Nam" <?= ($searchGender == 'Nam') ? 'checked' : '' ?>>
                        <label class="form-check-label" for="gender_male">Nam</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="search_gender" id="gender_female" value="Nữ" <?= ($searchGender == 'Nữ') ? 'checked' : '' ?>>
                        <label class="form-check-label" for="gender_female">Nữ</label>
                    </div>
                </div>

                <div class="col-md-4">
                    <label for="search_class" class="form-label fw-bold">Lớp</label>
                    <select id="search_class" name="search_class" class="form-select">
                        <option value="">-- Tất cả --</option>
                        <option value="C25A" <?= ($searchClass == 'C25A') ? 'selected' : '' ?>>Lớp CA2810</option>
                        <option value="C25E" <?= ($searchClass == 'C25E') ? 'selected' : '' ?>>Lớp CE2810</option>
                        <option value="C25F" <?= ($searchClass == 'C25F') ? 'selected' : '' ?>>Lớp CF2810</option>
                    </select>
                </div>
            </div>
            
            <div class="d-flex justify-content-center gap-3 mt-4">
                <button type="submit" name="btn_search" class="btn btn-primary px-4"><i class="bi bi-search"></i> Tìm kiếm</button>
                <a href="student-search.php" class="btn btn-secondary px-4">Làm lại</a>
            </div>
        </form>
    </section>

    <section>
        <h3 class="mb-3">Kết quả tìm kiếm</h3>
        <?php if (count($results) > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th width="50">STT</th>
                            <th>Họ và tên</th>
                            <th>Tuổi</th>
                            <th>Giới tính</th>
                            <th>Lớp</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $index => $sv): ?>
                            <tr>
                                <td class="text-center"><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($sv['name']) ?></td>
                                <td class="text-center"><?= $sv['age'] ?></td>
                                <td class="text-center"><?= $sv['gender'] ?></td>
                                <td class="text-center"><?= $sv['class'] ?></td>
                                <td><?= htmlspecialchars($sv['email']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning text-center fw-bold" role="alert">
                Không tìm thấy sinh viên phù hợp.
            </div>
        <?php endif; ?>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>