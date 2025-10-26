<?php
$x = 2; // Variabel yang akan diperiksa.
switch ($x)
{
case 1: echo "Angka 1";
break; // Menghentikan eksekusi switch setelah case ditemukan.
case 2: echo "Angka 2"; // Kondisi ini yang dieksekusi karena $x = 2.
break;
case 3: echo "Angka 3";
break;
default:echo "Bukan angka antara 1 sampai 3"; // Dijalankan jika tidak ada case yang cocok.
}
?>