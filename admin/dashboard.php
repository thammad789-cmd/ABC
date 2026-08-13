 <?php 
 require_once("../assets/inc/auth.php");
 require_once("../assets/inc/admin-top.php");
 if (isset($_GET["status"]) && isset($_GET["id"])) {
    $status = getSafe($conn, $_GET["status"]);
    $id = getSafe($conn, $_GET["id"]);
    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id='$id'");
}
 ?>
<!-- [Head] end -->
<!-- [Body] Start -->

<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">

 <!-- [ Sidebar Menu ] start -->
 <?php require_once("../assets/inc/admin-nav.php");?>
<!-- [ Sidebar Menu ] end --> <!-- [ Header Topbar ] start -->
 <?php require_once("../assets/inc/admin-header.php");?>
<!-- [ Header ] end -->
  <!-- [ Main Content ] start -->
  <div class="pc-container">
    <div class="pc-content">
      <!-- [ breadcrumb ] start -->
      <?php require_once("../assets/inc/admin-breadcrumb.php");?>
      <!-- [ breadcrumb ] end -->
      <!-- [ Main Content ] start -->
      <div class="row">
        <!-- [ sample-page ] start -->
        <div class="col-md-6 col-xl-3">
       <a href="show-contact.php">
           <div class="card">
            <div class="card-body">
              <h6 class="mb-2 f-w-400 text-muted">Total Contacts</h6>
              <?php
           if (isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0) {
    $user_id = $_SESSION['user_id'];
    $countContact = mysqli_query($conn, "SELECT * FROM contacts");
    $contact_count = mysqli_num_rows( $countContact);
} else {
    $contact_count = 0;
}
              ?>
              <h4 class="mb-3"><?php echo $contact_count; ?></h4>
            </div>
          </div>
       </a>
        </div>
        <div class="col-md-6 col-xl-3">
          <a href="users-list.php">
              <div class="card">
            <div class="card-body">
              <h6 class="mb-2 f-w-400 text-muted">Total Users</h6>
               <?php
           if (isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0) {
    $user_id = $_SESSION['user_id'];
    $countusers = mysqli_query($conn, "SELECT * FROM users");
    $users_count = mysqli_num_rows( $countusers);
} else {
    $users_count = 0;
}
              ?>
              <h4 class="mb-3"><?php echo $users_count; ?></h4>
            </div>
          </div>
          </a>
        </div>
        <div class="col-md-6 col-xl-3">
          <div class="card">
            <div class="card-body">
              <h6 class="mb-2 f-w-400 text-muted">Total Order</h6>
               <?php
           if (isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0) {
    $user_id = $_SESSION['user_id'];
    $countOrders = mysqli_query($conn, "SELECT * FROM orders");
    $Orders_count = mysqli_num_rows( $countOrders);
} else {
    $Orders_count = 0;
}
              ?>
              <h4 class="mb-3"><?php echo $Orders_count; ?></h4>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xl-3">
        <a href="product.php">
            <div class="card">
            <div class="card-body">
              <h6 class="mb-2 f-w-400 text-muted">Total Products</h6>
                <?php
           if (isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0) {
    $user_id = $_SESSION['user_id'];
    $countProducts = mysqli_query($conn, "SELECT * FROM products");
    $Products_count = mysqli_num_rows( $countProducts);
} else {
    $Products_count = 0;
}
              ?>
              <h4 class="mb-3"><?php echo $Products_count; ?></h4>
            </div>
          </div>
        </a>
        </div>


        <div class="col-md-12 ">
          <h5 class="mb-3">Orders</h5>
          <div class="card tbl-card">
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-hover table-borderless mb-0">
                  <thead>
                    <tr>
                       <th>#</th>
                      <th>id</th>
                      <th>User NAME</th>
                      <th>TOTAL Order</th>
                      <th>TOTAL</th>
                      <th>STATUS</th>
                      <th class="text-end">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                     <?php 
                                        $sql = "SELECT * FROM orders ORDER BY id DESC"; 
                                        $res = mysqli_query($conn, $sql); 
                                        if (mysqli_num_rows($res) > 0) {     
                                            $sr = 1;
                                            while ($row = mysqli_fetch_assoc($res)) { ?>
                    <tr>
                      <td><?php echo $sr++; ?></td>
                       <td><?php echo $row["id"]; ?></td>
                      <td><?php echo $row["name"]; ?></td>
                      <td><?php echo $row["name"]; ?></td>
                      <td><?php echo $row["total"]; ?></td>
                      <td> <?php 
                                                if ($row["status"] == 1) {
                                                    echo '<a href="?status=0&id='. $row["id"] .'" class="btn btn-sm btn-success">Delerived</a>';
                                                } 
                                                else {
                                                    echo '<a href="?status=1&id='. $row["id"] .'" class="btn btn-sm btn-warning">Pending</a>';
                                                }
                                                ?></td>
                      <td class="text-end"><a href="order-detail.php">Detail</a></td>
                    </tr>
                      <?php 
                                            }  
                                        } else {
                                            echo '<tr><td colspan="6">No categories found.</td></tr>';
                                        }     
                                        ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- [ Main Content ] end -->
  <?php require_once("../assets/inc/admin-footer.php");?>
<?php require_once("../assets/inc/admin-bottom.php");?>