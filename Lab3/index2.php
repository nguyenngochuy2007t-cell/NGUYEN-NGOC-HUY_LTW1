<?php
require "includes/header.php";
require_once "classes/Student.php";

$students = [
    new Student("SV001", "Nguyễn Văn A", "Nam", 2005, 8.5, 9.0, 7.5),
    new Student("SV002", "Trần Thị B", "Nữ", 2004, 9.0, 8.0, 9.5),
    new Student("SV003", "Lê Văn C", "Nam", 2005, 7.5, 8.0, 8.5),
    new Student("SV004", "Phạm Thị D", "Nữ", 2006, 6.5, 7.5, 8.0),
    new Student("SV005", "Hoàng Văn E", "Nam", 2005, 8.0, 8.5, 9.0),
    new Student("SV006", "Ngô Thị F", "Nữ", 2005, 9.5, 9.0, 9.5),
    new Student("SV007", "Đinh Văn G", "Nam", 2004, 5.0, 6.0, 5.5),
    new Student("SV008", "Vũ Thị H", "Nữ", 2006, 7.0, 7.5, 6.5),
    new Student("SV009", "Lý Văn I", "Nam", 2005, 4.5, 5.0, 4.0),
    new Student("SV010", "Châu Thị K", "Nữ", 2004, 8.5, 8.5, 9.0),
    new Student("SV011", "Bùi Văn L", "Nam", 2005, 6.0, 6.5, 7.0),
    new Student("SV012", "Đỗ Thị M", "Nữ", 2006, 9.0, 9.5, 9.0),
    new Student("SV013", "Hồ Văn N", "Nam", 2005, 5.5, 5.0, 6.0),
    new Student("SV014", "Dương Thị O", "Nữ", 2004, 7.5, 8.0, 7.5),
    new Student("SV015", "Tôn Văn P", "Nam", 2005, 8.0, 7.0, 7.5),
    new Student("SV016", "Lương Thị Q", "Nữ", 2006, 9.5, 9.5, 9.5),
    new Student("SV017", "Đào Văn R", "Nam", 2005, 4.0, 4.5, 5.0),
    new Student("SV018", "Tạ Thị S", "Nữ", 2004, 6.5, 7.0, 6.5),
    new Student("SV019", "Phùng Văn T", "Nam", 2005, 8.5, 8.0, 8.5),
    new Student("SV020", "Mai Thị U", "Nữ", 2006, 9.0, 9.0, 9.5)
];

// Các hàm thống kê dữ liệu
function countStudents($students) {
    return count($students);
}

function countMaleStudents($students) {
    $count = 0;
    foreach ($students as $student) {
        if ($student->gender == "Nam") $count++;
    }
    return $count;
}

function countFemaleStudents($students) {
    $count = 0;
    foreach ($students as $student) {
        if ($student->gender == "Nữ") $count++;
    }
    return $count;
}

function countScholarshipStudents($students) {
    $count = 0;
    foreach ($students as $student) {
        if ($student->getScholarship() == "Có") $count++;
    }
    return $count;
}

function countExcellentStudents($students) {
    $count = 0;
    foreach ($students as $student) {
        if ($student->getRank() == "Xuất sắc") $count++;
    }
    return $count;
}

function getAverageScore($students) {
    if (count($students) == 0) return 0;
    $total = 0;
    foreach ($students as $student) {
        $total += $student->getAverage();
    }
    return $total / count($students);
}

function getHighestAverage($students) {
    if (count($students) == 0) return 0;
    $max = 0;
    foreach ($students as $student) {
        if ($student->getAverage() > $max) $max = $student->getAverage();
    }
    return $max;
}

function getLowestAverage($students) {
    if (count($students) == 0) return 0;
    $min = 10;
    foreach ($students as $student) {
        if ($student->getAverage() < $min) $min = $student->getAverage();
    }
    return $min;
}
?>

<!-- main -->
<main class="container my-5">
    
    <!-- Dashboard Thống kê -->
    <h3 class="mb-4">Dashboard Thống Kê Sinh Viên</h3>
    <div class="row g-3 mb-5">
        <div class="col-md-3">
            <div class="card bg-primary text-white h-100 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Tổng số SV</h5>
                    <p class="card-text fs-3 mb-0"><?php echo countStudents($students); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white h-100 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Nam / Nữ</h5>
                    <p class="card-text fs-3 mb-0">
                        <?php echo countMaleStudents($students); ?> / <?php echo countFemaleStudents($students); ?>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white h-100 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Học bổng / Xuất sắc</h5>
                    <p class="card-text fs-3 mb-0">
                        <?php echo countScholarshipStudents($students); ?> / <?php echo countExcellentStudents($students); ?>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white h-100 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Điểm TB (Lớp/Max/Min)</h5>
                    <p class="card-text fs-5 mt-2 mb-0">
                        <?php echo number_format(getAverageScore($students), 2); ?> / 
                        <?php echo number_format(getHighestAverage($students), 2); ?> / 
                        <?php echo number_format(getLowestAverage($students), 2); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bảng danh sách sinh viên -->
    <section class="mb-5">
        <h3 class="mb-3">Danh sách sinh viên</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Mã SV</th>
                        <th>Họ tên</th>
                        <th>Giới tính</th>
                        <th class='text-center'>Năm sinh</th>
                        <th class='text-center'>Tuổi</th>
                        <th class='text-center'>HTML</th>
                        <th class='text-center'>CSS</th>
                        <th class='text-center'>PHP</th>
                        <th class='text-center'>Tổng điểm</th>
                        <th class='text-center'>Điểm TB</th>
                        <th>Xếp loại</th>
                        <th class='text-center'>Học bổng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($students as $student) {
                        $student->showInfo();
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require "includes/footer.php"; ?>