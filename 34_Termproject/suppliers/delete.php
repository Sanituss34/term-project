<?php
require_once "../includes/auth_check.php";
require_once "../config/db.php";

if ($_SESSION['user']['role'] != 'admin') {
    exit("ไม่มีสิทธิ์");
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM suppliers WHERE supplier_id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit();
?>