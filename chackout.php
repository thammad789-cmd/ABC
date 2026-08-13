<?php
require_once("./assets/inc/top.php");

if (empty($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once("./assets/inc/spinner.php");
require_once("./assets/inc/nav.php");
require_once("./assets/inc/single-header.php");
?>

<body>

<div class="container-fluid py-5">
    <div class="container py-5">
        <h1 class="mb-4">Billing details</h1>

        <!-- CHECKOUT FORM -->
        <form method="POST" action="place-order.php" enctype="multipart/form-data" id="checkoutForm">
            <div class="row g-5">

                <!-- LEFT -->
                <div class="col-md-12 col-lg-6 col-xl-7">
                    <div class="form-item w-100">
                        <label class="form-label my-3">Full Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="form-item">
                        <label class="form-label my-3">Address *</label>
                        <input type="text" class="form-control" name="address" required>
                    </div>

                    <div class="form-item">
                        <label class="form-label my-3">Town/City *</label>
                        <input type="text" name="city" class="form-control" required>
                    </div>

                    <div class="form-item">
                        <label class="form-label my-3">Country *</label>
                        <input type="text" name="country" class="form-control" required>
                    </div>

                    <div class="form-item">
                        <label class="form-label my-3">Mobile *</label>
                        <input type="tel" name="mobile" class="form-control" required>
                    </div>

                    <div class="form-item">
                        <label class="form-label my-3">Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="form-item mt-5">
                        <textarea name="message" class="form-control" cols="30" rows="8" placeholder="Order Notes (Optional)"></textarea>
                    </div>
                </div>

                <!-- RIGHT -->
                <div class="col-md-12 col-lg-6 col-xl-5">
                    <div class="table-responsive mb-4">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Products</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $user_id = $_SESSION['user_id'];
                            $cartQuery = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id'");
                            $subtotal = 0;
                            if ($cartQuery && mysqli_num_rows($cartQuery) > 0) {
                                while ($item = mysqli_fetch_assoc($cartQuery)) {
                                    $total_item = $item['price'] * $item['qty'];
                                    $subtotal += $total_item;
                                    ?>
                                    <tr>
                                        <td>
                                            <img src="./assets/img/products/<?php echo htmlspecialchars($item['image']); ?>"
                                                 class="rounded-circle" style="width:70px;height:70px;">
                                        </td>
                                        <td><?php echo htmlspecialchars($item['title']); ?></td>
                                        <td>$<?php echo number_format((float)$item['price'],2); ?></td>
                                        <td><?php echo (int)$item['qty']; ?></td>
                                        <td>$<?php echo number_format((float)$total_item,2); ?></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo '<tr><td colspan="5" class="text-center">Your cart is empty.</td></tr>';
                            }
                            ?>
                            <tr>
                                <td colspan="4" class="text-end"><strong>Subtotal:</strong></td>
                                <td><strong>$<?php echo number_format((float)$subtotal,2); ?></strong></td>
                            </tr>

                            <tr>
                                <td colspan="4" class="text-end"><strong>Shipping:</strong></td>
                                <td><strong>$<?php echo number_format((float)($_SESSION['shipping'] ?? 0),2); ?></strong></td>
                            </tr>

                            <?php $final_total = $subtotal + (float)($_SESSION['shipping'] ?? 0); ?>

                            <tr>
                                <td colspan="4" class="text-end"><strong>Total:</strong></td>
                                <td><strong>$<?php echo number_format((float)$final_total,2); ?></strong></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- hidden total -->
                    <input type="hidden" name="total" value="<?php echo htmlspecialchars(number_format((float)$final_total,2,'.','')); ?>">

                    <!-- PAYMENT_METHOD -->
                    <div class="form-check text-start my-3">
                        <input type="radio" name="payment_method" id="pm_cod" value="cod" class="form-check-input" required>
                        <label for="pm_cod" class="form-check-label">Cash on Delivery</label>
                    </div>

                    <div class="form-check text-start my-3">
                        <input type="radio" name="payment_method" id="pm_bank" value="bank" class="form-check-input">
                        <label for="pm_bank" class="form-check-label">Bank Transfer</label>
                    </div>

                    <div id="bankBox" class="p-3 border rounded mb-3" style="display:none; background:#f8f9fa;">
                        <p><strong>Account Holder:</strong> Hammad Tariq</p>
                        <p><strong>Bank Name:</strong> Meezan Bank</p>
                        <p><strong>Account Number:</strong> 140865784947489448</p>
                        <label for="payment_image">Upload Screenshot</label>
                        <input type="file" name="payment_image" id="payment_image" class="form-control">
                    </div>

                    <button type="submit" class="btn border-secondary py-3 px-4 text-uppercase w-100 text-primary">
                        Place Order
                    </button>
                </div>
            </div>
        </form>

    </div>
</div>

<?php
require_once("./assets/inc/footer.php");
require_once("./assets/inc/copyrights.php");
require_once("./assets/inc/bottom.php");
?>

</body>
</html>
