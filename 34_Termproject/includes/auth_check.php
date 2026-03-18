<?php
session_start();

// ถ้ายังไม่ได้ login
if (!isset($_SESSION['user'])) {
    header("Location: /project_tle/auth/login.php");
    exit();
}
?>