<?php
require_once("../assets/inc/auth.php");
require_once("../assets/inc/admin-top.php");

// Default values
$row = [
    "category_id" => "",
    "title" => "",
    "label" => "",
    "status" => "1",
    "rating" => "1",
    "price" => "",
    "mrp" => "",
    "qty" => "",
    "short_desc" => "",
    "long_desc" => "",
    "image" => "",
];

$pageFilter = "Add Product";

// Editing existing product
if (isset($_GET["id"]) && !empty($_GET["id"])) {
    $id = getSafe($conn, $_GET["id"]);
    $pageFilter = "Update Product";
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
    } else {
        $_SESSION["msg"] = '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
            <strong>Error!</strong> Product not found.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
        header("Location: products.php");
        exit;
    }
}

// Add or Update
if (isset($_POST["btn_submit"])) {
    $category_id = getSafe($conn, $_POST["category_id"]);
    $txt_title = getSafe($conn, $_POST["txt_title"]);
    $txt_label = getSafe($conn, $_POST["txt_label"]);
    $txt_status = getSafe($conn, $_POST["txt_status"]);
    $txt_rating = getSafe($conn, $_POST["txt_rating"]);
    $txt_price = getSafe($conn, $_POST["txt_price"]);
    $txt_mrp = getSafe($conn, $_POST["txt_mrp"]);
    $txt_qty = getSafe($conn, $_POST["txt_qty"]);
    $txt_shdesc = getSafe($conn, $_POST["txt_shdesc"]);
    $txt_lodes = getSafe($conn, $_POST["txt_lodes"]);
    $created_at = date('Y-m-d');

    // Image Upload
    $imgName = $row["image"];
    if (!empty($_FILES["txt_image"]["name"])) {
        $fileTmp = $_FILES["txt_image"]["tmp_name"];
        $fileName = time() . "_" . basename($_FILES["txt_image"]["name"]);
        $targetPath = "../assets/img/products/" . $fileName;
        if (move_uploaded_file($fileTmp, $targetPath)) {
            $imgName = $fileName;
        }
    } elseif (isset($_POST["old_image"])) {
        $imgName = $_POST["old_image"];
    }

    // Update
    if (isset($_GET["id"]) && !empty($_GET["id"])) {
        $sql = "UPDATE products SET 
                    category_id='$category_id',
                    title='$txt_title',
                    label='$txt_label',
                    status='$txt_status',
                    rating='$txt_rating',
                    price='$txt_price',
                    mrp='$txt_mrp',
                    qty='$txt_qty',
                    short_desc='$txt_shdesc',
                    long_desc='$txt_lodes',
                    image='$imgName'
                WHERE id='$id'";
        $res = mysqli_query($conn, $sql);
        if ($res) {
            $_SESSION["msg"] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
                <strong>Success!</strong> Product updated successfully.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
        } else {
            $_SESSION["msg"] = '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
                <strong>Error!</strong> Product not updated.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
        }
        header("Location: products.php");
        exit;
    } 
    // Insert
    else {
        $sql = "INSERT INTO products 
                (category_id, title, label, status, rating, price, mrp, qty, short_desc, long_desc, image, created_at)
                VALUES 
                ('$category_id', '$txt_title', '$txt_label', '$txt_status', '$txt_rating', '$txt_price', '$txt_mrp', '$txt_qty', '$txt_shdesc', '$txt_lodes', '$imgName', '$created_at')";
        $res = mysqli_query($conn, $sql);
        if ($res) {
            $_SESSION["msg"] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
                <strong>Success!</strong> Product added successfully.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
        } else {
            $_SESSION["msg"] = '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
                <strong>Error!</strong> Product not added.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
        }
        header("Location: products.php");
        exit;
    }
}
?>

<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">
    <?php 
