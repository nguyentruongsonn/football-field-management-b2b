<?php
require_once("../../../class/connect.php");
$conn = new connect();

// Add Booking (Hourly)
if(isset($_POST['add_booking_hourly'])) {
    $fieldId = $_POST['fieldId'];
    $userId = $_POST['userId'];
    $bookingDate = $_POST['bookingDate'];
    $startTime = $_POST['startTime'];
    $endTime = $_POST['endTime'];
    $notes = $_POST['notes'];
    
    // Combine date and time
    $startDateTime = $bookingDate . ' ' . $startTime;
    $endDateTime = $bookingDate . ' ' . $endTime;
    
    // Calculate total price based on duration and field price
    $price_sql = "SELECT price FROM price WHERE fieldid = $fieldId";
    $price_result = $conn->getdata($price_sql);
    
    if(!empty($price_result)) {
        $hourly_rate = $price_result[0]['price'];
        $duration = (strtotime($endDateTime) - strtotime($startDateTime)) / 3600; // Duration in hours
        $total_price = $hourly_rate * $duration;
        
        $booking_sql = "INSERT INTO booking (fieldid, userid, start_time, end_time, status, notes, total_price) 
                       VALUES ($fieldId, $userId, '$startDateTime', '$endDateTime', 'Chờ xác nhận', '$notes', $total_price)";
        
        if($conn->adddata($booking_sql)) {
            echo "<script>
                alert('Đặt sân thành công!');
                window.location.href='../../index.php?page=calendar';
            </script>";
        } else {
            echo "<script>
                alert('Có lỗi xảy ra khi đặt sân!');
                window.location.href='../../index.php?page=calendar';
            </script>";
        }
    }
}

// Add Contract
if(isset($_POST['add_contract'])) {
    $fieldId = $_POST['fieldId'];
    $userId = $_POST['userId'];
    $startDate = $_POST['startDate'];
    $endDate = $_POST['endDate'];
    $notes = $_POST['notes'];
    
    // Calculate total price based on duration and field price
    $price_sql = "SELECT price FROM price WHERE fieldid = $fieldId";
    $price_result = $conn->getdata($price_sql);
    
    if(!empty($price_result)) {
        $daily_rate = $price_result[0]['price'] * 24; // Convert hourly rate to daily rate
        $duration = (strtotime($endDate) - strtotime($startDate)) / (60 * 60 * 24); // Duration in days
        $total_price = $daily_rate * $duration;
        
        $contract_sql = "INSERT INTO contract (fieldid, user_contact_id, start_date, end_date, payment_status, notes, total_price) 
                        VALUES ($fieldId, $userId, '$startDate', '$endDate', 'Chưa thanh toán', '$notes', $total_price)";
        
        if($conn->adddata($contract_sql)) {
            echo "<script>
                alert('Tạo hợp đồng thành công!');
                window.location.href='../../index.php?page=calendar';
            </script>";
        } else {
            echo "<script>
                alert('Có lỗi xảy ra khi tạo hợp đồng!');
                window.location.href='../../index.php?page=calendar';
            </script>";
        }
    }
}

// Edit Booking
if(isset($_POST['edit_booking'])) {
    $id = $_POST['id'];
    $fieldId = $_POST['fieldId'];
    $userId = $_POST['userId'];
    $bookingDate = $_POST['bookingDate'];
    $startTime = $_POST['startTime'];
    $endTime = $_POST['endTime'];
    $status = $_POST['status'];
    $notes = $_POST['notes'];
    
    $startDateTime = $bookingDate . ' ' . $startTime;
    $endDateTime = $bookingDate . ' ' . $endTime;
    
    // Recalculate total price
    $price_sql = "SELECT price FROM price WHERE fieldid = $fieldId";
    $price_result = $conn->getdata($price_sql);
    
    if(!empty($price_result)) {
        $hourly_rate = $price_result[0]['price'];
        $duration = (strtotime($endDateTime) - strtotime($startDateTime)) / 3600;
        $total_price = $hourly_rate * $duration;
        
        $booking_sql = "UPDATE booking SET 
                       fieldid = $fieldId,
                       userid = $userId,
                       start_time = '$startDateTime',
                       end_time = '$endDateTime',
                       status = '$status',
                       notes = '$notes',
                       total_price = $total_price
                       WHERE id = $id";
        
        if($conn->updatedata($booking_sql)) {
            echo "<script>
                alert('Cập nhật thành công!');
                window.location.href='../../index.php?page=calendar';
            </script>";
        } else {
            echo "<script>
                alert('Có lỗi xảy ra khi cập nhật!');
                window.location.href='../../index.php?page=calendar';
            </script>";
        }
    }
}

// Edit Contract
if(isset($_POST['edit_contract'])) {
    $id = $_POST['id'];
    $fieldId = $_POST['fieldId'];
    $userId = $_POST['userId'];
    $startDate = $_POST['startDate'];
    $endDate = $_POST['endDate'];
    $paymentStatus = $_POST['paymentStatus'];
    $notes = $_POST['notes'];
    
    // Recalculate total price
    $price_sql = "SELECT price FROM price WHERE fieldid = $fieldId";
    $price_result = $conn->getdata($price_sql);
    
    if(!empty($price_result)) {
        $daily_rate = $price_result[0]['price'] * 24;
        $duration = (strtotime($endDate) - strtotime($startDate)) / (60 * 60 * 24);
        $total_price = $daily_rate * $duration;
        
        $contract_sql = "UPDATE contract SET 
                        fieldid = $fieldId,
                        user_contact_id = $userId,
                        start_date = '$startDate',
                        end_date = '$endDate',
                        payment_status = '$paymentStatus',
                        notes = '$notes',
                        total_price = $total_price
                        WHERE id = $id";
        
        if($conn->updatedata($contract_sql)) {
            echo "<script>
                alert('Cập nhật hợp đồng thành công!');
                window.location.href='../../index.php?page=calendar';
            </script>";
        } else {
            echo "<script>
                alert('Có lỗi xảy ra khi cập nhật hợp đồng!');
                window.location.href='../../index.php?page=calendar';
            </script>";
        }
    }
}

// Delete Booking
if(isset($_GET['delete'])) {
    $id = $_GET['id'];
    $type = $_GET['type'];
    
    if($type === 'hourly') {
        // Delete from booking table
        $sql = "DELETE FROM booking WHERE id = $id";
        
        if($conn->deletedata($sql)) {
            echo "<script>
                alert('Xóa lịch đặt sân thành công!');
                window.location.href='../../index.php?page=calendar';
            </script>";
        } else {
            echo "<script>
                alert('Có lỗi xảy ra khi xóa lịch đặt sân!');
                window.location.href='../../index.php?page=calendar';
            </script>";
        }
    } else if($type === 'contract') {
        // Delete from contract table
        $sql = "DELETE FROM contract WHERE id = $id";
        
        if($conn->deletedata($sql)) {
            echo "<script>
                alert('Xóa hợp đồng thành công!');
                window.location.href='../../index.php?page=calendar';
            </script>";
        } else {
            echo "<script>
                alert('Có lỗi xảy ra khi xóa hợp đồng!');
                window.location.href='../../index.php?page=calendar';
            </script>";
        }
    }
}
?> 