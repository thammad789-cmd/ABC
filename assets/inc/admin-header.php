<header class="pc-header">
    <div class="header-wrapper">
        <!-- [Mobile Media Block] start -->
        <div class="me-auto pc-mob-drp">
            <ul class="list-unstyled">
                <!-- ======= Menu collapse Icon ===== -->
                <li class="pc-h-item pc-sidebar-collapse">
                    <a href="#" class="pc-head-link ms-0" id="sidebar-hide">
                        <i class="ti ti-menu-2"></i>
                    </a>
                </li>
                <li class="pc-h-item pc-sidebar-popup">
                    <a href="#" class="pc-head-link ms-0" id="mobile-collapse">
                        <i class="ti ti-menu-2"></i>
                    </a>
                </li>
            </ul>
        </div>
        <!-- [Mobile Media Block end] -->
        <div class="ms-auto">
            <ul class="list-unstyled">
                <li class="dropdown pc-h-item header-user-profile">
                    <a class="pc-head-link dropdown-toggle arrow-none me-0 d-flex align-items-center"
                        data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false"
                        data-bs-auto-close="outside" aria-expanded="false">
                        <span class="fw-semibold">
                            <?php echo $_SESSION['NAME']; ?>
                        </span>
                    </a>

                    <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
                        <div class="dropdown-header">
                            <div class="d-flex mb-1">
                                <a href="#" class="flex-shrink-0">
                                    <?php
// image upload
$profileImagePath = (!empty($_SESSION['IMAGE']) && file_exists("../assets/img/admin/" . $_SESSION['IMAGE']))
    ? "../assets/img/admin/" . $_SESSION['IMAGE']
    : "../assets/images/user/car.jpg";
?>
                                    <img src="<?php echo $profileImagePath . '?v=' . time(); ?>" alt="user-image"
                                        class="user-avtar wid-35 rounded-circle">
                                </a>

                                <a href="admin-profile.php" class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">
                                        <?php echo $_SESSION['NAME']; ?>
                                    </h6>
                                    <span>Edit Profile</span>
                                </a>
                                <?php echo '<a href="?action=logout" class="display-6"><i class="ti ti-power text-danger"></i></a>';?>

                            </div>
                        </div>

                </li>
            </ul>
        </div>
    </div>
</header>