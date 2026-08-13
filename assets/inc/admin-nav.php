<nav class="pc-sidebar">
  <div class="navbar-wrapper">
    <div class="m-header">
      <a href="../dashboard/index.html" class="b-brand text-primary">
        <!-- ========   Change your logo from here   ============ -->
        <img src="../assets/images/logo-white.svg" class="img-fluid logo-lg" alt="logo">
      </a>
    </div>
    <div class="navbar-content">
      <ul class="pc-navbar">
        <li class="pc-item <?php 
echo($pageName == "dashboard")?"active":"";
?>">
          <a href="../admin/dashboard.php" class="pc-link">
            <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
            <span class="pc-mtext">Dashboard</span>
          </a>
        </li>
         <li class="pc-item <?php 
echo($pageName == "categories")?"active":"";
?>">
          <a href="../admin/categories.php" class="pc-link">
            <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
            <span class="pc-mtext">Categories</span>
          </a>
        </li>
         <li class="pc-item <?php 
echo($pageName == "products")?"active":"";
?>">
          <a href="../admin/products.php" class="pc-link">
            <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
            <span class="pc-mtext">Products</span>
          </a>
        </li>
         <li class="pc-item <?php 
echo($pageName == "manage-categories")?"active":"";
?>">
          <a href="../admin/manage-categories.php" class="pc-link">
            <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
            <span class="pc-mtext">Manage Categories</span>
          </a>
        </li>
        <li class="pc-item <?php 
echo($pageName == "manage-products")?"active":"";
?>">
          <a href="../admin/manage-products.php" class="pc-link">
            <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
            <span class="pc-mtext">Manage Product</span>
          </a>
        </li>
        <li class="pc-item <?php 
echo($pageName == "show-contact.php")?"active":"";
?>">
          <a href="../admin/show-contact.php" class="pc-link">
            <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
            <span class="pc-mtext">Contact</span>
          </a>
        </li>
         <li class="pc-item <?php 
echo($pageName == "add-admin.php")?"active":"";
?>">
          <a href="../admin/add-admin.php" class="pc-link">
            <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
            <span class="pc-mtext">Add Admin</span>
          </a>
        </li>
         <li class="pc-item <?php 
echo($pageName == "users-list.php")?"active":"";
?>">
          <a href="../admin/users-list.php" class="pc-link">
            <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
            <span class="pc-mtext">Users List</span>
          </a>
        </li>
</ul>
        
        </div>
      </div>
    </div>
  </div>
</nav>
