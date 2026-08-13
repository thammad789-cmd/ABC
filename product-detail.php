<?php
require_once("./assets/inc/function.php");
require_once("./assets/inc/top.php");
?>

<body>
<?php
require_once("./assets/inc/spinner.php");
require_once("./assets/inc/nav.php");
require_once("./assets/inc/single-header.php");

$product = null;
$category_name = "";
$category_id = "";
$id = "";

// Fetch Product
if (isset($_GET['id'])) {
    $id = getSafe($conn, $_GET['id']);
    $sql = "SELECT * FROM products WHERE id = '$id' AND status = '1'";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) > 0) {
        $product = mysqli_fetch_assoc($res);

        $category_id = $product["category_id"];
        $rescat = mysqli_query($conn, "SELECT title FROM categories WHERE id='$category_id' AND status='1'");
        $rowcat = mysqli_fetch_assoc($rescat);
        $category_name = $rowcat ? $rowcat['title'] : "";
    } else {
        echo "<h3 class='text-center mt-5'>Product not found!</h3>";
    }
} else {
    echo "<h3 class='text-center mt-5'>Product not exist.</h3>";
}
?>

<?php if ($product): ?>
<!-- Single Product Start -->
<div class="container-fluid py-5 mt-5">
    <div class="container py-5">
        <div class="row g-4 mb-5">
            <div class="col-lg-8 col-xl-9">
                <div class="row g-4">

                    <div class="col-lg-6">
                        <div class="border rounded">
                            <img src="./assets/img/products/<?php echo htmlspecialchars($product['image']); ?>"
                                 class="img-fluid rounded" 
                                 alt="<?php echo htmlspecialchars($product['title']); ?>">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <h4 class="fw-bold mb-3"><?php echo htmlspecialchars($product['title']); ?></h4>
                        <p class="mb-3 text-muted"><?php echo htmlspecialchars($category_name); ?></p>

                        <p class="text-dark fs-5 fw-bold mb-1">
                            Old Price: <del><?php echo htmlspecialchars($product["mrp"]); ?> /kg</del>
                        </p>

                        <h5 class="fw-bold text-success mb-3">
                            Price: <?php echo htmlspecialchars($product["price"]); ?> /kg
                        </h5>

                        <p class="mb-4"><?php echo htmlspecialchars($product['short_desc']); ?></p>

                        <!-- <div class="input-group quantity mb-4" style="width: 120px;">
                            <button class="btn btn-sm btn-minus rounded-circle bg-light border">
                                <i class="fa fa-minus"></i>
                            </button>
                            <input type="text" class="form-control form-control-sm text-center border-0" value="1">
                            <button class="btn btn-sm btn-plus rounded-circle bg-light border">
                                <i class="fa fa-plus"></i>
                            </button>
                        </div> -->

                        <a href="?add_to_cart=<?php echo $id; ?>"
                           class="btn border border-secondary rounded-pill px-3 text-primary">
                            <i class="fa fa-shopping-bag me-2 text-primary"></i> Add to cart
                        </a>
                    </div>

                    <div class="col-lg-12 mt-5">
                        <nav>
                            <div class="nav nav-tabs mb-3">
                                <button class="nav-link active border-white border-bottom-0" type="button"
                                        data-bs-toggle="tab" data-bs-target="#nav-desc">Description</button>
                            </div>
                        </nav>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="nav-desc">
                                <p><?php echo htmlspecialchars($product['long_desc']); ?></p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4 col-xl-3">
                <div class="mb-4">
                    <h4>Categories</h4>
                    <ul class="list-unstyled fruite-categorie">
                        <?php
                        $sqlCategories = "SELECT * FROM categories WHERE status='1'";
                        $resCategories = mysqli_query($conn, $sqlCategories);
                        if (mysqli_num_rows($resCategories) > 0) {
                            while ($cat = mysqli_fetch_assoc($resCategories)) {
                                echo '<li><a href="shop.php?cid=' . $cat['id'] . '">
                                    <i class="fas fa-apple-alt me-2"></i>' . htmlspecialchars($cat['title']) . '</a></li>';
                            }
                        } else {
                            echo "<li>No categories found</li>";
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <h3 class="fw-bold mb-4">Related Products</h3>
        <div class="row g-4">
            <?php
            $relatedSql = "SELECT * FROM products 
                           WHERE category_id='$category_id' AND id!='$id' AND status='1' LIMIT 4";
            $relatedRes = mysqli_query($conn, $relatedSql);

            if (mysqli_num_rows($relatedRes) > 0) {
                while ($related = mysqli_fetch_assoc($relatedRes)) { ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="rounded position-relative fruite-item">
                            <div class="fruite-img">
                                <a href="product-detail.php?id=<?php echo $related['id']; ?>">
                                    <img src="./assets/img/products/<?php echo htmlspecialchars($related['image']); ?>"
                                         class="img-fluid w-100 rounded-top"  style="width: 500px; height: 300px; object-fit: cover;"
                                         alt="<?php echo htmlspecialchars($related['title']); ?>">
                                </a>
                            </div>
                            <div class="p-3 border border-secondary border-top-0 rounded-bottom">
                                <h6 class="mb-2"><?php echo htmlspecialchars($related['title']); ?></h6>
                                <p class="mb-2 text-dark fw-bold"><?php echo htmlspecialchars($related['price']); ?> /kg</p>

                                <a href="product-detail.php?id=<?php echo $related['id']; ?>"
                                   class="btn btn-sm border border-secondary rounded-pill px-3 text-primary">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                <?php }
            } else {
                echo "<p>No related products found.</p>";
            } ?>
        </div>
    </div>
</div>
<!-- Single Product End -->

<?php endif; ?>

<?php
require_once("./assets/inc/footer.php");
require_once("./assets/inc/copyrights.php");
require_once("./assets/inc/bottom.php");
?>
</body>
</html>
