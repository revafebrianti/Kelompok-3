<?php
include 'koneksi.php';

// Ambil data dari URL (dikirim oleh ESP32)
$tanah  = $_GET['tanah'];
$suhu   = $_GET['suhu'];
$cahaya = $_GET['cahaya'];
$hum    = $_GET['hum']; // Pastikan ESP32 mengirim parameter '&hum='[cite: 3]

// Query untuk memasukkan data ke kolom yang benar
$query = "INSERT INTO sensor (tanah, suhu, cahaya, hum) 
          VALUES ('$tanah', '$suhu', '$cahaya', '$hum')";

if (mysqli_query($conn, $query)) {
    echo "Data berhasil disimpan!";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>