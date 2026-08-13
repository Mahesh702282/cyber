<?php

include "config.php";

$id = $_POST['id'];

$status = $_POST['status'];

$note = $_POST['admin_note'];

$sql = "UPDATE complaints
        SET status='$status',
        admin_note='$note'
        WHERE complaint_id='$id'";

if(mysqli_query($conn, $sql)){

    echo "success";

}else{

    echo "error";
}
?>