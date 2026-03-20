<?php
include "db.php";

$id = $_POST['id'];

if(isset($_POST['order_state'])){
    $state = $_POST['order_state'];
    $sql = "UPDATE order_items SET order_state='$state' WHERE id=$id";
    $conn->query($sql);
}

if(isset($_POST['status'])){
    $status = $_POST['status'];
    $sql = "UPDATE order_items SET status='$status' WHERE id=$id";
    $conn->query($sql);
}
?>