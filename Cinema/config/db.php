<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "user";

$con = mysqli_connect($host,$user,$pass,$db);

if($con->connect_error){
    die("Ошибка подключения:" . $con->connect_error);
}
?>