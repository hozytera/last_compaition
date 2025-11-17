<?php
session_start();

// Kiểm tra nếu người dùng đã đăng nhập thì chuyển hướng đến trang chính
if (isset($_SESSION['user_id'])) {
    header('Location: html_c/index.html');
    exit;
}

// Nếu chưa đăng nhập, chuyển hướng đến trang đăng nhập
header('Location: html_c/dangnhap.html');
exit;
?>