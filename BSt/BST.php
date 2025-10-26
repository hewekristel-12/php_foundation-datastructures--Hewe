<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php


class Node {
    public $data;
    public $left;
    public $right;

    public function __construct($data) {
        $this->data = $data;
        $this->left = null;
        $this->right = null;
    }
}

class BinarySearchTree {
    public $root;

    public function __construct() {
        $this->root = null;
    }

    public function insert($data) {
        $this->root = $this->_insert($this->root, $data);
    }

    private function _insert($node, $data) {
        if ($node === null) {
            return new Node($data);
        }
        if ($data < $node->data) {
            $node->left = $this->_insert($node->left, $data);
        } elseif ($data > $node->data) {
            $node->right = $this->_insert($node->right, $data);
        }
        return $node;
    }

    public function search($data) {
        return $this->_search($this->root, $data);
    }

    private function _search($node, $data) {
        if ($node === null) {
            return false;
        }
        if ($node->data === $data) {
            return true;
        } elseif ($data < $node->data) {
            return $this->_search($node->left, $data);
        } else {
            return $this->_search($node->right, $data);
        }
    }

    public function inorderTraversal($node) {
        if ($node !== null) {
            $this->inorderTraversal($node->left);
            echo $node->data . "<br>";
            $this->inorderTraversal($node->right);
        }
    }
}


$bst = new BinarySearchTree();

$books = [
    "Harry Potter", "The Hobbit", "Gone Girl",
    "Sherlock Holmes", "A Brief History of Time", "Becoming"
];

foreach ($books as $book) {
    $bst->insert($book);
}

echo "<h3>Inorder Traversal (Alphabetical):</h3>";
$bst->inorderTraversal($bst->root);

echo "<br><h3>Search Results:</h3>";
echo "Searching for 'The Hobbit': " . ($bst->search("The Hobbit") ? "Found!" : "Not Found!") . "<br>";
echo "Searching for 'Inferno': " . ($bst->search("Inferno") ? "Found!" : "Not Found!") . "<br>";
?>
</body>
</html>