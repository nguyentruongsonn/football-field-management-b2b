    <?php
        $ob = new connect();
        if(isset($_POST['login'])){
            $email = $_POST['email'];
            $password = $_POST['password'];
            $idtk = $ob->signin($email,$password);
            if($idtk){
                $_SESSION["login"]=1;

            }
        else
        {
            echo "<script>Đăng nhập không thành công</script>";
        }  
        }
    ?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Solartec - Renewable Energy Website Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="assets/img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Roboto:wght@500;700;900&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Libraries Stylesheet -->
    <link href="assets/lib/animate/animate.min.css" rel="stylesheet">
    <link href="assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="assets/lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>


    <!-- Template Stylesheet -->
    <link href="assets/css/style.css?v=4" rel="stylesheet">
    <style>



    </style>

</head>


<body>


    <div class="container-fluid bg-dark p-0">
        <div class="row gx-0 d-none d-lg-flex">
            <div class="col-lg-7 px-5 text-start">
                <div class="h-100 d-inline-flex align-items-center me-4">
                    <small class="fa fa-map-marker-alt text-primary me-2"></small>
                    <small>ĐẠI HỌC CÔNG NGHIỆP TP.HCM</small>
                </div>
                <div class="h-100 d-inline-flex align-items-center">
                    <small class="far fa-clock text-primary me-2"></small>
                    <small>T2 - CN : 06.00 AM - 12.00 PM</small>
                </div>
            </div>
            <div class="col-lg-5 px-5 text-end">
                <div class="h-100 d-inline-flex align-items-center me-4">
                    <small class="fa fa-phone-alt text-primary me-2"></small>
                    <small>+ 012 345 6789</small>
                </div>
                <div class="h-100 d-inline-flex align-items-center mx-n2">
                    <a class="btn btn-square btn-link text-primary rounded-0 border-0 border-end border-secondary" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-square btn-link text-primary rounded-0 border-0 border-end border-secondary" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-square btn-link text-primary rounded-0 border-0 border-end border-secondary" href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-square btn-link text-primary rounded-0" href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top p-0">
        <a href="index.php?page=home" class="navbar-brand d-flex align-items-center border-end px-4 px-lg-5">
            <h2 class="m-0" style="color:#32C36C;">AAAA</h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="index.php?page=home" class="nav-item nav-link active">TRANG CHỦ</a>
                <a href="index.php?page=about" class="nav-item nav-link">GIỚI THIỆU</a>
                <a href="index.php?page=field" class="nav-item nav-link">ĐẶT SÂN</a>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">TRANG</a>
                    <div class="dropdown-menu bg-light m-0">
                        <a href="admin/login.php" class="dropdown-item">QUẢN LÝ</a>
                        <a href="index.php?page=history" class="dropdown-item">LỊCH SỬ THUÊ</a>
                        <a href="index.php?page=404" class="dropdown-item">404 Page</a>
                    </div>
                </div>
                <a href="index.php?page=contact" class="nav-item nav-link">LIÊN HỆ</a>
            </div>

            
            <?php
                if(isset($_SESSION['login']) && $_SESSION['login'] == 1){
                    echo "<li class ='btn btn-primary rounded-0 py-4 px-lg-5 d-none d-lg-block'><a href='index.php?page=logout' class='text-white'>ĐĂNG XUẤT</a></li>";
                }
                else{
                    echo '
                    <button type="button" class="btn btn-primary rounded-0 py-4 px-lg-5 d-none d-lg-block" data-bs-target="#login" data-bs-toggle="modal">  
                        ĐĂNG NHẬP
                    </button>
                    ';
                     echo '
                    <button type="button" class="btn btn-primary rounded-0 py-4 px-lg-5 d-none d-lg-block" data-bs-target="#dangky" data-bs-toggle="modal">  
                        ĐĂNG KÝ
                    </button>
                    ';
                }
            ?>
        </div>
    </nav>

    
                

    <div class="modal fade" id="login" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="w-100" style="max-width: 480px;">
                <div class="card-body">
                    <div class="text-center">
                        <h1 class="card-title h3">ĐĂNG NHẬP</h1>
                    </div>
                    <div class="mt-4">
                        <form action="" method="post" enctype="multipart/form-data">
                            <div class="mb-4">
                                <label for="email" class="form-label text-muted">Địa chỉ Email</label>
                                <input type="email" class="form-control" id="email" placeholder="abc@gmail.com" name="email" required>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label text-muted">Mật khẩu</label>
                                <input type="password" class="form-control" id="password" placeholder="*********" name="password" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-dark btn-lg" name="login">ĐĂNG NHẬP</button>
                            </div>
                            <p class="text-center text-muted mt-4">Chưa có tài khoản
                                <a href="#!" class="text-decoration-none">Đăng ký</a>.
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>



</div>
<div class="modal fade" id="dangky" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="w-100" style="max-width: 480px;">
                <div class="card-body">
                    <div class="text-center">
                        <h1 class="card-title h3">ĐĂNG KÝ</h1>
                    </div>
                    <div class="mt-4">
                        <form action="" method="post" enctype="multipart/form-data">
                            <div class="mb-4">
                                <label for="text" class="form-label text-muted">Tên Khách Hàng:</label>
                                <input type="text" class="form-control" id="name" placeholder="Nguyễn Văn A" name="name" required>
                            </div>
                            <div class="mb-4">
                                <label for="email" class="form-label text-muted">Địa chỉ Email</label>
                                <input type="email" class="form-control" id="email" placeholder="abc@gmail.com" name="email" required>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label text-muted">Mật khẩu</label>
                                <input type="password" class="form-control" id="password" placeholder="*********" name="password" required>
                            </div>
                            <div class="mb-4">
                                <label for="text" class="form-label text-muted">Địa Chỉ:</label>
                                <input type="text" class="form-control" id="diachi" placeholder="" name="diachi" required>
                            </div>
                            <div class="mb-4">
                                <label for="text" class="form-label text-muted">Số Điện Thoại:</label>
                                <input type="text" class="form-control" id="sdt" placeholder="" name="sdt" required>
                            </div>
                             <div class="mb-4">
                                <label for="text" class="form-label text-muted">Giới Tính:      </label>
                                <input type="radio" class="" id="gt" placeholder="" name="gt" value="Nam" required>Nam
                                <input type="radio" class="" id="gt" placeholder="" name="gt" value="Nữ" required>Nữ
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-dark btn-lg" name="btn-dk">ĐĂNG Ký</button>
                            </div>
                            <p class="text-center text-muted mt-4">
                                
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <?php
        $ob = new connect();
        if(isset($_POST['btn-dk'])){
            $name= $_POST['name'];
            $sdt= $_POST['sdt'];
            $diachi= $_POST['diachi'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $gt = $_POST['gt'];
            $idtk = $ob->checkdk($email);
            if($idtk){
               echo "<script>alert('Tài Khoản Đã Tồn Tại Không Thể Đăng Ký!!!')</script>";
            }
        else
        {
            $idtk = $ob->mdangky($name, $diachi, $sdt, $gt, $email, $password);
               echo "<script>alert('Chúc Mừng $name Đã Tạo Tài Khoản Thành Công!!!')</script>";
        
        }  
        }
    ?>





