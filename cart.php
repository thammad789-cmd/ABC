<?php
require_once("./assets/inc/function.php");
require_once("./assets/inc/top.php");
   $subtotal = 0; 
// Check if user is logged in
if (empty($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Handle quantity update
if(isset($_POST['cart_id']) && isset($_POST['qty'])) {
    $cart_id = $_POST['cart_id'];
    $qty = $_POST['qty'];
    if($qty < 1) $qty = 1;

    $update = mysqli_query($conn, "UPDATE cart SET qty='$qty' WHERE id='$cart_id'");
    if($update) {
        $_SESSION['msg'] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
            <strong>Success!</strong> Quantity updated successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    } else {
        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
            <strong>Error!</strong> Could not update quantity.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    }
    header("Location: cart.php");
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
            <!-- Cart Items -->
            <div class="col-12 col-lg-8">
                <?php
                $user_id = $_SESSION['user_id'];

                // Display session messages
                if(isset($_SESSION['msg'])) {
                    echo $_SESSION['msg'];
                    unset($_SESSION['msg']);
                }

                $cartQuery = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id'");
                if(mysqli_num_rows($cartQuery) > 0) { ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Handle</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php 
                        $subtotal = 0;
                        while($item = mysqli_fetch_assoc($cartQuery)) {
                            $total = $item['price'] * $item['qty'];
                            $subtotal += $total;
                        ?>
                            <tr>
                                <td>
                                    <img src="./assets/img/products/<?php echo htmlspecialchars($item['image']); ?>"
                                         style="width:80px; height:80px;" class="rounded-circle" alt="">
                                </td>
                                <td><?php echo htmlspecialchars($item['title']); ?></td>
                                <td>$<?php echo $item['price']; ?></td>
                                <td>
                                    <form method="POST" id="form_<?php echo $item['id']; ?>">
                                        <div class="input-group" style="width:120px;">
                                            <button type="button" class="btn btn-sm btn-minus" onclick="decrementQty(this)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                            <span class="form-control text-center qty-display"><?php echo $item['qty']; ?></span>
                                            <button type="button" class="btn btn-sm btn-plus" onclick="incrementQty(this)">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </div>
                                        <input type="hidden" name="qty" value="<?php echo $item['qty']; ?>" class="hidden-qty">
                                        <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                    </form>
                                </td>
                                <td>$<?php echo $total; ?></td>
                                <td>
                                    <button type="submit" form="form_<?php echo $item['id']; ?>" class="btn btn-sm btn-success mx-2">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                     <a href="?cpid=<?php echo $item['id']; ?>&cuserid=<?php echo  $_SESSION['user_id']; ?>" class="btn btn-danger btn-sm">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php } else {
                    echo '<p class="text-center mt-4">Your cart is empty.</p>';
                } ?>
            </div>

            <!-- Cart Total -->
          <div class="col-12 col-lg-4">
    <div class="bg-light rounded p-4">
        <h4>Cart Total</h4>
        <div class="d-flex justify-content-between">
            <span>Subtotal:</span>
            <span>$<?php echo $subtotal; ?></span>
        </div>
        <div class="d-flex justify-content-between">
            <?php
           $_SESSION['shipping'] = 300;
            ?>
            <span>Shipping:</span>
            <span>$<?php echo $_SESSION['shipping']; ?></span>
        </div>
        <div class="d-flex justify-content-between border-top py-2">
            <strong>Total:</strong>
            <?php $total = $subtotal + $_SESSION['shipping']; ?>
            <strong>$<?php echo $total; ?></strong>
        </div>
        <a href="chackout.php" class="btn btn-primary w-100 mt-3">Proceed to Checkout</a>
        <a href="index.php"  class="btn btn-warning w-100 mt-3">Continue Shopping</a>
    </div>
</div>


        </div>
    </div>
</div>
<?php
require_once("./assets/inc/footer.php");
require_once("./assets/inc/copyrights.php");
require_once("./assets/inc/bottom.php");
?>
</body>
</html>
