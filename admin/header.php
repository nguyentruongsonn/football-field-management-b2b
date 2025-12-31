<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap Sidebar</title>
    <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

body {
    font-family: 'Poppins', sans-serif;
}

h1 {
    font-weight: 800;
}

li {
    list-style: none;
}

a {
    text-decoration: none;
}

.main {
    min-height: 100vh;
    width: 100%;
    overflow: hidden;
    background-color: #f9f9f9;
}

#sidebar {
    max-width: 264px;
    min-width: 264px;
    transition: all 0.35s ease-in-out;
    background-color: #32C36C;
    display: flex;
    flex-direction: column;
}

#sidebar.collapsed {
    margin-left: -264px;
}

.toggler-btn {
    background-color: transparent;
    cursor: pointer;
    border: 0;
}

.toggler-btn i {
    font-size: 1.5rem;
    color: #32C36C;
    font-weight: 800;
}

.navbar {
    padding: 0.88rem 0.88rem;
    border-bottom: 2px solid #32C36C;
}

.sidebar-nav {
    flex: 1 1 auto;
}

.sidebar-logo {

    text-align: center;
    border-bottom: 1px solid white;
}

.sidebar-logo a {
    color: #FFF;
    font-weight: 600;
    font-size: 40px;
}



a.sidebar-link {
    padding: .625rem 1.625rem;
    color: #FFF;
    position: relative;
    transition: all 0.35s;
    display: block;
    font-size: 1.25rem;
}

a.sidebar-link:hover {
    background-color: #f9f6f630;
}

.sidebar-link[data-bs-toggle="collapse"]::after {
    border: solid;
    border-width: 0 .075rem .075rem 0;
    content: "";
    display: inline-block;
    padding: 2px;
    position: absolute;
    right: 1.5rem;
    top: 1.4rem;
    transform: rotate(-135deg);
    transition: all .2s ease-out;
}

.sidebar-link[data-bs-toggle="collapse"].collapsed::after {
    transform: rotate(45deg);
    transition: all .2s ease-out;
}
.card{

    margin-bottom: 20px;
}
/* Screen size less than 768px */

@media (max-width:768px) {

    .sidebar-toggle {
        margin-left: -264px;
    }

    #sidebar.collapsed {
        margin-left: 0;
    }
}
    </style>
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar-toggle">
            <div class="sidebar-logo">
                <a href="#">AAAA</a>
            </div>
            <!-- Sidebar Navigation -->
            <ul class="sidebar-nav p-0 pt-5">
                <li class="sidebar-item">
                    <a href="index.php?page=dashboard" class="sidebar-link">
                        <i class="bi bi-bar-chart"></i>
                        <span>BẢNG ĐIỀU KHIỂN</span>
                    </a>
                </li>
                
                <li class="sidebar-item">
                    <a href="index.php?page=field" class="sidebar-link " >
                        <i class="bi bi-box"></i>
                        <span>QUẢN LÝ SÂN </span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="index.php?page=calendar" class="sidebar-link " >
                        <i class="bi bi-calendar"></i>
                        <span>QUẢN LÝ LỊCH</span>
                    </a>

                </li>


                <li class="sidebar-item">
                    <a href="index.php?page=user" class="sidebar-link ">
                        <i class="bi bi-person-gear"></i>
                        <span>QUẢN LÝ USER </span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="logout.php" class="sidebar-link">
                        <i class="lni lni-exit"></i>
                        <span>Đăng xuất</span>
                    </a>
                </li>



            </ul>
            <!-- Sidebar Navigation Ends -->

        </aside>
        <!-- Sidebar Ends -->
        <!-- Main Component -->
        <div class="main">
            <nav class="navbar navbar-expand">
                <button class="toggler-btn" type="button">
                    <i class="lni lni-text-align-left"></i>
                </button>
            </nav>
            <main class="p-3">
                <div class="container-fluid">
                    <div class="mb-3 text-center">
