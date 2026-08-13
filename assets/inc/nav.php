  <?php
  ob_start();
  
session_start();
if (isset($_GET["action"]) && $_GET["action"] === "logout") {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}
//delete product from wishlist
$user_id = $_SESSION['user_id'];

if (isset($_GET['wpid'])) {
    $wpid = getSafe($conn, $_GET['wpid']);
    $deleteQuery = "DELETE FROM wishlist WHERE id='$wpid' AND user_id='$user_id'";
    if (mysqli_query($conn, $deleteQuery)) {
        $_SESSION['msg'] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
            <strong>Success!</strong> Product Deleted.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    } else {
        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
            <strong>Failed!</strong> Could not delete product.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    }
    header("Location: wishlist.php");
    exit();
}
//delete product form cart
if (isset($_GET['cpid'])) {
    $cpid = getSafe($conn, $_GET['cpid']);
    $deleteQuery = "DELETE FROM cart WHERE id='$cpid' AND user_id='$user_id'";
    if (mysqli_query($conn, $deleteQuery)) {
        $_SESSION['msg'] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
            <strong>Success!</strong> Product Deleted.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    } else {
        $_SESSION['msg'] = '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
            <strong>Failed!</strong> Could not delete product.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    }
    header("Location: cart.php");
    exit();
}

// Category Filtering 
if (isset($_GET["cid"])) {
    $cid = getSafe($conn, $_GET["cid"]);
    $sqlProducts = "SELECT * FROM products WHERE status = '1' AND category_id = '$cid'";
} else {
    $sqlProducts = "SELECT * FROM products WHERE status = '1'";
}
//add to cart
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

if (isset($_GET["add_to_cart"]) && !empty($_GET["add_to_cart"])) {
    if ($user_id == 0) {
        $_SESSION["msg"] = '<div class="alert alert-warning alert-dismissible fade show msg" role="alert">
            <strong>Warning!</strong> Login Required.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
        header("Location: login.php");
        exit();
    }

    $add_to_cart = getSafe($conn, $_GET["add_to_cart"]);

    $res = mysqli_query($conn, "SELECT id, title, price, image FROM products WHERE id='$add_to_cart'");
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $product_id = $row['id'];
        $title = getSafe($conn, $row['title']);
        $price = $row['price'];
        $image = getSafe($conn, $row['image']);

        $checkCart = mysqli_query($conn, "SELECT * FROM cart WHERE product_id='$product_id' AND user_id='$user_id'");
if (mysqli_num_rows($checkCart) > 0) {
    $_SESSION["msg"] = '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
        <strong>Notice!</strong> Product already in your cart.
    </div>';
    $currentPage = strtok($_SERVER["REQUEST_URI"], '?'); 
    header("Location: $currentPage");
    exit();
}
 else {
            $query = "INSERT INTO cart (user_id, product_id, title, price, image, qty) 
                      VALUES ('$user_id', '$product_id', '$title', '$price', '$image', 1)";
            if (mysqli_query($conn, $query)) {
                $_SESSION["msg"] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
                    <strong>Success!</strong> Product added to cart successfully.
                </div>';
                header("Location: $pageName");
                exit();
            } else {
                $_SESSION["msg"] = '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
                    <strong>Error!</strong> Could not add product to cart.
                </div>';
            }
        }
    } else {
        $_SESSION["msg"] = '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
            <strong>Error!</strong> Product not found.
        </div>';
    }
} 

//add to wishlist
if (isset($_GET["add_to_wishlist"]) && !empty($_GET["add_to_wishlist"])) {
    if ($user_id == 0) {
        $_SESSION["msg"] = '<div class="alert alert-warning alert-dismissible fade show msg" role="alert">
            <strong>Warning!</strong> Login Required.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
        header("Location: login.php");
        exit();
    }

    $add_to_wishlist = getSafe($conn, $_GET["add_to_wishlist"]);

    $res = mysqli_query($conn, "SELECT id, title, price, image FROM products WHERE id='$add_to_wishlist'");
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $product_id = $row['id'];
        $title = getSafe($conn, $row['title']);
        $price = $row['price'];
        $image = getSafe($conn, $row['image']);

        $checkwishlist = mysqli_query($conn, "SELECT * FROM wishlist WHERE product_id='$product_id' AND user_id='$user_id'");
        if (mysqli_num_rows($checkwishlist) > 0) {
            $_SESSION["msg"] = '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
                <strong>Notice!</strong> Product already in your wishlist.
            </div>';
        } else {
            $query = "INSERT INTO wishlist (user_id, product_id, title, price, image, qty) 
                      VALUES ('$user_id', '$product_id', '$title', '$price', '$image', 1)";
            if (mysqli_query($conn, $query)) {
                $_SESSION["msg"] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
                    <strong>Success!</strong> Product added to wishlist successfully.
                </div>';
            } else {
                $_SESSION["msg"] = '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
                    <strong>Error!</strong> Could not add product to wishlist.
                </div>';
            }
        }
    } else {
        $_SESSION["msg"] = '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
            <strong>Error!</strong> Product not found.
        </div>';
    }
}

