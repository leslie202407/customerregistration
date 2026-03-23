<?php
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $Name          = $_POST['Name'] ?? '';
    $Contact_No    = $_POST['Contact_No'] ?? '';
    $Address       = $_POST['Address'] ?? '';
    $Customer_type = $_POST['Customer_type'] ?? '';

    $sql = "INSERT INTO tb_customer 
    (Name, Contact_No, Address, Customer_type)
    VALUES 
    ('$Name','$Contact_No','$Address','$Customer_type')";

    if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}};
?>