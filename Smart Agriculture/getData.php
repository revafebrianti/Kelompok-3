<?php
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM sensor ORDER BY id DESC LIMIT 1");
$data = mysqli_fetch_assoc($query);

echo json_encode($data);
?>