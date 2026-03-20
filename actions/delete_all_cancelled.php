<?php
include "db.php";

$sql = "DELETE FROM order_items WHERE order_state='Cancelled'";
$conn->query($sql);
?>