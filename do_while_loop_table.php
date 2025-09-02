<?php
// Data nama
$nama = ["Bayu", "Riski", "Reza"];

// Hitung jumlah data
$jumlah = count($nama);

// Index awal
$i = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Table Do While Loop</title>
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
        // gunakan do while
        do {
            echo "<tr>";
            echo "<td>" . ($i + 1) . "</td>";
            echo "<td>" . $nama[$i] . "</td>";
            echo "</tr>";
            $i++;
        } while ($i < $jumlah);
        ?>
    </table>
</body>
</html>
