<?php
header('Access-Control-Allow-Origin: *');
// Koneksi ke database
$servername = "localhost";
$username = "root";  // Username default di XAMPP
$password = "";      // Password default di XAMPP (kosong)
$dbname = "gis";     // Nama database Anda

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Mengecek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
// Ambil ID dari URL (pastikan ID valid)
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Query untuk mengambil data
$sql = "SELECT * FROM data_sig_kel4_num";  // Ganti dengan tabel yang sesuai
$result = $conn->query($sql);

// Mengecek jika ada hasil
if ($result->num_rows > 0) {
    // Menampilkan data
    $data = array();
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);  // Mengirimkan data dalam format JSON
} else {
    echo "0 results";
}

// Menutup koneksi
$conn->close();
?>


