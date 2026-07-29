<?php
include 'koneksi.php';

$id = $_GET['id'];
$status = $_GET['status'];

mysqli_query($conn, "UPDATE locker SET status='$status' WHERE locker_id='$id'");

echo "OK";
?>