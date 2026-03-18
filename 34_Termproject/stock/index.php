<?php
require_once "../includes/auth_check.php";
require_once "../config/db.php";

// ดึงข้อมูล log + join ชื่อสินค้า
$stmt = $conn->query("SELECT sl.*, p.product_name, u.username 
    FROM stock_logs sl
    LEFT JOIN products p ON sl.product_id = p.product_id
    LEFT JOIN users u ON sl.user_id = u.user_id
    ORDER BY sl.log_date DESC");
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประวัติสต็อก</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .container { 
            max-width: 1100px; 
            margin: 0 auto; 
            background: #fff; 
            padding: 30px; 
            border-radius: 10px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.05); 
        }
        h2 { color: #333; margin-top: 0; border-bottom: 2px solid #f4f4f4; padding-bottom: 15px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        
        .btn { padding: 10px 15px; border-radius: 5px; text-decoration: none; color: #fff; font-size: 14px; transition: 0.3s; display: inline-flex; align-items: center; gap: 5px; }
        .btn-back { background: #6c757d; }
        .btn-back:hover { background: #5a6268; }
        .btn-add { background: #28a745; }
        .btn-add:hover { background: #218838; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; color: #555; font-weight: 600; }
        tr:hover { background: #fbfbfb; }

        .badge { padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .badge-in { background: #d4edda; color: #155724; }
        .badge-out { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="container">
    <div class="top-bar">
        <h2>📊 ประวัติสต็อก</h2>
        <div>
            <a href="../dashboard.php" class="btn btn-back"><i class="fas fa-arrow-left"></i> หน้าหลัก</a>
            <a href="add.php" class="btn btn-add"><i class="fas fa-plus"></i> เพิ่มรายการ</a>
        </div>
    </div>

    <?php if (count($logs) == 0): ?>
        <p style="text-align: center; color: #999; margin-top: 30px;">ยังไม่มีประวัติ</p>
    <?php else: ?>
    <table>
        <thead>
        <tr>
            <th>สินค้า</th>
            <th>ประเภท</th>
            <th>จำนวน</th>
            <th>ผู้ดำเนินการ</th>
            <th>วันที่</th>
        </tr>
        </thead>
        <tbody>

        <?php foreach ($logs as $log): ?>
        <tr>
            <td style="font-weight: bold;"><?php echo htmlspecialchars($log['product_name'] ?: 'N/A'); ?></td>
            <td>
                <span class="badge badge-<?php echo strtolower($log['type']); ?>">
                    <?php echo $log['type']; ?>
                </span>
            </td>
            <td><?php echo ($log['type'] == 'IN' ? '+' : '-') . number_format($log['quantity']); ?></td>
            <td><?php echo htmlspecialchars($log['username'] ?: 'System'); ?></td>
            <td><?php echo date("d M Y, H:i", strtotime($log['log_date'])); ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

</body>
</html>