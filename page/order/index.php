
<div class="container-fluid page-header py-5 mb-5">
    <div class="container py-5">
        <h1 class="display-3 text-white mb-3">Projects</h1>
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

<div class="container-xxl py-5">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-7">
                    <div class="owl-carousel header-carousel position-relative">
                        <div class="owl-carousel-item position-relative" data-dot="<img src='assets/img/field1.jpg' >">
                            <img class="img-fluid" src="assets/img/field1.jpg" style='width:800px; height:500px' alt="">
                        </div>
                <div class="owl-carousel-item position-relative" data-dot="<img src='assets/img/field2.jpg'>">
                    <img class="img-fluid" src="assets/img/field2.jpg" style='width:800px; height:500px' alt="">
                </div>
                <div class="owl-carousel-item position-relative" data-dot="<img src='assets/img/field3.jpg'>">
                    <img class="img-fluid" src="assets/img/field3.jpg" style='width:800px; height:500px' alt="">
                    </div>
                
                </div>
                <div>
                    <h2 class='heading bg-light my-4 py-2' style="color:#32C36C;">VỊ TRÍ SÂN</h2>
                    <?php
                        $obj = new connect();
                        $sql = $sql = "select * from type t join field f on t.id = f.typeid where f.id = $cate";
                        $result = $obj->getdata($sql);
                        if($result)
                        {
                            foreach($result as $value)
                            {
                                echo"
                                    
                                    <iframe src='{$value['map']}' width='100%' height='400' style='border:0;' allowfullscreen='' loading='lazy' referrerpolicy='no-referrer-when-downgrade'></iframe>

                                ";
                            }
                        }
                    ?>
                </div>
            </div>
            
            <div class="col-lg-4">

            <?php
                $obj = new connect();
                $sql = "select * from type t join field f on t.id = f.typeid where f.id = $cate";
                $result = $obj->getdata($sql);
                if($result)
                {
                    foreach($result as $value)
                    {
                        echo"

                                <h2 class='heading' style='color:#32C36C;'>{$value["name"]}</h2>
                                <p class='meta'><i class='bi bi-geo-alt-fill'></i> {$value["location"]}</p>
                                <p class='text-black-50'>
                                    <b>Diện tích: </b>
                                    {$value["area"]} m <sup>2</sup>
                                </p>
                                <p class='text-black-50'>
                                    <b>Mô tả: </b>
                                    {$value["description"]}
                                </p>
                               <button type='button' class='btn btn-primary rounded-pill py-3 px-5' onclick='handleBooking()'>ĐẶT SÂN</button>

      
                        ";
                    }
                }

            ?>
            
                <?php
                    if(isset($_SESSION['booking']))
                    {
                        if( $_SESSION['login'] != 1)
                        {
                            echo '
                                <div class="modal fade" id="login" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="card shadow-lg w-100" style="max-width: 480px;">
                                            <div class="card-body">
                                                <div class="text-center">
                                                    <h1 class="card-title h3">Sign in</h1>
                                                </div>
                                                <div class="mt-4">
                                                    <form action="" method="post" enctype="multipart/form-data">
                                                        <div class="mb-4">
                                                            <label for="email" class="form-label text-muted">Email Address</label>
                                                            <input type="email" class="form-control" id="email" placeholder="Email Address" name="email" required>
                                                        </div>
                                                        <div class="mb-4">
                                                            <label for="password" class="form-label text-muted">Password</label>
                                                            <input type="password" class="form-control" id="password" placeholder="Password" name="password" required>
                                                        </div>
                                                        <div class="d-grid">
                                                            <button type="submit" class="btn btn-dark btn-lg" name="login">Sign in</button>
                                                        </div>
                                                        <p class="text-center text-muted mt-4">Dont have an account yet?
                                                            <a href="#!" class="text-decoration-none">Sign up</a>.
                                                        </p>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            ';
                        }
                        if( $_SESSION['login'] == 1)
                        {
                            header("location: index.php?page=booking&cate=$ca");
                        }

                    }
                ?>
          </div>

        </div>
      </div>
    </div>

<script>
    var isLoggedIn = <?= isset($_SESSION['login']) && $_SESSION['login'] == 1 ? 'true' : 'false' ?>;

    function handleBooking() {
        if(!isLoggedIn){
            var loginModal = new bootstrap.Modal(document.getElementById('login'));
            loginModal.show();
        } else {
            window.location.href = 'index.php?page=booking&cate=<?=$cate?>';
        }
    }
</script>
