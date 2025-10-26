<?php
echo "Sebuah $buah $warna"; // Baris 2: Variabel belum didefinisikan (Output: "Sebuah", disertai Warning)
include 'vars.php';         // Baris 3: Memuat dan menjalankan vars.php, sehingga $buah dan $warna sekarang terdefinisi.
echo "Sebuah $buah $warna"; // Baris 4: Variabel sudah didefinisikan (Output: "Sebuah apel hijau")
?>