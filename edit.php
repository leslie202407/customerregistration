<?php
include 'conn.php';

$customer_id = $_POST['customer_id'];
$name = $_POST['name'];
$contact_no = $_POST['contact_no'];
$address = $_POST['address'];
$customer_type = $_POST['customer_type'];

$sql = "UPDATE tb_customer SET 
name='$name',
contact_no='$contact_no',
address='$address',
customer_type='$customer_type'
WHERE customer_id='$customer_id'";

echo $conn->query($sql) ? "Updated successfully" : $conn->error;
?>