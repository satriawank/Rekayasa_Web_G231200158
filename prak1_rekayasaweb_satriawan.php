<?php

// =================================================================
// TUGAS 1: Membuat variabel array, lalu encode ke format JSON
// =================================================================

echo "<h1>Tugas 1: Encode Array ke JSON</h1>";

// 1. Buat sebuah variabel array PHP (array asosiatif)
$dataMahasiswa = [
    "nama" => "Satriawan Kelviano",
    "nim" => "231200158",
    "jurusan" => "Teknik Informatika",
    "lulus" => false,
    "mata_kuliah" => ["Kalkulus", "Struktur Data", "Basis Data"]
];

echo "<b>Data Array PHP Asli:</b>";
echo "<pre>";
print_r($dataMahasiswa);
echo "</pre>";

// 2. Encode array tersebut ke format JSON
// Gunakan flag JSON_PRETTY_PRINT agar format JSON lebih mudah dibaca
$jsonMahasiswa = json_encode($dataMahasiswa, JSON_PRETTY_PRINT);

echo "<b>Hasil Encode ke Format JSON:</b>";
echo "<pre>";
echo $jsonMahasiswa;
echo "</pre>";

echo "<hr>"; // Pemisah antar tugas

// =================================================================
// TUGAS 2: Decode JSON ke PHP Object dan PHP Array
// =================================================================

echo "<h1>Tugas 2: Decode JSON ke PHP</h1>";

// 1. Buat sebuah variabel yang berisi string JSON
$jsonDataProduk = '{
    "id_produk": "P001",
    "nama_produk": "Laptop Pro",
    "harga": 15000000,
    "stok_tersedia": true,
    "varian": [
        {"warna": "Silver", "penyimpanan": "256GB"},
        {"warna": "Space Gray", "penyimpanan": "512GB"}
    ]
}';

echo "<b>Variabel String JSON Asli:</b>";
echo "<pre>";
echo $jsonDataProduk;
echo "</pre>";


// 2. Decode JSON ke dalam bentuk PHP Object
// json_decode() secara default menghasilkan object (stdClass)
$phpObject = json_decode($jsonDataProduk);

echo "<h3>A. Hasil Decode ke PHP Object</h3>";
echo "<pre>";
print_r($phpObject);
echo "</pre>";

// Cara mengakses nilai pada PHP Object (menggunakan ->)
echo "<b>Mengakses nilai dari Object:</b><br>";
echo "Nama Produk: " . $phpObject->nama_produk . "<br>";
echo "Harga: Rp " . number_format($phpObject->harga) . "<br>";
echo "Warna Varian Pertama: " . $phpObject->varian[0]->warna . "<br>"; // Mengakses object di dalam array
echo "<br>";


// 3. Decode JSON ke dalam bentuk PHP Array (associative array)
// Tambahkan parameter kedua `true` pada json_decode()
$phpArray = json_decode($jsonDataProduk, true);

echo "<h3>B. Hasil Decode ke PHP Array</h3>";
echo "<pre>";
print_r($phpArray);
echo "</pre>";

// Cara mengakses nilai pada PHP Array (menggunakan ['key'])
echo "<b>Mengakses nilai dari Array:</b><br>";
echo "Nama Produk: " . $phpArray['nama_produk'] . "<br>";
echo "Harga: Rp " . number_format($phpArray['harga']) . "<br>";
echo "Penyimpanan Varian Kedua: " . $phpArray['varian'][1]['penyimpanan'] . "<br>"; // Mengakses array di dalam array

?>