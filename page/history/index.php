<div class="container-fluid page-header py-5 mb-5">
        <div class="container py-5">
            <h1 class="display-3 text-white mb-3 animated slideInDown">Our Team</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                    <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Our Team</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="mb-4">LỊCH SỬ THUÊ SÂN</h1>
        </div>
        <div class="row mb-4">
            <div class="col-12 text-center">
                <ul class="list-inline" id="portfolio-flters">
                    <li class="mx-2 active" data-filter="*">All</li>
                    <li class="mx-2" data-filter=".first">ĐÃ XÁC NHẬN</li>
                    <li class="mx-2" data-filter=".second">CHỜ XÁC NHẬN</li>
                    <li class="mx-2" data-filter=".third">TỪ CHỐI</li>
                </ul>
            </div>
        </div>
        <div class="row g-4 portfolio-container"></div>
<div class="row g-4 portfolio-container">
<?php
    $obj = new connect();
    $userid = $_SESSION['id'];
    $sql = "SELECT b.status, f.name, f.location, f.img, b.start_time, b.end_time, b.notes, b.total_price 
            FROM booking b 
            JOIN field f ON b.fieldid = f.id 
            WHERE b.userid = $userid";
    $sql_contract = "SELECT c.payment_status, f.name, f.location, f.img, c.start_date, c.end_date, c.notes, c.total_price 
            FROM contract c 
            JOIN field f ON c.fieldid = f.id 
            WHERE c.user_contact_id = $userid";      
    $result1 = $obj->getdata($sql);
    $result2 = $obj->getdata($sql_contract);

    if ($result1) {
        foreach ($result1 as $value) {
            $class = "";
            if ($value["status"] == "Đã xác nhận") {
                $class = "first";
            } elseif ($value["status"] == "Chờ xác nhận") {
                $class = "second";
            } elseif ($value["status"] == "Từ chối") {
                $class = "third";
            }

            echo "
            <div class='col-lg-4 col-md-6 portfolio-item {$class}'>
                <div class='portfolio-img rounded overflow-hidden'>
                    <img class='img-fluid' src='{$value["img"]}' alt=''>
                    <div class='portfolio-btn'>
                        <a class='btn btn-lg-square btn-outline-light rounded-circle mx-1' href='{$value["img"]}' data-lightbox='portfolio'><i class='fa fa-eye'></i></a>
                    </div>
                </div>
                <div class='pt-3'>
                    <p class='text-primary mb-0'>{$value["name"]}</p>
                    <hr class='text-primary w-25 my-2'>
                    <h5 class='lh-base'>Địa điểm: {$value["location"]}</h5>
                    <p>Thời gian: {$value["start_time"]} - {$value["end_time"]}</p>
                    <p>Trạng thái: <strong>{$value["status"]}</strong></p>
                    <p>Ghi chú: {$value["notes"]}</p>
                    <p>Giá: " . number_format($value["total_price"], 0, ',', '.') . " VNĐ</p>
                </div>
            </div>";
        }
    }

        if ($result2) {
        foreach ($result2 as $value) {
            $class = "";
            if ($value["payment_status"] == "Đã thanh toán") {
                $class = "first";
            } elseif ($value["payment_status"] == "Chờ thanh toán") {
                $class = "second";
            } elseif ($value["payment_status"] == "Hủy") {
                $class = "third";
            }

            echo "
            <div class='col-lg-4 col-md-6 portfolio-item {$class}'>
                <div class='portfolio-img rounded overflow-hidden'>
                    <img class='img-fluid' src='{$value["img"]}' alt=''>
                    <div class='portfolio-btn'>
                        <a class='btn btn-lg-square btn-outline-light rounded-circle mx-1' href='{$value["img"]}' data-lightbox='portfolio'><i class='fa fa-eye'></i></a>
                    </div>
                </div>
                <div class='pt-3'>
                    <p class='text-primary mb-0'>{$value["name"]} (Hợp đồng)</p>
                    <hr class='text-primary w-25 my-2'>
                    <h5 class='lh-base'>Địa điểm: {$value["location"]}</h5>
                    <p>Thời gian: {$value["start_date"]} - {$value["end_date"]}</p>
                    <p>Trạng thái: <strong>{$value["payment_status"]}</strong></p>
                    <p>Ghi chú: {$value["notes"]}</p>
                    <p>Giá hợp đồng: " . number_format($value["total_price"], 0, ',', '.') . " VNĐ</p>
                </div>
            </div>";
        }
    }
?>
</div>

        </div>
    </div>
</div>