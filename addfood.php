<?php
print_r($_POST);
include_once("connection.php");

$category = null;

if ($_POST["category"] == "sandwich") {
    $category = 0;
} elseif ($_POST["category"] == "drink") {
    $category = 1;
} elseif ($_POST["category"] == "snack") {
    $category = 2;
}

$stmt = $conn->prepare("INSERT INTO TableFood
(FoodName, Description, Category, Price, Stock)
VALUES
(:FoodName, :Description, :Category, :Price, :Stock)");

$stmt->bindParam(':FoodName', $_POST['foodname']);
$stmt->bindParam(':Description', $_POST['description']);
$stmt->bindParam(':Category', $category);
$stmt->bindParam(':Price', $_POST['price']);
$stmt->bindParam(':Stock', $_POST['stock']);
$stmt->execute();
?>
