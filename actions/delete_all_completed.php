<?php
include "db.php";

$sql = "DELETE FROM order_items WHERE order_state='Delivered'";
$conn->query($sql);
?>