<?php
require_once("./assets/inc/function.php");
require_once("./assets/inc/top.php");
?>
<body>
    <?php
require_once("./assets/inc/spinner.php");
require_once("./assets/inc/nav.php"); 
require_once("./assets/inc/single-header.php");
?>
<!-- Fruits Shop Start -->
<div class="container-fluid fruite py-5">
    <div class="container py-5">
        <h1 class="mb-4">Fresh Fruits Shop</h1>
        <div class="row g-4">
            <div class="col-lg-12">
                <div class="row g-4">
                    <!-- Sidebar: Categories -->
                    <div class="col-lg-3">
                        <div class="row g-4">
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <h4>Categories</h4>
                                    <ul class="list-unstyled fruite-categorie">
                                         <li>
                                                    <div class="d-flex justify-content-between fruite-name">
                                                        <a href="shop.php">
                                                            <i class="fas fa-apple-alt me-2"></i>
                                                           All Products
                                                        </a>
                                                    </div>
                                                </li>
                                        <?php 
                                        $sqlCategories = "SELECT * FROM categories WHERE status='1'"; 
                                        $resCategories = mysqli_query($conn, $sqlCategories); 
                                        if (mysqli_num_rows($resCategories) > 0) {     
                                            while ($row = mysqli_fetch_assoc($resCategories)) { ?>
                                               <li>
                                                    <div class="d-flex justify-content-between fruite-name">
                                                        <a href="shop.php?cid=<?php echo $row['id']; ?>">
                                                            <i class="fas fa-apple-alt me-2"></i>
                                                            <?php echo htmlspecialchars($row['title']); ?>
                                                        </a>
                                                    </div>
                                                </li>
                                            <?php }  
                                        } else {
                                            echo '<p>No categories found.</p>';
                                        }     
                                        ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Products Section -->
                    <div class="col-lg-9">
                        <div class="row g-4 justify-content-center">
                            <?php
                            $resProducts = mysqli_query($conn, $sqlProducts); 
                            if (mysqli_num_rows($resProducts) > 0) {     
                                while ($row = mysqli_fetch_assoc($resProducts)) { 
                                    $category_id = $row["category_id"];
                                    $rescat = mysqli_query($conn, "SELECT title FROM categories WHERE id = '$category_id' AND status = '1'");
                                    $rowcat = mysqli_fetch_assoc($rescat);
                                    $category_name = $rowcat ? $rowcat['title'] : '';
                            ?>
                            <!-- Product Card -->
                            <div class="col-md-6 col-lg-6 col-xl-4">
                                <div class="rounded position-relative fruite-item">
                                    <div class="fruite-img">
                                        <a href="product-detail.php?id=<?php echo $row['id']; ?>">
                                            <img src="./assets/img/products/<?php echo htmlspecialchars($row['image']); ?>"
                                                class="img-fluid w-100 rounded-top"
                                                alt="<?php echo htmlspecialchars($row['title']); ?>"
                                                style="width: 500px; height: 300px; object-fit: cover;">
                                        </a>
                                    </div>
                                    <div class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                                        style="top: 10px; left: 10px;">
                                        <?php echo htmlspecialchars($category_name); ?>
                                    </div>
                                    <div class="p-4 border border-secondary border-top-0 rounded-bottom"
                                        style="height: 300px;">
                                        <h4>
                                            <a href="product-detail.php?id=<?php echo $row['id']; ?>"
                                                class="text-dark text-decoration-none">
                                                <?php echo htmlspecialchars($row["title"]); ?>
                                            </a>
                                        </h4>
                                        <p><?php echo htmlspecialchars($row["short_desc"]); ?></p>
                                        <div class="d-flex justify-content-between flex-lg-wrap">
                                            <p class="text-dark fs-5 fw-bold mb-2">
                                                Price: ₹<?php echo htmlspecialchars($row["price"]); ?> /kg
                                            </p>
                                            <p class="text-dark fs-5 fw-bold mb-2">
                                                Old Price: ₹<?php echo htmlspecialchars($row["mrp"]); ?> /kg
                                            </p>
                                            <a href="?add_to_cart=<?php echo $row['id']; ?>"
                                                class="btn border border-secondary rounded-pill px-3 text-primary">
                                                <i class="fa fa-shopping-bag me-2 text-primary"></i> Add to cart
                                            </a>
                                             <a href="?add_to_wishlist=<?php echo $row['id']; ?>"
                                                    class="btn border border-secondary rounded-pill px-3 text-primary">
                                                    <i class="fa fa-heart"></i> 
                                                </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                                } 
                            } else {
                                echo '<p>No products found.</p>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<?php require_once("./assets/inc/footer.php"); ?>
<?php require_once("./assets/inc/copyrights.php"); ?>
<?php require_once("./assets/inc/bottom.php"); ?>
</body>
</html>
