<?php
    ob_start();
    session_start();
    require("class/connect.php");

    require("header.php");

    if(isset($_GET['page'])){
        $page = $_GET['page'];
    }
    else{
        $page = 'home';
    }
    if(isset($_GET['cate'])){
        $cate = $_GET['cate'];
    }
    if(isset($_GET['id'])){
        $id = $_GET['id'];
    }
    if(file_exists("page/".$page."/index.php")){
        include("page/".$page."/index.php");
    }
    require("footer.php");
?>