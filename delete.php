<?php
include 'conn.php';

$customer_id = $_POST['customer_id'];

$sql = "DELETE FROM tb_customer WHERE customer_id='$customer_id'";

echo $conn->query($sql) ? "Deleted successfully" : $conn->error;
?>