<?php
function curl($url){
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $output = curl_exec($ch);
    curl_close($ch);
    return $output;
}

// Alamat localhost untuk file getWisata.php
$send = curl("http://localhost/json/getWisata.php");

// Mengubah JSON menjadi array
$data = json_decode($send, TRUE);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Wisata</title>
    <style>
        /* CSS Opsional agar tampilan lebih mirip */
        table {
            border-collapse: collapse;
            width: 50%; /* Anda bisa sesuaikan lebarnya */
            font-family: sans-serif;
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: #e6e600; /* Warna kuning untuk header */
        }
    </style>
</head>
<body>

    <h2>Hasil Decode Data JSON ke Tabel HTML</h2>

    <table>
        <thead>
            <tr>
                <th>KOTA</th>
                <th>LANDMARK</th>
                <th>TARIF</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($data as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row["kota"]); ?></td>
                <td><?php echo htmlspecialchars($row["landmark"]); ?></td>
                <td><?php echo htmlspecialchars($row["tarif"]); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>