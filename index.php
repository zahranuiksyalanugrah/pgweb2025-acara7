<?php
// Membuat array numerik yang berisi daftar nama Kecamatan
// Data kecamatan diambil dari gambar yang disediakan.
$kecamatan = array(
    "Gamping",      // [0]
    "Godean",       // [1]
    "Moyudan",      // [2]
    "Minggir",      // [3]
    "Seyegan",      // [4]
    "Mlati",        // [5]
    "Depok",        // [6]
    "Berbah",       // [7]
    "Prambanan",    // [8]
    "Kalasan",      // [9]
    "Ngemplak",     // [10]
    "Ngaglik",      // [11]
    "Sleman",       // [12]
    "Tempel",       // [13]
    "Turi",         // [14]
    "Pakem",        // [15]
    "Cangkringan"   // [16]
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Kecamatan</title>
    <style>
        /* CSS sederhana untuk meniru tampilan tabel pada gambar */
        table {
            border-collapse: collapse;
            width: 300px;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

    <h2>Daftar Kecamatan</h2>

    <table>
        <thead>
            <tr>
                <th>Nomor</th>
                <th>Kecamatan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Menggunakan perulangan foreach untuk menampilkan isi array ke dalam baris tabel
            // $index akan berisi ID numerik dari array (dimulai dari 0)
            // $nama_kecamatan akan berisi nilai (nama kecamatan) dari array
            foreach ($kecamatan as $index => $nama_kecamatan) {
                // Menambahkan 1 ke $index agar nomor dimulai dari 1 (sesuai gambar)
                $nomor = $index + 1;
                
                echo "<tr>";
                echo "<td>" . $nomor . "</td>";
                echo "<td>" . $nama_kecamatan . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>