<?php
$serverName = "localhost";
$database = "nguyenngochuy_mydb1";
$username = "sa";
$password = "123456";

$statusMsg = "";
$isSuccess = false;
$drivers = PDO::getAvailableDrivers();

try {
    $dsn = "sqlsrv:Server=$serverName;Database=$database;TrustServerCertificate=true";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $isSuccess = true;
    $statusMsg = "Kết nối SQL Server thành công!";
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
    <title>Test PDO 5 - SQL Server</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5" style="max-width: 650px;">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Test PDO 5: Kết nối Microsoft SQL Server</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-<?= $isSuccess ? 'success' : 'danger' ?>">
                    <strong>Trạng thái:</strong> <?= htmlspecialchars($statusMsg) ?>
                </div>
                <p class="mb-0 text-muted">
                    <strong>Các PDO Driver đang bật trên XAMPP:</strong> 
                    <?= implode(", ", $drivers) ?>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
