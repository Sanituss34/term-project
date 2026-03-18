<?php
require_once "../includes/auth_check.php";
require_once "../config/db.php";

// อนุญาตเฉพาะ admin
if ($_SESSION['user']['role'] != 'admin') {
    echo "คุณไม่มีสิทธิ์เข้าหน้านี้";
    exit();
}

// ถ้ามีการ submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['product_name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock_quantity'];

    // เพิ่มข้อมูล
    $stmt = $conn->prepare("INSERT INTO products (product_name, category, price, stock_quantity) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $category, $price, $stock]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มสินค้า</title>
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
    <h2>➕ เพิ่มสินค้าใหม่</h2>

    <form method="POST">
        <label>ชื่อสินค้า</label>
        <input type="text" name="product_name" placeholder="ระบุชื่อสินค้า" required>

        <label>หมวดหมู่</label>
        <input type="text" name="category" placeholder="เช่น เครื่องใช้ไฟฟ้า, อาหาร">

        <label>ราคา (บาท)</label>
        <input type="number" step="0.01" name="price" placeholder="0.00" required>

        <label>จำนวนเริ่มต้น (ชิ้น)</label>
        <input type="number" name="stock_quantity" value="0" min="0">

        <button type="submit"><i class="fas fa-save"></i> บันทึกข้อมูล</button>
    </form>
    
    <a href="index.php" class="back-link">← ยกเลิกและกลับไปหน้ารายการ</a>
</div>

</body>
</html>