<?php
print_r($_POST);
include_once("connection.php");

if ($_POST["category"]=="sandwhich"){
    $role=0;
}elif($_POST["category"]=="drink"){
    $role=1;
}elif($_POST["category"]=="snack"){
    $role=2;
}

$stmt=$conn->prepare("INSERT INTO  TableFood
(FoodName, Description, Category, Price, Stock)
VALUES
(NULL, :FoodID, :FoodName, :Description, :Category, :Price, :Stock)");
$stmt->bindParam(':Foodname', $_post['foodname']);
$stmt->bindParam(':Description', $_post['description']);
$stmt->bindParam(':Category', $category);
$stmt->bindParam(':Price', $_post['price']);
$stmt->bindParam(':Stock', $_post['stock']);
$stmt->execute();
?>