<?php
require_once("./assets/inc/function.php");
require_once("./assets/inc/top.php");

if (empty($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
//add to cart form wishlist
if (isset($_GET['add_to_cart']) && isset($_GET['wish_id'])) {
    $product_id = (int)$_GET['add_to_cart'];
    $wish_id = (int)$_GET['wish_id'];
    $productQ = mysqli_query($conn, "SELECT * FROM products WHERE id='$product_id'");
    $product = mysqli_fetch_assoc($productQ);
    if ($product) {
        $price = $product['price'];
        mysqli_query($conn, "
            INSERT INTO cart (user_id, product_id, price, qty)
            VALUES ('$user_id', '$product_id', '$price', 1)
        ");
        mysqli_query($conn, "
            DELETE FROM wishlist WHERE id='$wish_id' AND user_id='$user_id'
        ");

        $_SESSION['msg'] = "<p class='alert alert-success'>Product moved to cart!</p>";
    }
    header("Location: wishlist.php");
    exit();
}
?>

<body>

<?php
require_once("./assets/inc/spinner.php");
require_once("./assets/inc/nav.php");
require_once("./assets/inc/single-header.php");
?>

<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">

            <div class="col-12">

                <?php 
                if (isset($_SESSION['msg'])) {
                    echo $_SESSION['msg'];
                    unset($_SESSION['msg']);
                }

                // Load wishlist items
               $wishlistQuery = mysqli_query($conn, "SELECT * FROM wishlist WHERE user_id='$user_id'");
                if(mysqli_num_rows($wishlistQuery) > 0) { ?>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Handle</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php 
                        while($item = mysqli_fetch_assoc($wishlistQuery)) {
                        ?>
                            <tr>
                                <td>
                                    <img src="./assets/img/products/<?php echo htmlspecialchars($item['image']); ?>"
                                        style="width:80px; height:80px;" class="rounded-circle" alt="">
                                </td>

                                <td><?php echo htmlspecialchars($item['title']); ?></td>

                                <td>$<?php echo $item['price']; ?></td>

                                <td>

                                    <!-- Remove From Wishlist -->
                                    <a href="?wpid=<?php echo $item['id']; ?>&wuserid=<?php echo $user_id; ?>"
                                        class="btn btn-danger btn-sm">
                                        <i class="fa fa-times"></i>
                                    </a>

                                    <!-- Move to Cart -->
                                    <a href="?add_to_cart=<?php echo $item['product_id']; ?>&wish_id=<?php echo $item['id']; ?>"
                                        class="btn btn-success btn-sm mt-1">
                                        <i class="fa fa-shopping-cart"></i>
                                    </a>

                                </td>
                            </tr>
                        <?php } ?>

                        </tbody>
                    </table>
                </div>

                <?php } else { ?>

                <p class="text-center mt-4">Your wishlist is empty.</p>

                <?php } ?>

            </div>

        </div>
    </div>
</div>

<div class="col-6 text-center mx-auto">
    <a href="index.php" class="btn btn-warning w-100 mt-3">Continue Shopping</a>
</div>

<?php
require_once("./assets/inc/footer.php");
require_once("./assets/inc/copyrights.php");
require_once("./assets/inc/bottom.php");
?>

</body>
</html>
