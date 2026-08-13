<?php
define("SERVER","localhost");
define("USERNAME","root");
define("PASSWORD","");
define("DATABASE","ecom-store");
$conn = mysqli_connect(SERVER,USERNAME,PASSWORD,DATABASE);
if($conn){
    echo "Connected";
}else{
     echo "Not Connected";
}
?>