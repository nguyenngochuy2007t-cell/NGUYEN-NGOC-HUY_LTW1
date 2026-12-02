<?php
require __DIR__ . "/includes/header.php";
require __DIR__ . "/functions/comom.php";

$products_C1 = [
    ["id" => "LT001", "proname" => "Dell Inspiron 15", "quantity" => 10, "price" => 16500000],
    ["id" => "LT002", "proname" => "HP Pavilion 14", "quantity" => 8, "price" => 17200000],
    ["id" => "LT003", "proname" => "Asus VivoBook 15", "quantity" => 12, "price" => 15500000],
    ["id" => "LT004", "proname" => "Acer Nitro 5", "quantity" => 5, "price" => 21000000],
    ["id" => "LT005", "proname" => "Lenovo IdeaPad 3", "quantity" => 15, "price" => 14000000],
];

$products_C2 = [
    ["id" => "PK001", "proname" => "Chuột Logitech M331", "quantity" => 30, "price" => 320000],
    ["id" => "PK002", "proname" => "Bàn phím DareU EK87", "quantity" => 20, "price" => 690000],
    ["id" => "PK003", "proname" => "Tai nghe Sony MDR", "quantity" => 15, "price" => 850000],
    ["id" => "PK004", "proname" => "Lót chuột Gaming", "quantity" => 50, "price" => 50000],
    ["id" => "PK005", "proname" => "Balo Laptop Targus", "quantity" => 25, "price" => 450000],
    ["id" => "PK006", "proname" => "Đế tản nhiệt CoolerMaster", "quantity" => 10, "price" => 300000],
];
?>

<!-- main -->
<main class="container my-5">
    <section class="mb-5">
        <?php showProductTable($products_C1, "Danh sách Loại C1"); ?>
    </section>

    <section class="mb-5">
        <?php showProductTable($products_C2, "Danh sách Loại C2", "đ", 0); ?>
    </section>

    <section class="mb-5 mt-5">
        <h3>Marcus Tullius Cicero</h3>
        <p> Marcus Tullius Cicero (106–43 BCE), commonly known as Cicero, was a Roman statesman, lawyer, philosopher, and orator who lived during the final decades of the Roman Republic. He became famous for his extraordinary public speaking, his defense of republican government, and a body of writings that profoundly shaped Western political thought, rhetoric, and philosophy for more than two millennia.</p>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>