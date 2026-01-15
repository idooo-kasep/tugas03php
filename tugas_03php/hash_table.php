<?php
// 1. Menyimpan NIM dan Nama Mahasantri
$hashTable = [
    "2024001" => "Ahmad",
    "2024002" => "Zainab",
    "2024003" => "Hasan"
];

// 2. Menampilkan seluruh data
echo "Data Mahasantri (Hash Table):\n";
foreach ($hashTable as $nim => $nama) {
    echo "NIM: $nim | Nama: $nama\n";
}
?>