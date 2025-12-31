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
    //execute post
    $result = curl_exec($ch);
    //close connection
    curl_close($ch);
    return $result;
}


$endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";


$partnerCode = 'MOMOBKUN20180529';
$accessKey = 'klm05TvNBzhg7h7j';
$secretKey = 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa';
$orderInfo = "Thanh toán qua ATM";
$amount = $_POST['money-hidden'];
$orderId = time() ."";
$redirectUrl = "http://localhost/test11/soccer/index.php?page=result-atm";
$ipnUrl = "http://localhost/test11/soccer/index.php?page=result-atm";
$userid = $_POST['iduser'];
$fieldid = $_POST['fieldid'];
$event_date = $_POST['event-date'];
$start_time = $event_date . ' ' . $_POST['event-start-time'] . ':00';
$end_time = $event_date . ' ' . $_POST['event-end-time'] . ':00';
$notes = $_POST['notes'];
$status = "Đã thanh toán";
$total_price = $_POST['money-hidden'];



    $extra = array(
    "userid"      => $userid,
    "fieldid"     => $fieldid,
    "event_date"  => $event_date,
    "start_time"  => $start_time,
    "end_time"    => $end_time,
    "notes"       => $notes,
    "status"      => $status,
    "total_price" => $total_price
);
$extraData = base64_encode(json_encode($extra));


    $requestId = time() . "";
    $requestType = "payWithATM";
    //before sign HMAC SHA256 signature
    $rawHash = "accessKey=" . $accessKey . "&amount=" . $amount . "&extraData=" . $extraData . "&ipnUrl=" . $ipnUrl . "&orderId=" . $orderId . "&orderInfo=" . $orderInfo . "&partnerCode=" . $partnerCode . "&redirectUrl=" . $redirectUrl . "&requestId=" . $requestId . "&requestType=" . $requestType;
    $signature = hash_hmac("sha256", $rawHash, $secretKey);
    $data = array('partnerCode' => $partnerCode,
        'partnerName' => "Test",
        "storeId" => "MomoTestStore",
        'requestId' => $requestId,
        'amount' => $amount,
        'orderId' => $orderId,
        'orderInfo' => $orderInfo,
        'redirectUrl' => $redirectUrl,
        'ipnUrl' => $ipnUrl,
        'lang' => 'vi',
        'extraData' => $extraData,
        'requestType' => $requestType,
        'signature' => $signature);
    $result = execPostRequest($endpoint, json_encode($data));
    $jsonResult = json_decode($result, true);  // decode json

    //Just a example, please check more in there

    header('Location: ' . $jsonResult['payUrl']);

?>
