<?php
class Product {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getProducts() {
        $query = "SELECT * FROM products";
        $result = mysqli_query($this->conn, $query);
        return $result;
    }
}
?>