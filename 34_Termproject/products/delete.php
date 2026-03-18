<?php
require_once "../includes/auth_check.php";
require_once "../config/db.php";

// อนุญาตเฉพาะ admin
if ($_SESSION['user']['role'] != 'admin') {
    echo "คุณไม่มีสิทธิ์เข้าหน้านี้";
    exit();
}

// เช็คว่ามี id ส่งมาหรือไม่
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// ลบสินค้า
$stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit();
?>