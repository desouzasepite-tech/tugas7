<?php
// Data nama
$nama = ["Bayu", "Riski", "Reza"];

// Hitung jumlah data
$jumlah = count($nama);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Table For Loop</title>
    <style>
        table {
            border-collapse: collapse;
            width: 300px;
            text-align: center;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
        }
        th {
            background-color: lightgray;
        }
    </style>
</head>
<body>
    <h2>Daftar Nama</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
        </tr>
        <?php
        // gunakan for loop
        for ($i = 0; $i < $jumlah; $i++) {
            echo "<tr>";
            echo "<td>" . ($i + 1) . "</td>";
            echo "<td>" . $nama[$i] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
