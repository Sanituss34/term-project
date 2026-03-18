<?php
session_start();

// ถ้า login แล้ว → ไป dashboard
if (isset($_SESSION['user'])) {
    header("Location: ../dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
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
            max-width: 350px;
            text-align: center;
        }
        h2 { margin-bottom: 20px; color: #333; }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #28a745;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover { background: #218838; }
        .error { color: red; margin-top: 15px; font-size: 0.9em; }
        .back-link {
            display: block;
            margin-top: 15px;
            color: #666;
            text-decoration: none;
            font-size: 0.9em;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>🔐 เข้าสู่ระบบ</h2>

    <form action="login_process.php" method="POST">
        <input type="text" name="username" placeholder="ชื่อผู้ใช้งาน" required>
        <input type="password" name="password" placeholder="รหัสผ่าน" required>
        <button type="submit">เข้าสู่ระบบ</button>
    </form>

    <?php if (isset($_GET['error'])): ?>
        <p class="error">Username หรือ Password ไม่ถูกต้อง</p>
    <?php endif; ?>
    
    <a href="../index.php" class="back-link">← กลับหน้าหลัก</a>
</div>

</body>
</html>