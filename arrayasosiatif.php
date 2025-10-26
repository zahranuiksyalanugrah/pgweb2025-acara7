<?php
$nama[0] = "Janu"; // Array berindeks numerik untuk nama.
$nama[1] = "Nono";
$nama[2] = "Koyu";

$umur['Jan'] = "25"; // Mendefinisikan array asosiatif ($umur) menggunakan string sebagai kunci (key).
$umur['No'] = "8";
$umur['Ko'] = "5";

// Menggabungkan string, mengakses array berindeks numerik ($nama[index]), 
// dan mengakses array asosiatif ($umur[$nama[index]]) untuk mendapatkan umur.
echo $nama[1]. " (" .$umur[$nama[1]]. " tahun) dan " .$nama[2]. " (" .$umur[$nama[2]]. " tahun) adalah tetangga Pak ".$nama[0]. ": (" .$umur[$nama[0]]. " tahun).";
?>