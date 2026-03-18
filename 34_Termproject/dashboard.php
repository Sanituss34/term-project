<?php
require_once "includes/auth_check.php";
require_once "config/db.php";

// 📦 จำนวนสินค้าทั้งหมด
$totalProducts = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();

// 📊 จำนวนคงเหลือรวม
$totalStock = $conn->query("SELECT SUM(stock_quantity) FROM products")->fetchColumn();

// ⚠️ สินค้าใกล้หมด (น้อยกว่า 10)
$lowStock = $conn->query("SELECT * FROM products WHERE stock_quantity < 10")->fetchAll(PDO::FETCH_ASSOC);

// 📈 IN / OUT วันนี้
$today = date("Y-m-d");

$inToday = $conn->query("
    SELECT SUM(quantity) FROM stock_logs 
    WHERE type='IN' AND DATE(log_date) = '$today'
")->fetchColumn();

$outToday = $conn->query("
    SELECT SUM(quantity) FROM stock_logs 
    WHERE type='OUT' AND DATE(log_date) = '$today'
")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- นำเข้า Font Awesome สำหรับไอคอน -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f4f4;
            color: #333;
        }
        .navbar {
            background: #fff;
            padding: 15px 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .brand { font-size: 20px; font-weight: bold; color: #2c3e50; }
        .user-profile { font-size: 14px; color: #666; }
        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 5px 15px;
            text-decoration: none;
            border-radius: 20px;
            font-size: 12px;
            margin-left: 10px;
            transition: 0.3s;
        }
        .logout-btn:hover { background: #c82333; }

        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .card {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-info h3 { margin: 0; font-size: 28px; color: #333; }
        .card-info p { margin: 5px 0 0; color: #888; font-size: 14px; }
        .card-icon { font-size: 40px; opacity: 0.2; }

        /* Table Section */
        .section-box {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            margin-top: 20px;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { color: #666; font-weight: 600; }
        .danger-text { color: #dc3545; font-weight: bold; }

        /* Menu Buttons */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }
        .menu-item {
            background: #fff;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
            text-decoration: none;
            color: #333;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: 0.3s;
        }
        .menu-item:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .menu-item i { display: block; font-size: 24px; margin-bottom: 10px; color: #28a745; }
    </style>
</head>
<body>

<div class="navbar">
    <div class="brand">📦 Stock System</div>
    <div class="user-profile">
        👤 <?php echo $_SESSION['user']['username']; ?>
        (<?php echo $_SESSION['user']['role']; ?>)
        <a href="auth/logout.php" class="logout-btn">ออกจากระบบ</a>
    </div>
</div>

<div class="container">

    <h2 style="margin-bottom: 20px; color: #444;">ภาพรวมระบบ</h2>

    <div class="grid">
        <div class="card">
            <div class="card-info">
                <h3><?php echo number_format($totalProducts); ?></h3>
                <p>จำนวนสินค้า</p>
            </div>
            <i class="fas fa-box card-icon" style="color: #3498db;"></i>
        </div>

        <div class="card">
            <div class="card-info">
                <h3><?php echo number_format($totalStock ?: 0); ?></h3>
                <p>สต็อกคงเหลือ</p>
            </div>
            <i class="fas fa-cubes card-icon" style="color: #f1c40f;"></i>
        </div>

        <div class="card">
            <div class="card-info">
                <h3 style="color: #27ae60;"><?php echo number_format($inToday ?: 0); ?></h3>
                <p>นำเข้า (วันนี้)</p>
            </div>
            <i class="fas fa-arrow-down card-icon" style="color: #27ae60;"></i>
        </div>

        <div class="card">
            <div class="card-info">
                <h3 style="color: #e74c3c;"><?php echo number_format($outToday ?: 0); ?></h3>
                <p>เบิกออก (วันนี้)</p>
            </div>
            <i class="fas fa-arrow-up card-icon" style="color: #e74c3c;"></i>
        </div>
    </div>

    <div class="section-box">
        <h3 style="margin-top: 0;">⚠️ สินค้าใกล้หมด (ต่ำกว่า 10 ชิ้น)</h3>

        <table>
            <tr>
                <th>ชื่อสินค้า</th>
                <th width="150">คงเหลือ</th>
            </tr>

            <?php if (count($lowStock) > 0): ?>
                <?php foreach ($lowStock as $p): ?>
                <tr>
                    <td><?php echo $p['product_name']; ?></td>
                    <td class="danger-text"><?php echo $p['stock_quantity']; ?> ชิ้น</td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="2" style="text-align:center; color:#28a745;">🎉 สต็อกสินค้าเพียงพอทุกรายการ</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>

    <div class="menu-grid">
        <a href="products/index.php" class="menu-item">
            <i class="fas fa-boxes"></i>
            จัดการสินค้า
        </a>
        <a href="stock/index.php" class="menu-item">
            <i class="fas fa-exchange-alt"></i>
            รับเข้า/เบิกออก
        </a>
        <a href="suppliers/index.php" class="menu-item">
            <i class="fas fa-truck"></i>
            ซัพพลายเออร์
        </a>
    </div>

</div>

</body>
</html>