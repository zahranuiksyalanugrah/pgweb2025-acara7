<?php
$d=date("D");
if ($d=="Sat") // Cek kondisi 1: Sabtu
echo "Selamat berakhir pekan!";
elseif ($d=="Sun") // Cek kondisi 2: Minggu (hanya jika kondisi 1 salah)
echo "Semoga hari Minggu anda menyenangkan!";
else // Dijalankan jika semua kondisi di atas salah.
echo "Semoga hari anda menyenangkan!";
?>