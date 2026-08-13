<?php

include "config.php";

$sql = "SELECT complaint_id, name, crime, description, status, admin_note, created_at
FROM complaints
ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

$data = [];

while($row = mysqli_fetch_assoc($result)){
    $data[] = $row;
}

echo json_encode($data);

?>