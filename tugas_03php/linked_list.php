<?php
class Node {
    public $data;
    public $next;

    public function __construct($val) {
        $this->data = $val;
        $this->next = null;
    }
}

// Membuat 3 node
$node1 = new Node(10);
$node2 = new Node(20);
$node3 = new Node(30);

// Menghubungkan node (Linked List)
$node1->next = $node2;
$node2->next = $node3;

// Menampilkan seluruh isi linked list
echo "Isi Linked List: ";
$current = $node1;
while ($current != null) {
    echo $current->data . " -> ";
    $current = $current->next;
}
echo "NULL\n";
?>