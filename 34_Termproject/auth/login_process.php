<?php
session_start();
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // ดึง user จาก DB
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // ตรวจสอบ user
    if ($user) {

        // 🔥 ถ้าใช้ password ธรรมดา (ตอนนี้)
        if ($password == $user['password']) {

            // เก็บ session
            $_SESSION['user'] = [
                'id' => $user['user_id'],
                'username' => $user['username'],
                'role' => $user['role']
            ];

            header("Location: ../dashboard.php");
            exit();
        }

        // 🔒 ถ้าใช้ password_hash (แนะนำ)
        /*
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['user_id'],
                'username' => $user['username'],
                'role' => $user['role']
            ];

            header("Location: ../dashboard.php");
            exit();
        }
        */
    }

    // ถ้า login ไม่สำเร็จ
    header("Location: login.php?error=1");
    exit();
}
?>