<?php
require_once "dao/StudentDAO.php";

$studentDAO = new StudentDAO();

if (isset($_GET["id"])) {
    $id = (int)$_GET["id"];
    
    $student = $studentDAO->getById($id);
    if ($student) {
        $studentDAO->delete($id);
    }
}

header("Location: student_index.php");
exit;
?>