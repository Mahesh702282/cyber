<?php
include "config.php";

$id = $_POST['complaint_id'];

$stmt = mysqli_prepare($conn,
    "SELECT complaint_id, name, crime, description, status, admin_note, created_at 
     FROM complaints 
     WHERE complaint_id = ?"
);

mysqli_stmt_bind_param($stmt, "s", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) > 0){

    echo json_encode(mysqli_fetch_assoc($result));

} else {

    echo "not_found";

}
?>