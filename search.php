<?php
$conn = mysqli_connect("localhost","root","","cyber",3308);

$complaint_id = $_POST['complaint_id'];

$result = mysqli_query($conn, 
    "SELECT * FROM complaints WHERE complaint_id='$complaint_id'"
);

if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_assoc($result);

    echo json_encode($row);   // ✅ send data
} else {
    echo "not_found";         // ✅ exact word
}
?>