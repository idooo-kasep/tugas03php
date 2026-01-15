<?php
// Membuat program Graph sederhana menggunakan adjacency list
$graph = [
    "A" => [],
    "B" => [],
    "C" => []
];

// 2. A terhubung ke B dan C
$graph["A"][] = "B";
$graph["A"][] = "C";

// 3. Tampilkan hubungan antar node
echo "Hubungan antar node (Adjacency List):\n";
foreach ($graph as $node => $tetangga) {
    echo "Node $node terhubung ke: ";
    if (empty($tetangga)) {
        echo "(Tidak ada)";
    } else {
        echo implode(", ", $tetangga);
    }
    echo "\n";
}
?>