<!-- Page Header Start -->
<div class="container-fluid page-header py-5 mb-5">
    <div class="container py-5">
        <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
</form>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a class="text-white" href="#">TRANG CHỦ</a></li>
                <li class="breadcrumb-item"><a class="text-white" href="#">TRANG</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">ĐẶT SÂN</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Projects Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="mb-4">DANH SÁCH CÁC SÂN BÓNG</h1>
        </div>
        <div class="row mb-4">
            <div class="col-12 text-center">
                <ul class="list-inline" id="portfolio-flters">
                    <li class="mx-2 active" data-filter="*">All</li>
                    <li class="mx-2" data-filter=".first">SÂN 5</li>
                    <li class="mx-2" data-filter=".second">SÂN 7</li>
                    <li class="mx-2" data-filter=".third">SÂN 11</li>
                </ul>
            </div>
        </div>

        <div class="row g-4 portfolio-container">
            <?php
            $obj = new connect();
            $sql = "select * from type t join field f on t.id = f.typeid";
            $fields = $obj->getdata($sql);

            if ($fields) {
                foreach ($fields as $value) {
                    $class = "";
                    if ($value["typeid"] == 1) {
                        $class = "first";
                    } elseif ($value["typeid"] == 2) {
                        $class = "second";
                    } elseif ($value["typeid"] == 3) {
                        $class = "third";
                    }

                    echo "
                    <div class='col-lg-4 col-md-6 portfolio-item {$class}'>
                        <div class='portfolio-img rounded overflow-hidden'>
                            <img class='img-fluid' src='{$value["img"]}' alt=''>
                            <div class='portfolio-btn'>
                                <a class='btn btn-lg-square btn-outline-light rounded-circle mx-1' href='assets/img/field2.jpg' data-lightbox='portfolio'><i class='fa fa-eye'></i></a>
                                <a class='btn btn-lg-square btn-outline-light rounded-circle mx-1' href='index.php?page=order&cate={$value["id"]}'><i class='bi bi-bag'></i></a>
                            </div>
                        </div>
                        <div class='pt-3'>
                            <a  href='index.php?page=order&cate={$value["id"]}'>
                                <p class='text-primary mb-0'>{$value["name"]}</p>
                                <hr class='text-primary w-25 my-2'>
                                <h5 class='lh-base'>{$value["location"]}</h5>
                            </a>
                        </div>
                    </div>";
                }
            }
            ?>
        </div>
    </div>
</div>
<!-- Projects End -->
