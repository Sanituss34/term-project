<?php
require_once "../includes/auth_check.php";
require_once "../config/db.php";

$stmt = $conn->query("SELECT * FROM suppliers");
$suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suppliers</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .container { 
            max-width: 1000px; 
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
        
        .action-btn { padding: 6px 10px; border-radius: 4px; font-size: 13px; color: #fff; text-decoration: none; margin-right: 5px; }
        .edit { background: #ffc107; color: #333; }
        .edit:hover { background: #e0a800; }
        .delete { background: #dc3545; }
        .delete:hover { background: #c82333; }
    </style>
</head>
<body>

<div class="container">
    <div class="top-bar">
        <h2>🏭 ซัพพลายเออร์</h2>
        <div>
            <a href="../dashboard.php" class="btn btn-back"><i class="fas fa-arrow-left"></i> หน้าหลัก</a>
            <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                <a href="add.php" class="btn btn-add"><i class="fas fa-plus"></i> เพิ่มซัพพลายเออร์</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (count($suppliers) == 0): ?>
        <p style="text-align: center; color: #999; margin-top: 30px;">ยังไม่มีข้อมูลซัพพลายเออร์</p>
    <?php else: ?>

    <table>
        <tr>
            <th>ID</th>
            <th>ชื่อ</th>
            <th>เบอร์</th>
            <th>Email</th>
            <th>ที่อยู่</th>
            <th>จัดการ</th>
        </tr>

        <?php foreach ($suppliers as $s): ?>
        <tr>
            <td><?php echo $s['supplier_id']; ?></td>
            <td style="font-weight: bold;"><?php echo htmlspecialchars($s['supplier_name']); ?></td>
            <td><?php echo htmlspecialchars($s['phone']); ?></td>
            <td><?php echo htmlspecialchars($s['email']); ?></td>
            <td><?php echo htmlspecialchars($s['address']); ?></td>
            <td>
                <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                    <a href="edit.php?id=<?php echo $s['supplier_id']; ?>" class="action-btn edit"><i class="fas fa-edit"></i> แก้ไข</a>
                    <a href="delete.php?id=<?php echo $s['supplier_id']; ?>" 
                       class="action-btn delete"
                       onclick="return confirm('ต้องการลบหรือไม่?');">
                       <i class="fas fa-trash-alt"></i> ลบ
                    </a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>
    <?php endif; ?>
</div>

</body>
</html>