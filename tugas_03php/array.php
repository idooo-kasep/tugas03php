<?php
// 1. Menyimpan 5 nilai angka ke dalam array
$nilai = [80, 90, 75, 85, 100];

// 2. Menampilkan seluruh isi array
echo "Isi Array: " . implode(", ", $nilai) . "\n";

// 3. Menghitung total dan rata-rata nilai
$total = array_sum($nilai);
$rataRata = $total / count($nilai);

echo "Total Nilai: " . $total . "\n";
echo "Rata-rata Nilai: " . $rataRata . "\n";
?>