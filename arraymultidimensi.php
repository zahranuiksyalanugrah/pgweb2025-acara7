<?php
$keluarga = array( // Mendefinisikan array multidimensi.
"A" => array( // Elemen dengan kunci "A" berisi array berindeks numerik.
"O",
"U",
"E" // Indeks 2
),
"aw" => array(
"uw"
),
"jan" => array(
"no",
"ko",
"ya"
)
);

// Mengakses array: [kunci tingkat 1]["A"][indeks tingkat 2][2].
echo $keluarga["A"][2]. " adalah anggota keluarga Joko";
?>