<?php
$conn = mysqli_connect("localhost", "root", "", "sdc310_wk4pa");

require_once "controller/ProductController.php";

$controller = new ProductController($conn);
$controller->showProducts();
?>