<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])){
    echo "login";
    exit();
}

$name = $_POST['name'];
$crime = $_POST['crime'];
$description = $_POST['description'];
$user_id = $_SESSION['user_id'];

$year = date("Y");

$result = mysqli_query($conn, 
    "SELECT complaint_id FROM complaints 
     WHERE complaint_id LIKE 'NCRP$year%' 
     ORDER BY id DESC LIMIT 1"
);

if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_assoc($result);
    $last_id = $row['complaint_id'];
    $number = intval(substr($last_id, -4)) + 1;
} else {
    $number = 1;
}

$new_complaint_id = "NCRP" . $year . str_pad($number, 4, "0", STR_PAD_LEFT);

/* ✅ Add STATUS here */
$status = "Pending";

$stmt = mysqli_prepare($conn,
    "INSERT INTO complaints
    (complaint_id,user_id,name,crime,description,status,created_at) 
     
     VALUES(?,?,?,?,?,?,NOW())"
);

mysqli_stmt_bind_param($stmt,"sissss",
    $new_complaint_id,
    $user_id,
    $name,
    $crime,
    $description,
    $status
);

mysqli_stmt_execute($stmt);

echo $new_complaint_id;
?>