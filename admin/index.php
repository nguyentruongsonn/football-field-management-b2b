<?php
session_start();
require_once("../class/connect.php");

// Kiểm tra session đăng nhập
if (!isset($_SESSION['admin_user'])) {
    header("Location: login.php");
    exit();
}

// Lấy thông tin user từ session
$user = $_SESSION['admin_user'];

// Kiểm tra quyền truy cập
if (!in_array($user['role'], ['admin', 'staff'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Lấy trang hiện tại
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Danh sách trang được phép truy cập và mapping với thư mục
$allowed_pages = [
    'dashboard' => 'dashboard',
    'users' => 'user',
    'user' => 'user',
    'fields' => 'field',
    'field' => 'field',
    'calendar' => 'calendar'
];

// Kiểm tra trang có hợp lệ không
if (!array_key_exists($page, $allowed_pages)) {
    $page = 'dashboard';
}

// Include header
include('header.php');

// Load nội dung trang
$page_dir = $allowed_pages[$page];
$page_file = "page/{$page_dir}/index.php";

if (file_exists($page_file)) {
    include($page_file);
} else {
    // Hiển thị thông báo lỗi nếu trang không tồn tại
    echo '<div class="container-fluid mt-4">';
    echo '<div class="alert alert-danger">';
    echo '<i class="bi bi-exclamation-triangle-fill me-2"></i>';
    echo 'Trang bạn yêu cầu không tồn tại! File: ' . $page_file;
    echo '</div>';
    echo '</div>';
}

// Include footer
include('footer.php');
?>