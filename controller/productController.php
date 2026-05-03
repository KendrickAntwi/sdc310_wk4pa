<?php
require_once "model/Product.php";

class ProductController {
    private $model;

    public function __construct($db) {
        $this->model = new Product($db);
    }

    public function showProducts() {
        $products = $this->model->getProducts();
        require "view/display_products.php";
    }
}
?>