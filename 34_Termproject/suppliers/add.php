<?php
require_once "../includes/auth_check.php";
require_once "../config/db.php";

if ($_SESSION['user']['role'] != 'admin') {
    exit("ไม่มีสิทธิ์");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['supplier_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $stmt = $conn->prepare("
        INSERT INTO suppliers (supplier_name, phone, email, address)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$name, $phone, $email, $address]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มซัพพลายเออร์</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #f4f4f4; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .container { 
            background: #fff; 
            padding: 40px; 
            border-radius: 10px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 450px; 
        }
        h2 { text-align: center; color: #333; margin-top: 0; }
        label { font-weight: bold; color: #666; display: block; margin-top: 15px; font-size: 14px; }
        input { 
            width: 100%; 
            padding: 12px; 
            margin-top: 5px; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
            box-sizing: border-box; 
            font-size: 14px;
        }
        input:focus { border-color: #28a745; outline: none; }
        button { 
            width: 100%; 
            padding: 12px; 
            background: #28a745; 
            color: #fff; 
            border: none; 
            border-radius: 5px; 
            font-size: 16px; 
            cursor: pointer; 
            margin-top: 25px; 
            font-weight: bold;
        }
        button:hover { background: #218838; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #666; text-decoration: none; font-size: 14px; }
        .back-link:hover { color: #333; }
    </style>
</head>
<body>

<div class="container">
    <h2>➕ เพิ่มซัพพลายเออร์</h2>
    <form method="POST">
        <label>ชื่อซัพพลายเออร์</label>
        <input type="text" name="supplier_name" placeholder="ระบุชื่อ" required>
        <label>เบอร์โทรศัพท์</label>
        <input type="text" name="phone" placeholder="ระบุเบอร์โทร">
        <label>อีเมล</label>
        <input type="email" name="email" placeholder="ระบุอีเมล">
        <label>ที่อยู่</label>
        <input type="text" name="address" placeholder="ระบุที่อยู่">

        <button type="submit"><i class="fas fa-save"></i> บันทึก</button>
    </form>
    <a href="index.php" class="back-link">← ยกเลิก</a>
</div>

</body>
</html>