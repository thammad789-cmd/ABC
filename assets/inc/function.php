<?php
//Name Filter
$pageName = basename($_SERVER["PHP_SELF"],".php");
$pageNameFilter = ucwords(str_replace("-"," ",$pageName));
//Safe file
function getSafe($conn,$str){
    $str = mysqli_real_escape_string($conn,$str);
    $str = htmlentities($str);
    $str = trim($str);
    return $str;
}
if (!isset($conn)) {
    $conn = mysqli_connect("localhost", "root", "", "ecom-store");
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }
}
?>