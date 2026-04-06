<?php
$conn = mysqli_connect("localhost","root","","cyber",3308);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}
?>