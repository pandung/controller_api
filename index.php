<?php
require_once __DIR__ . "/config/database.php";

// Buat objek dari class Database
$database = new Database();

// Ambil koneksi PDO
$conn = $database->getConnection();

// Tes query
$stmt = $conn->query("SELECT * FROM users");

// Ambil data
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Tampilkan
echo "<pre>";
print_r($data);
echo "</pre>";
