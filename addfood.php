<?php
print_r($_POST);
include_once("connection.php");

if ($_POST["category"]=="sandwhich"){
    $role=0;
}elif($_POST["category"]=="drink"){
    $role=1;
}
