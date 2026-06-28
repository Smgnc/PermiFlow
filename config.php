<?php

$host = "localhost";

$user = "root";

$password = "";

$database = "personel_sistemi";

$conn = mysqli_connect($host,$user,$password,$database);

if(!$conn){

    die("Veritabanı bağlantı hatası!");
}

?>