require_once("../assets/inc/admin-nav.php"); 
require_once("../assets/inc/admin-header.php"); 
?>

    <section class="pc-container">
        <div class="pc-content">
            <?php require_once("../assets/inc/admin-breadcrumb.php"); ?>

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header text-end">
                            <a href="products.php" class="btn btn-sm btn-primary">View All</a>
                        </div>
                        <div class="card-body">
                            <h1 class="mb-5"><?php echo $pageFilter; ?></h1>

                            <form id="validate-me" class="row" action="" method="post" enctype="multipart/form-data">
                                <div class="col-lg-3 col-md-4 mb-2">
                                    <label for="category_id">Category</label>
                                    <select name="category_id" id="category_id" class="form-control" required>
                                        <option value="" hidden>Select Category</option>
                                        <?php
                                    $resCat = mysqli_query($conn, "SELECT * FROM categories WHERE status='1' ORDER BY title ASC");
                                    while ($rowCat = mysqli_fetch_assoc($resCat)) {
                                        $selected = ($row['category_id'] == $rowCat['id']) ? 'selected' : '';
                                        echo '<option value="' . $rowCat['id'] . '" ' . $selected . '>' . $rowCat['title'] . '</option>';
                                    }
                                    ?>
                                    </select>
                                </div>

                                <div class="col-lg-3 col-md-4 mb-2">
                                    <label for="txt_title">Title</label>
                                    <input type="text" name="txt_title" id="txt_title" class="form-control" required
                                        value="<?php echo htmlspecialchars($row['title']); ?>">
                                </div>

                                <div class="col-lg-3 col-md-4 mb-2">
                                    <label for="txt_label">Label</label>
                                    <input type="text" name="txt_label" id="txt_label" class="form-control"
                                        value="<?php echo htmlspecialchars($row['label']); ?>">
                                </div>

                                <div class="col-lg-3 col-md-4 mb-2">
                                    <label for="txt_image">Image</label>
                                    <input type="file" name="txt_image" id="txt_image" class="form-control">
                                    <input type="hidden" name="old_image"
                                        value="<?php echo htmlspecialchars($row['image']); ?>">
                                </div>

                                <div class="col-lg-3 col-md-4 mb-2">
                                    <label for="txt_status">Status</label>
                                    <select name="txt_status" id="txt_status" class="form-control" required>
                                        <option value="1" <?php echo ($row['status'] == '1') ? 'selected' : ''; ?>>
                                            Active</option>
                                        <option value="0" <?php echo ($row['status'] == '0') ? 'selected' : ''; ?>>
                                            Inactive</option>
                                    </select>
                                </div>

                                <div class="col-lg-2 col-md-3 mb-2">
                                    <label for="txt_price">Price</label>
                                    <input type="text" name="txt_price" id="txt_price" class="form-control" required
                                        value="<?php echo htmlspecialchars($row['price']); ?>">
                                </div>

                                <div class="col-lg-2 col-md-3 mb-2">
                                    <label for="txt_mrp">Old Price</label>
                                    <input type="text" name="txt_mrp" id="txt_mrp" class="form-control" required
                                        value="<?php echo htmlspecialchars($row['mrp']); ?>">
                                </div>

                                <div class="col-lg-2 col-md-3 mb-2">
                                    <label for="txt_qty">Quantity</label>
                                    <input type="text" name="txt_qty" id="txt_qty" class="form-control" required
                                        value="<?php echo htmlspecialchars($row['qty']); ?>">
                                </div>

                                <div class="col-lg-3 col-md-4 mb-2">
                                    <label for="txt_rating">Rating</label>
                                    <select name="txt_rating" id="txt_rating" class="form-control" required>
                                        <?php for ($i = 1; $i <= 5; $i++) {
                                        echo '<option value="' . $i . '" ' . ($row['rating'] == $i ? 'selected' : '') . '>' . $i . '</option>';
                                    } ?>
                                    </select>
                                </div>

                                <div class="col-lg-6 col-md-8 mb-2">
                                    <label for="txt_shdesc">Short Description</label>
                                    <textarea name="txt_shdesc" id="txt_shdesc" class="form-control"
                                        required><?php echo htmlspecialchars($row['short_desc']); ?></textarea>
                                </div>

                                <div class="col-lg-6 col-md-8 mb-2">
                                    <label for="txt_lodes">Long Description</label>
                                    <textarea name="txt_lodes" id="txt_lodes" class="form-control"
                                        required><?php echo htmlspecialchars($row['long_desc']); ?></textarea>
                                </div>

                                <div class="col-lg-12 mt-3">
                                    <button class="btn btn-primary" type="submit"
                                        name="btn_submit"><?php echo $pageFilter; ?></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php 
require_once("../assets/inc/admin-footer.php"); 
require_once("../assets/inc/admin-bottom.php"); 
?>
</body>

</html>