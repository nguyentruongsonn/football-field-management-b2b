<?php
require_once("../../../class/connect.php");
$conn = new connect();

// Add User
if(isset($_POST['add_user'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = md5($_POST['password']); // Mã hóa mật khẩu
    $role = $_POST['role'];
    $address = $_POST['address'];
    
    // Kiểm tra số điện thoại đã tồn tại
    $check_phone = "SELECT * FROM user WHERE phone = '$phone'";
    $result_phone = $conn->getdata($check_phone);
    
    // Kiểm tra email đã tồn tại
    $check_email = "SELECT * FROM user WHERE email = '$email'";
    $result_email = $conn->getdata($check_email);
    
    if(!empty($result_phone)) {
        echo "<script>
            alert('Số điện thoại đã tồn tại!');
            window.location.href='../../index.php?page=user';
        </script>";
    } else if(!empty($result_email)) {
        echo "<script>
            alert('Email đã tồn tại!');
            window.location.href='../../index.php?page=user';
        </script>";
    } else {
        $sql = "INSERT INTO user (name, phone, email, password, role, address) 
                VALUES ('$name', '$phone', '$email', '$password', '$role', '$address')";
        
        if($conn->adddata($sql)) {
            echo "<script>
                alert('Thêm người dùng thành công!');
                window.location.href='../../index.php?page=user';
            </script>";
        } else {
            echo "<script>
                alert('Có lỗi xảy ra khi thêm người dùng!');
                window.location.href='../../index.php?page=user';
            </script>";
        }
    }
}

// Edit User
if(isset($_POST['edit_user'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $address = $_POST['address'];
    
    // Kiểm tra số điện thoại đã tồn tại (trừ user hiện tại)
    $check_phone = "SELECT * FROM user WHERE phone = '$phone' AND id != $id";
    $result_phone = $conn->getdata($check_phone);
    
    // Kiểm tra email đã tồn tại (trừ user hiện tại)
    $check_email = "SELECT * FROM user WHERE email = '$email' AND id != $id";
    $result_email = $conn->getdata($check_email);
    
    if(!empty($result_phone)) {
        echo "<script>
            alert('Số điện thoại đã tồn tại!');
            window.location.href='../../index.php?page=user';
        </script>";
    } else if(!empty($result_email)) {
        echo "<script>
            alert('Email đã tồn tại!');
            window.location.href='../../index.php?page=user';
        </script>";
    } else {
        // Nếu có nhập mật khẩu mới
        if(!empty($_POST['password'])) {
            $password = md5($_POST['password']);
            $sql = "UPDATE user SET 
                    name = '$name',
                    phone = '$phone',
                    email = '$email',
                    password = '$password',
                    role = '$role',
                    address = '$address'
                    WHERE id = $id";
        } else {
            $sql = "UPDATE user SET 
                    name = '$name',
                    phone = '$phone',
                    email = '$email',
                    role = '$role',
                    address = '$address'
                    WHERE id = $id";
        }
        
        if($conn->updatedata($sql)) {
            echo "<script>
                alert('Cập nhật thành công!');
                window.location.href='../../index.php?page=user';
            </script>";
        } else {
            echo "<script>
                alert('Có lỗi xảy ra khi cập nhật!');
                window.location.href='../../index.php?page=user';
            </script>";
        }
    }
}

// Delete User
if(isset($_GET['delete'])) {
    $id = $_GET['id'];
    
    // Kiểm tra user có lịch đặt sân không
    $check_booking = "SELECT * FROM booking WHERE userid = $id";
    $result_booking = $conn->getdata($check_booking);
    
    // Kiểm tra user có hợp đồng không
    $check_contract = "SELECT * FROM contract WHERE user_contact_id = $id";
    $result_contract = $conn->getdata($check_contract);
    
    if(!empty($result_booking) || !empty($result_contract)) {
        echo "<script>
            alert('Không thể xóa người dùng này vì đã có lịch đặt sân hoặc hợp đồng!');
            window.location.href='../../index.php?page=user';
        </script>";
    } else {
        $sql = "DELETE FROM user WHERE id = $id";
        if($conn->deletedata($sql)) {
            echo "<script>
                alert('Xóa người dùng thành công!');
                window.location.href='../../index.php?page=user';
            </script>";
        } else {
            echo "<script>
                alert('Có lỗi xảy ra khi xóa người dùng!');
                window.location.href='../../index.php?page=user';
            </script>";
        }
    }
}
?> 