<?php
require_once("./assets/inc/config.php");
require_once("./assets/inc/function.php");
require_once("./assets/inc/top.php");
?>

<body>

    <?php
require_once("./assets/inc/spinner.php");
require_once("./assets/inc/nav.php");
require_once("./assets/inc/single-header.php");
if(isset($_POST["btn_msg"])){
    $name = getSafe($conn, $_POST["name"]);
    $email = getSafe($conn, $_POST["email"]);
    $msg = getSafe($conn, $_POST["msg"]);
     $created_at = date('Y-m-d');
        $sql = "INSERT INTO contacts (name, email, massage, created_at)
                VALUES ('$name', '$email', '$msg', '$created_at')";
        $res = mysqli_query($conn, $sql);
         if ($res) {
            $_SESSION["msg"] = '<div class="alert alert-success alert-dismissible fade show msg" role="alert">
                <strong>Success!</strong> Massage Send successfully.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
        } else {
            $_SESSION["msg"] = '<div class="alert alert-danger alert-dismissible fade show msg" role="alert">
                <strong>Error!</strong> Massage not Send.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
        }
}
?>


    <!-- Contact Start -->
    <div class="container-fluid contact py-5">
         <?php
                        if (isset($_SESSION["msg"])) {
                            echo $_SESSION["msg"];
                            unset($_SESSION["msg"]);
                        }
                        ?>
        <div class="container py-5">
            <div class="p-5 bg-light rounded">
                <div class="row g-4">
                    <div class="col-lg-12">
                        <div class="h-100 rounded">
                            <iframe class="rounded w-100" style="height: 400px;"
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d387191.33750346623!2d-73.97968099999999!3d40.6974881!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sbd!4v1694259649153!5m2!1sen!2sbd"
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <form action="" class="" method="POST">
                            <input type="text" class="w-100 form-control border-0 py-3 mb-4" placeholder="Your Name" name="name">
                            <input type="email" class="w-100 form-control border-0 py-3 mb-4"
                                placeholder="Enter Your Email" name="email">
                            <textarea class="w-100 form-control border-0 mb-4" rows="5" cols="10"
                                placeholder="Your Message" name="msg"></textarea>
                            <button class="w-100 btn form-control border-secondary py-3 bg-white text-primary "
                                type="submit" name="btn_msg">Submit</button>
                        </form>
                    </div>
                    <div class="col-lg-5">
                        <div class="d-flex p-4 rounded mb-4 bg-white">
                            <i class="fas fa-map-marker-alt fa-2x text-primary me-4"></i>
                            <div>
                                <h4>Address</h4>
                                <p class="mb-2">123 Street New York.USA</p>
                            </div>
                        </div>
                        <div class="d-flex p-4 rounded mb-4 bg-white">
                            <i class="fas fa-envelope fa-2x text-primary me-4"></i>
                            <div>
                                <h4>Mail Us</h4>
                                <p class="mb-2">info@example.com</p>
                            </div>
                        </div>
                        <div class="d-flex p-4 rounded bg-white">
                            <i class="fa fa-phone-alt fa-2x text-primary me-4"></i>
                            <div>
                                <h4>Telephone</h4>
                                <p class="mb-2">(+012) 3456 7890</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->


    <!-- Footer Start -->
    <?php
       require_once("./assets/inc/footer.php")
       ?>
    <!-- Footer End -->

    <!-- Copyright Start -->
    <?php
         require_once("./assets/inc/copyrights.php")
        ?>

    <?php
   require_once("./assets/inc/bottom.php");
   ?>