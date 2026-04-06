<?php
include "config.php";

$result = mysqli_query($conn,"SELECT complaint_id,name,crime FROM complaints ORDER BY id DESC");

$data = [];

while($row = mysqli_fetch_assoc($result)){
    $data[] = $row;
}

echo json_encode($data);
?>