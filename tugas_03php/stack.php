<?php
$stack = [];

// 1. Menambahkan data 10, 20, 30 (Push)
array_push($stack, 10);
array_push($stack, 20);
array_push($stack, 30);
echo "Stack setelah push 10, 20, 30: " . implode(", ", $stack) . "\n";

// 2. Menghapus 1 data teratas (Pop)
$itemDihapus = array_pop($stack);
echo "Data yang dihapus (Pop): " . $itemDihapus . "\n";

// 3. Menampilkan isi stack saat ini
echo "Isi Stack terakhir: " . implode(", ", $stack) . "\n";
?>