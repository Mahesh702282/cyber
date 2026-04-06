<?php
$conn = mysqli_connect("localhost","root","","cyber",3308);

$username = $_POST['username'];
$password = $_POST['password'];

// check if user exists
$check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

if(mysqli_num_rows($check) > 0){
    echo "exists";   // ⚠️ IMPORTANT
} else {
    mysqli_query($conn, "INSERT INTO users(username,password) VALUES('$username','$password')");
    echo "success";  // ⚠️ IMPORTANT
}
?>