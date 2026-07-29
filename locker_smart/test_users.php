<?php
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM users");

while ($data = mysqli_fetch_assoc($query)) {
    echo "Username: " . $data['username'] . "<br>";
}
?>