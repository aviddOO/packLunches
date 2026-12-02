<?php
$servername = "localhost";
$username = "root";
$password = "root";

// Create connection
$conn=new PDO("mysql:host=$servername", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$sql = "CREATE DATABASE IF NOT EXISTS lunchesd126";
$conn->exec($sql);
echo("Database created successfully<br>");
$sql = "USE lunchesd126"; 
$conn->exec($sql);
echo("Database selected successfully<br>");


$stmt->execute();
echo("Table TableUsers created successfully<br>");
$stmt=$conn->prepare("DROP TABLE IF EXISTS TableUsers;
CREATE TABLE TableUsers
(UserID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
Forename VARCHAR(30) NOT NULL,
Surname VARCHAR(30) NOT NULL,
House VARCHAR(30) NOT NULL,
Year INT(2) NOT NULL,
Balance DECIMAL(5,2) NOT NULL,
Password VARCHAR(200) NOT NULL,
Role TINYINT(1) NOT NULL,
Username VARCHAR(30) NOT NULL);
");

$stmt->execute();
echo("Table TableFood created successfully<br>");
$stmt=$conn->prepare("DROP TABLE IF EXISTS TableFood;
CREATE TABLE TableFood
(FoodID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
FoodName VARCHAR(40) NOT NULL,
Description VARCHAR(200) NOT NULL,
Category VARCHAR(20) NOT NULL,
Price DECIMAL(15,2) NOT NULL);
Stock DECIMAL(15,2) NOT NULL);
");

$stmt->execute();
echo("Table Order created successfully<br>");
$stmt=$conn->prepare("DROP TABLE IF EXISTS TableOrder;
CREATE TABLE TableOrder
(OrderID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
Status  VARCHAR(20) NOT NULL,
UserID INT(4) NOT NULL,
Orderdate DATETIME);
");

$stmt->execute();
echo("Table TableBasket created sucessfully");
$stmt=$conn->prepare("DROP TABLE IF EXISTS TableBasket;
CREATE TABLE TableBasket
(OrderID INT(4) NOT NULL,
Quantity  INT(2) DEFAULT 1,
FoodID INT(4) NOT NULL,
PRIMARY KEY (OrderID, FoodID));
");