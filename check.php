<?php

if(!isset($_SESSION['seller_id'])){
    header("location:login.php");
    exit();
}
?>