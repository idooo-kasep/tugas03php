<?php
class TreeNode {
    public $data;
    public $left;
    public $right;

    public function __construct($value) {
        $this->data = $value;
        $this->left = null;
        $this->right = null;
    }
}

// 1. Memiliki 1 root
$root = new TreeNode("Root");

// 2. 1 child kiri
$root->left = new TreeNode("Anak Kiri");

// 3. 1 child kanan
$root->right = new TreeNode("Anak Kanan");

// 4. Tampilkan semua data (menggunakan Pre-order traversal sederhana)
echo "Isi Binary Tree:\n";
echo "Root: " . $root->data . "\n";
echo "Kiri: " . $root->left->data . "\n";
echo "Kanan: " . $root->right->data . "\n";
?>