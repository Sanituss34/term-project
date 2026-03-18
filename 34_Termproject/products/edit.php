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

// ดึงข้อมูลสินค้าเดิม
$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

// ถ้าไม่เจอสินค้า
if (!$product) {
    echo "ไม่พบสินค้า";
    exit();
}

// เมื่อกด submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['product_name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock_quantity'];

    // อัปเดตข้อมูล
    $stmt = $conn->prepare("
        UPDATE products 
        SET product_name = ?, category = ?, price = ?, stock_quantity = ?
        WHERE product_id = ?
    ");
    $stmt->execute([$name, $category, $price, $stock, $id]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขสินค้า</title>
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
        input:focus { border-color: #ffc107; outline: none; }
        button { 
            width: 100%; 
            padding: 12px; 
            background: #ffc107; 
            color: #333; 
            border: none; 
            border-radius: 5px; 
            font-size: 16px; 
            cursor: pointer; 
            margin-top: 25px; 
            font-weight: bold;
        }
        button:hover { background: #e0a800; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #666; text-decoration: none; font-size: 14px; }
        .back-link:hover { color: #333; }
    </style>
</head>
<body>

<div class="container">
    <h2>✏️ แก้ไขสินค้า</h2>

    <form method="POST">
        <label>ชื่อสินค้า</label>
        <input type="text" name="product_name" value="<?php echo $product['product_name']; ?>" required>

        <label>หมวดหมู่</label>
        <input type="text" name="category" value="<?php echo $product['category']; ?>">

        <label>ราคา (บาท)</label>
        <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>

        <label>จำนวนคงเหลือ (ชิ้น)</label>
        <input type="number" name="stock_quantity" value="<?php echo $product['stock_quantity']; ?>">

        <button type="submit"><i class="fas fa-save"></i> บันทึกการแก้ไข</button>
    </form>
    
    <a href="index.php" class="back-link">← ยกเลิก</a>
</div>

</body>
</html>