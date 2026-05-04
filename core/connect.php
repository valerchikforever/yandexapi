<?php 
$connect = mysqli_connect("localhost", "root", "", "test_api");

if (!$connect){
    die("Ошибка подключения к БД");
}
?>