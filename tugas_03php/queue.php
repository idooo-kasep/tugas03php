<?php
$queue = [];

// 1. Menambahkan data A, B, C (Enqueue)
array_push($queue, "A");
array_push($queue, "B");
array_push($queue, "C");
echo "Queue setelah ditambah A, B, C: " . implode(", ", $queue) . "\n";

// 2. Menghapus 1 data paling depan (Dequeue)
$dataKeluar = array_shift($queue);
echo "Data yang dihapus (Depan): " . $dataKeluar . "\n";

// 3. Menampilkan isi queue
echo "Isi Queue saat ini: " . implode(", ", $queue) . "\n";
?>