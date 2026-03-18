<?php
require_once "../includes/auth_check.php";
require_once "../config/db.php";

// ดึงสินค้าไปใส่ dropdown
$stmt = $conn->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_id = $_POST['product_id'];
    $type = $_POST['type'];
    $quantity = $_POST['quantity'];
    $user_id = $_SESSION['user']['id'];

    // เริ่ม transaction (กันข้อมูลพัง)
    $conn->beginTransaction();

    try {

        // 1. บันทึก log
        $stmt = $conn->prepare("
            INSERT INTO stock_logs (product_id, type, quantity, user_id)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$product_id, $type, $quantity, $user_id]);

        // 2. อัปเดต stock
        if ($type == 'IN') {
            $stmt = $conn->prepare("
                UPDATE products 
                SET stock_quantity = stock_quantity + ?
                WHERE product_id = ?
            ");
            $stmt->execute([$quantity, $product_id]);
        } else {
            // เช็คของพอไหม
            $stmt = $conn->prepare("SELECT stock_quantity FROM products WHERE product_id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($product['stock_quantity'] < $quantity) {
                throw new Exception("สินค้าไม่พอ");
            }

            $stmt = $conn->prepare("
                UPDATE products 
                SET stock_quantity = stock_quantity - ?
                WHERE product_id = ?
            ");
            $stmt->execute([$quantity, $product_id]);
        }

        $conn->commit();
        header("Location: index.php");
        exit();

    } catch (Exception $e) {
        $conn->rollBack();
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มรายการสต็อก</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #f4f4f4; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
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
        input, select { 
            width: 100%; 
            padding: 12px; 
            margin-top: 5px; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
            box-sizing: border-box; 
            font-size: 14px;
        }
        input:focus, select:focus { border-color: #28a745; outline: none; }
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
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px; text-align: center; }
    </style>
</head>
<body>

<div class="container">
    <h2>📊 เพิ่มรายการสต็อก</h2>

    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <label for="product_id">สินค้า</label>
        <select name="product_id" id="product_id" required>
            <?php foreach ($products as $p): ?>
                <option value="<?php echo $p['product_id']; ?>"><?php echo htmlspecialchars($p['product_name']); ?></option>
            <?php endforeach; ?>
        </select>

        <label for="type">ประเภท</label>
        <select name="type" id="type">
            <option value="IN">นำเข้า</option>
            <option value="OUT">เบิกออก</option>
        </select>

        <label for="quantity">จำนวน</label>
        <input type="number" name="quantity" id="quantity" min="1" placeholder="ระบุจำนวน" required>

        <button type="submit"><i class="fas fa-save"></i> บันทึก</button>
    </form>

    <a href="index.php" class="back-link">← ยกเลิก</a>
</div>

</body>
</html>