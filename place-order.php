<?php
require_once("./assets/inc/top.php");
require_once("./assets/inc/function.php");

// Check login
if (empty($_SESSION['is_logged_in'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get form input safely
$name        = getsafe($conn, $_POST['name']);
$address     = getsafe($conn, $_POST['address']);
$city        = getsafe($conn, $_POST['city']);
$country     = getsafe($conn, $_POST['country']);
$mobile      = getsafe($conn, $_POST['mobile']);
$email       = getsafe($conn, $_POST['email']);
$msg         = getsafe($conn, $_POST['message']);
$total_passed = getsafe($conn, $_POST['total']);
$payment_method = getsafe($conn, $_POST['payment_method']);
$created_at = date('Y-m-d H:i:s');

if ($user_id <= 0) {
    $_SESSION['msg'] = "<div class='alert alert-warning'>Invalid user.</div>";
    header("Location: cart.php");
    exit();
}
// Check if cart has products
$cartQ = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id'");
if (!$cartQ || mysqli_num_rows($cartQ) == 0) {
    $_SESSION['msg'] = "<div class='alert alert-warning'>Cart is empty.</div>";
    header("Location: cart.php");
    exit();
}
$uploadFileName = "";

if ($payment_method == "bank" || $payment_method == "jazzcash") {

    if (empty($_FILES['payment_image']['name'])) {
        echo "Please upload a payment screenshot.";
        exit();
    }

    $fileTmp  = $_FILES['payment_image']['tmp_name'];
    $fileName = time() . "_" . $_FILES['payment_image']['name'];
    $uploadFolder = "assets/payment_proof/";

    if (move_uploaded_file($fileTmp, $uploadFolder . $fileName)) {
        $uploadFileName = $fileName;
    } else {
        echo "File upload failed!";
        exit();
    }
}

//insert order

$errors = [];

while ($item = mysqli_fetch_assoc($cartQ)) {

    $product_id = $item['product_id'];
    $qty        = $item['qty'];
    $price      = $item['price'];
    $item_total = $qty * $price;

    $sql = "INSERT INTO orders 
    (user_id, product_id, name, address,qty, city, country, mobile, email, msg, created_at, payment_status, total, image)
    VALUES
    ('$user_id', '$product_id','$qty' , '$name', '$address', '$city', '$country', '$mobile', '$email', '$msg', '$created_at', '$payment_method', '$item_total', '$uploadFileName')";

    if (!mysqli_query($conn, $sql)) {
        $errors[] = mysqli_error($conn);
    }
}

//clear cart after order
mysqli_query($conn, "DELETE FROM cart WHERE user_id='$user_id'");

$_SESSION['msg'] = "<div class='alert alert-success'>Order placed successfully!</div>";
header("Location: index.php");
exit();

?>
