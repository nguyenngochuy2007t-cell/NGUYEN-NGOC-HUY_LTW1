<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thực hành PHP (Lab 3 & 4)</title>
    <!-- bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <!-- header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Lap PHP</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Sản phẩm (Lab 3)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index2.php">Danh sách SV (Lab 3)</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Thực hành Form (Lab 4)
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="form-get.php">Form GET</a></li>
                            <li><a class="dropdown-item" href="form-post.php">Form POST</a></li>
                            <li><a class="dropdown-item" href="form-post-validation-more.php">Form Upload & Validation</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="student-search.php">Tìm kiếm Sinh viên</a></li>
                        </ul>
                    </li>
                </ul>
                <form class="d-flex" action="student-search.php" method="get">
                    <input class="form-control me-2" type="search" placeholder="Nhập tên sinh viên..." name="search_name" aria-label="Search">
                    <button class="btn btn-outline-success" type="submit" name="btn_search">Tìm</button>
                </form>
            </div>
        </div>
    </nav>