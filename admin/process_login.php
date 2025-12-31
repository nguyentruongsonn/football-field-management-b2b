<?php
session_start();
require_once("../class/connect.php");

// Kiểm tra phương thức request
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: login.php");
    exit();
}

// Lấy thông tin đăng nhập
$email = $_POST['email'];
$password = $_POST['password'];

// Kiểm tra dữ liệu đầu vào
if (empty($email) || empty($password)) {
    $_SESSION['login_error'] = "Vui lòng nhập đầy đủ email và mật khẩu!";
    header("Location: login.php");
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['login_error'] = "Email không hợp lệ!";
    header("Location: login.php");
    exit();
}

try {
    $conn = new connect();
    
    // In ra câu query để debug
    $sql = "SELECT * FROM user WHERE email = '$email' AND password = '$password' AND role IN ('admin', 'staff')";
    
    // Thực hiện truy vấn
    $result = $conn->getdata($sql);
    
    // Debug: In ra kết quả truy vấn
    echo "<pre>";
    print_r($result);
    echo "</pre>";
    
    if (!empty($result)) {
        $user = $result[0];
        
        // Tạo session cho user đã đăng nhập
        $_SESSION['admin_user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ];
        
        // Chuyển hướng đến trang dashboard
        header("Location: index.php?page=dashboard");
        exit();
    } else {
        $_SESSION['login_error'] = "Email hoặc mật khẩu không chính xác!";
        header("Location: login.php");
        exit();
    }
} catch (Exception $e) {
    // In ra lỗi để debug
    echo "Lỗi: " . $e->getMessage();
    exit();
}
?> 