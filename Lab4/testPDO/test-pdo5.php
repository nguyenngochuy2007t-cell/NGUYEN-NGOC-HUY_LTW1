<?php
// Cần bật extension=pdo_sqlsrv trong php.ini (Microsoft Drivers for PHP for SQL Server)
$server   = 'localhost\SQLEXPRESS';   // hoặc 'localhost,1433'
$database = 'student_db';
$username = 'sa';
$password = 'your_password';

$statusMsg = "";
$isSuccess = false;
$conn = null;

try {
    if (!in_array("sqlsrv", PDO::getAvailableDrivers(), true)) {
        throw new PDOException("Chưa cài hoặc chưa bật extension=pdo_sqlsrv trong php.ini.");
    }

    $dsn  = "sqlsrv:Server=$server;Database=$database;TrustServerCertificate=true";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $isSuccess = true;
    $statusMsg = "Kết nối SQL Server thành công";
} catch (PDOException $e) {
    $statusMsg = "Kết nối thất bại: " . $e->getMessage();
} finally {
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Test PDO 5 - SQL Server</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5" style="max-width: 800px;">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Test PDO 5: Kết nối SQL Server</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-<?= $isSuccess ? 'success' : 'danger' ?>">
                    <strong>Trạng thái:</strong> <?= htmlspecialchars($statusMsg) ?>
                </div>

                <h6 class="mt-4 mb-3">So sánh chuỗi kết nối DSN</h6>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-dark">
                            <tr><th>CSDL</th><th>DSN</th><th>Username / Password</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>MySQL</td>
                                <td><code>mysql:host=localhost;port=3306;dbname=...;charset=utf8mb4</code></td>
                                <td>Có</td>
                            </tr>
                            <tr>
                                <td>SQLite</td>
                                <td><code>sqlite:/duong/dan/student_db.sqlite</code></td>
                                <td>Không cần</td>
                            </tr>
                            <tr>
                                <td>SQL Server</td>
                                <td><code>sqlsrv:Server=localhost\SQLEXPRESS;Database=...</code></td>
                                <td>Có (hoặc Windows Authentication)</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>