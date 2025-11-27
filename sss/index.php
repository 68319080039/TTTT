<?php
session_start();

if(empty($_SESSION['username'])){
    header("Location: login.php"); // แก้ตรงนี้
    exit;                          // จำเป็นต้องมี ;
}

echo "Hello " . $_SESSION['fullname'] . "!";
?>