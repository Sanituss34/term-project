<?php
$host = "localhost";
$dbname = "project_tle";
$username = "root";
$password = "";

try {
    // สร้างการเชื่อมต่อ
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

    // ตั้งค่า error mode
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . $e->getMessage());
}
?>