?>
  <div class="container-fluid fixed-top">
      <?php
    if (isset($_SESSION["msg"])) {
    echo $_SESSION["msg"];
    unset($_SESSION["msg"]);
    }
    ?>
      <div class="container topbar bg-primary d-none d-lg-block">
          <div class="d-flex justify-content-between">
              <div class="top-info ps-2">
                  <small class="me-3"><i class="fas fa-map-marker-alt me-2 text-secondary"></i> <a href="#"
                          class="text-white">123 Street, New York</a></small>
                  <small class="me-3"><i class="fas fa-envelope me-2 text-secondary"></i><a href="#"
                          class="text-white">Email@Example.com</a></small>
              </div>
              <div class="top-link pe-2">
                  <a href="#" class="text-white"><small class="text-white mx-2">Privacy Policy</small>/</a>
                  <a href="#" class="text-white"><small class="text-white mx-2">Terms of Use</small>/</a>
                  <a href="#" class="text-white"><small class="text-white ms-2">Sales and Refunds</small></a>
              </div>
          </div>
      </div>
      <div class="container px-0">
          <nav class="navbar navbar-light bg-white navbar-expand-xl">
              <a href="index.php" class="navbar-brand">
                  <h1 class="text-primary display-6">E Commerce</h1>
              </a>
              <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse"
                  data-bs-target="#navbarCollapse">
                  <span class="fa fa-bars text-primary"></span>
              </button>
              <div class="collapse navbar-collapse bg-white" id="navbarCollapse">
                  <div class="navbar-nav mx-auto">
                      <a href="index.php" class="nav-item nav-link <?php 
echo($pageName == "index")?"active":"";
?>">Home</a>
                      <a href="shop.php" class="nav-item nav-link <?php 
echo($pageName == "shop")?"active":"";
?>">Shop</a>
                      <a href="contact.php" class="nav-item nav-link <?php 
echo($pageName == "contact")?"active":"";
?>">Contact</a>
                      <div class="nav-item dropdown">
                          <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                          <div class="dropdown-menu m-0 bg-secondary rounded-0">
                              <a href="chackout.php" class="dropdown-item <?php 
echo($pageName == "checkout")?"active":"";
?>">Chackout</a>
                              <a href="orders.php" class="dropdown-item <?php 
echo($pageName == "orders")?"active":"";
?>">Orders</a>
                          </div>
                      </div>
                  </div>
                  <div class="d-flex m-3 me-0">
                      <a href="cart.php" class="position-relative me-4 my-auto">
                          <i class="fa fa-shopping-cart fa-2x"></i>
                          <?php
if (isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0) {
    $user_id = $_SESSION['user_id'];
    $countCartItems = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id'");
    $cart_count = mysqli_num_rows($countCartItems);
} else {
    $cart_count = 0;
}
?>

                          <span
                              class="position-absolute bg-secondary rounded-circle d-flex align-items-center justify-content-center text-dark px-1"
                              style="top: -5px; left: 15px; height: 20px; min-width: 20px;">
                              <?php echo $cart_count; ?>
                          </span>
                          <?php
if (isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0) {
    $user_id = $_SESSION['user_id'];
    $countWishlistItems = mysqli_query($conn, "SELECT * FROM wishlist WHERE user_id='$user_id'");
    $wishlist_count = mysqli_num_rows($countWishlistItems);
} else {
    $wishlist_count = 0;
}
?>
                      </a>
                      <a href="wishlist.php" class="position-relative me-4 my-auto">
                          <i class="fa fa-shopping-bag fa-2x"></i>
                          <span
                              class="position-absolute bg-secondary rounded-circle d-flex align-items-center justify-content-center text-dark px-1"
                              style="top: -5px; left: 15px; height: 20px; min-width: 20px;"><?php echo $wishlist_count; ?></span>
                      </a>
                      <a href="login.php" class="btn btn-sm btn-success">
                          <?php 
                    if (isset($_SESSION['NAME']) && !empty($_SESSION['NAME'])) {echo $_SESSION['NAME'];
                    } 
                    else {echo "Login";}
    ?>
                      </a>

                      <form method="post" class="my-auto mx-3">
                          <?php echo '<a href="?action=logout" class="btn btn-sm btn-danger">Logout</a>';?>
                      </form>

                  </div>
              </div>
          </nav>
      </div>
  </div>