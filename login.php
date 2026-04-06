<?php
session_start();

$conn = mysqli_connect("localhost","root","","cyber",3308);

$username = $_POST['username'];
$password = $_POST['password'];

$result = mysqli_query($conn, 
    "SELECT * FROM users WHERE username='$username' AND password='$password'"
);

if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_assoc($result);

    $_SESSION['user_id'] = $row['id'];   // ✅ VERY IMPORTANT
    $_SESSION['username'] = $row['username'];

    echo "success";
} else {
    echo "fail";
}
?>