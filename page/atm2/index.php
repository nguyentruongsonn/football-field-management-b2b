<?php
header('Content-type: text/html; charset=utf-8');

function execPostRequest($url, $data)
{
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Content-Length: ' . strlen($data))
    );
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    $result = curl_exec($ch);
    curl_close($ch);
    return $result;
}

$endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";

$partnerCode = 'MOMOBKUN20180529';
$accessKey = 'klm05TvNBzhg7h7j';
$secretKey = 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa';
$orderInfo = "Thanh toán qua ATM";
$amount = $_POST['money-day-hidden'];
$orderId = time() . "";
$redirectUrl = "http://localhost/test11/soccer/index.php?page=result-atm2";
$ipnUrl = "http://localhost/test11/soccer/index.php?page=field";
$userid = $_POST['iduser'];
$fieldid = $_POST['fieldid']; // sửa chỗ này từ $cate thành $_POST['fieldid']
$start_date = $_POST['start-time'];
$end_date = $_POST['end-time'];
$notes = $_POST['noteday'];
$payment_status = "Chưa thanh toán";
$company_name = "ABC";
$total_price = $_POST['money-day-hidden'];

// Tạo extraData đúng cách
$extra = array(
    "userid"         => $userid,
    "fieldid"        => $fieldid,
    "start_date"     => $start_date,
    "end_date"       => $end_date,
    "notes"          => $notes,
    "payment_status" => $payment_status,
    "company_name"   => $company_name,
    "total_price"    => $total_price
);
$extraData = base64_encode(json_encode($extra));

$requestId = time() . "";
$requestType = "payWithATM";

// Ký rawHash
$rawHash = "accessKey=" . $accessKey . 
           "&amount=" . $amount . 
           "&extraData=" . $extraData . 
           "&ipnUrl=" . $ipnUrl . 
           "&orderId=" . $orderId . 
           "&orderInfo=" . $orderInfo . 
           "&partnerCode=" . $partnerCode . 
           "&redirectUrl=" . $redirectUrl . 
           "&requestId=" . $requestId . 
           "&requestType=" . $requestType;

$signature = hash_hmac("sha256", $rawHash, $secretKey);

// Tạo dữ liệu gửi đi
$data = array(
    'partnerCode'  => $partnerCode,
    'partnerName'  => "Test",
    "storeId"      => "MomoTestStore",
    'requestId'    => $requestId,
    'amount'       => $amount,
    'orderId'      => $orderId,
    'orderInfo'    => $orderInfo,
    'redirectUrl'  => $redirectUrl,
    'ipnUrl'       => $ipnUrl,
    'lang'         => 'vi',
    'extraData'    => $extraData,
    'requestType'  => $requestType,
    'signature'    => $signature
);

$result = execPostRequest($endpoint, json_encode($data));
$jsonResult = json_decode($result, true);

// Redirect qua payUrl MoMo
header('Location: ' . $jsonResult['payUrl']);
?>
