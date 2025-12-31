<?php
header('Content-type: text/html; charset=utf-8');

// Kết nối DB
$conn = new mysqli("localhost", "root", "", "soccer");
if ($conn->connect_error) {
    die("Kết nối DB thất bại: " . $conn->connect_error);
}

// Lấy dữ liệu GET từ redirect MoMo
$resultCode   = isset($_GET['resultCode']) ? $_GET['resultCode'] : null;
$orderId      = isset($_GET['orderId']) ? $_GET['orderId'] : null;
$amount       = isset($_GET['amount']) ? $_GET['amount'] : null;
$partnerCode  = isset($_GET['partnerCode']) ? $_GET['partnerCode'] : '';
$requestId    = isset($_GET['requestId']) ? $_GET['requestId'] : '';
$extraData    = isset($_GET['extraData']) ? $_GET['extraData'] : '';

$message = "";

// Nếu thanh toán thành công
if ($resultCode === '0' && $orderId && $amount) {
    // Kiểm tra invoice đã tồn tại chưa
    $stmt = $conn->prepare("SELECT id FROM invoices WHERE orderid = ?");
    $stmt->bind_param("s", $orderId);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 0) {
        // Thêm vào invoices
        $stmtInsert = $conn->prepare("INSERT INTO invoices (orderid, amount, partner_code, request_id, payment_method, create_at) 
                                      VALUES (?, ?, ?, ?, ?, NOW())");
        $paymentMethod = "ATM";
        $stmtInsert->bind_param("sisss", $orderId, $amount, $partnerCode, $requestId, $paymentMethod);

        if ($stmtInsert->execute()) {
            $message = "Đơn hàng đã được lưu thành công!";
        } else {
            $message = "Lỗi khi lưu đơn hàng: " . $stmtInsert->error;
        }
        $stmtInsert->close();

        // Nếu có extraData thì giải mã và lưu booking
        if (!empty($extraData)) {
            $bookingData = json_decode(base64_decode($extraData), true);
            if ($bookingData) {
                $stmtBooking = $conn->prepare("INSERT INTO booking 
                    (userid, fieldid, start_time, end_time, status, notes, total_price) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)");

                $stmtBooking->bind_param("iisssss", 
                    $bookingData['userid'], 
                    $bookingData['fieldid'], 
                    $bookingData['start_time'], 
                    $bookingData['end_time'], 
                    $bookingData['status'], 
                    $bookingData['notes'], 
                    $bookingData['total_price'], 
                );

                if ($stmtBooking->execute()) {
                    $message .= " Đặt sân thành công!";
                } else {
                    $message .= " Lỗi khi lưu đặt sân: " . $stmtBooking->error;
                }
                $stmtBooking->close();
            } else {
                $message .= " Dữ liệu đặt sân không hợp lệ!";
            }
        }

    } else {
        $message = "Đơn hàng đã tồn tại trong hệ thống!";
    }
    $stmt->close();
} else {
    $message = "Thanh toán thất bại hoặc dữ liệu không hợp lệ!";
}

// Đóng kết nối
$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Thanh toán MoMo</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<script>
    Swal.fire({
        icon: "<?php echo ($resultCode === '0') ? 'success' : 'error'; ?>",
        title: "<?php echo ($resultCode === '0') ? 'Thanh toán thành công!' : 'Thanh toán thất bại!'; ?>",
        text: "<?php echo $message; ?>",
        confirmButtonText: 'Đóng'
    }).then(() => {
        window.location.href = "index.php?page=field";
    });
</script>
</body>
</html>
