<?php
session_start();
if (isset($_SESSION['adminId'])) {
    $accId = $_SESSION['adminId'];
    $login = $_SESSION['adminLogin'];
} else {
    header('Location: candidateLogin.php');
    exit;
}
function redirect($url)
{
    echo '<script>window.location.href = "' . $url . '";</script>';
    exit;
}

// Create Connection

$servername = "YOUR_DB_HOST";
$username = "YOUR_DB_USERNAME";
$password = "YOUR_DB_PASSWORD";
$dbname = "YOUR_DB_NAME";
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check Connection

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}





?>
<!doctype html>
<html lang="en">

<head>
    <title>JobBoard &mdash; Website Template by Colorlib</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


    <link rel="stylesheet" href="css/custom-bs.css">
    <link rel="stylesheet" href="css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="css/bootstrap-select.min.css">
    <link rel="stylesheet" href="fonts/icomoon/style.css">
    <link rel="stylesheet" href="fonts/line-icons/style.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/animate.min.css">
    <link rel="stylesheet" href="css/quill.snow.css">


    <!-- MAIN CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body id="top">

    <div id="overlayer"></div>
    <div class="loader">
        <div class="spinner-border text-primary" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>


    <div class="site-wrap">

        <div class="site-mobile-menu site-navbar-target">
            <div class="site-mobile-menu-header">
                <div class="site-mobile-menu-close mt-3">
                    <span class="icon-close2 js-menu-toggle"></span>
                </div>
            </div>
            <div class="site-mobile-menu-body"></div>
        </div> <!-- .site-mobile-menu -->


        <!-- NAVBAR -->
        <header class="site-navbar mt-3">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="site-logo col-6"><a href="adminDashboard.php">E-Recruitment</a></div>

                    <nav class="mx-auto site-navigation">
                        <ul class="site-menu js-clone-nav d-none d-xl-block ml-0 pl-0">
                            <li><a href="adminDashboard.php" class="nav-link active">Home</a></li>
                            <li class="has-children">
                                <a href="">Pages</a>
                                <ul class="dropdown">
                                    <li><a href="FeedbackAdmin.php">Feedback</a></li>
                                    <li><a href="candidates.php">Candidates</a></li>
                                    <li><a href="recruiters.php">Recruiters</a></li>
                                    <li><a href="job-listings.php">Jobs Listed</a></li>
                                </ul>
                            </li>
                            <?php
                            if (!isset($_SESSION['adminLogin'])) {
                                echo '<li class="d-lg-none"><a href="candidateLogin.php">Log In</a></li>';
                            } ?>
                        </ul>
                    </nav>

                    <div class="right-cta-menu text-right d-flex aligin-items-center col-6">
                        <div class="ml-auto">
                            <?php
                            if (!isset($_SESSION['adminLogin'])) {
                                # code...
                                echo '<a href="candidateLogin.php"
                                    class="btn btn-primary border-width-2 d-none d-lg-inline-block"><span
                                        class="mr-2 icon-lock_outline"></span>Log In</a>';
                            } ?>
                        </div>
                        <a href="#" class="site-menu-toggle js-menu-toggle d-inline-block d-xl-none mt-lg-2 ml-3"><span
                                class="icon-menu h3 m-0 p-0 mt-2"></span></a>
                    </div>

                </div>
            </div>
        </header>

        <!-- HOME -->
        <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');"
            id="home-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-7">
                        <h1 class="text-white font-weight-bold">Feedback</h1>
                        <div class="custom-breadcrumbs">
                            <a href="adminDashboard.php">Home</a> <span class="mx-2 slash">/</span>
                            <span class="text-white"><strong>Feedback</strong></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>



        <section class="site-section">
            <div class="container"><?php
            $sql = "SELECT * FROM feedback WHERE `about`='candidate'";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                ?>
                    <div class="row mb-5 justify-content-center">
                        <div class="col-md-7 text-center">
                            <h2 class="section-title mb-2">Feedback about Candidates</h2>
                        </div>
                    </div>
                    <?php

                    while ($row = mysqli_fetch_array($result)) {
                        $candidateId = $row['accId'];
                        $sql2 = "SELECT * FROM candidate WHERE `id`='$candidateId'";
                        $result2 = mysqli_query($conn, $sql2);
                        $row2 = mysqli_fetch_array($result2);
                        $candidateFirstName = $row2['firstName'];
                        $candidateLastName = $row2['lastName'];
                        ?>
                        <ul class="job-listings mb-2">
                            <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">
                                <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
                                    <div class="job-listing-position custom-width w-100 mb-3 py-3 mb-sm-0">
                                        <h2><?php echo $row['name']; ?></h2>
                                        <strong><?php echo $row['feedback']; ?></strong><br>
                                        <strong>About: <?php echo $candidateFirstName . " " . $candidateLastName; ?></strong>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    <?php }
            } else {
                echo '<div class="alert alert-danger text-center" role="alert">
                No Feedback!
</div>';
            }
            ?>

            </div>
        </section>


        <section class="site-section">
            <div class="container"><?php
            $sql = "SELECT * FROM feedback WHERE `about`='recruiter'";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                ?>
                    <div class="row mb-5 justify-content-center">
                        <div class="col-md-7 text-center">
                            <h2 class="section-title mb-2">Feedback about Recruiters</h2>
                        </div>
                    </div>
                    <?php

                    while ($row = mysqli_fetch_array($result)) {
                        $recruiterId = $row['accId'];
                        $sql2 = "SELECT * FROM recruiter WHERE `id`='$recruiterId'";
                        $result2 = mysqli_query($conn, $sql2);
                        $row2 = mysqli_fetch_array($result2);
                        $recruiterFirstName = $row2['firstName'];
                        $recruiterLastName = $row2['lastName'];
                        ?>
                        <ul class="job-listings mb-2">
                            <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">
                                <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
                                    <div class="job-listing-position custom-width w-100 mb-3 py-3 mb-sm-0">
                                        <h2><?php echo $row['name']; ?></h2>
                                        <strong><?php echo $row['feedback']; ?></strong><br>
                                        <strong>About: <?php echo $recruiterFirstName . " " . $recruiterLastName; ?></strong>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    <?php }
            } else {
                echo '<div class="alert alert-danger text-center" role="alert">
  No Feedback!
</div>';
            }
            ?>

            </div>
        </section>


        <footer class="site-footer">

            <a href="#top" class="smoothscroll scroll-top">
                <span class="icon-keyboard_arrow_up"></span>
            </a>

            <div class="container">
                <div class="row mb-5">
                    <div class="col-6 col-md-3 mb-4 mb-md-0">
                        <h3>Search Trending</h3>
                        <ul class="list-unstyled">
                            <li><a href="#">Web Design</a></li>
                            <li><a href="#">Graphic Design</a></li>
                            <li><a href="#">Web Developers</a></li>
                            <li><a href="#">Python</a></li>
                            <li><a href="#">HTML5</a></li>
                            <li><a href="#">CSS3</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-md-3 mb-4 mb-md-0">
                        <h3>Company</h3>
                        <ul class="list-unstyled">
                            <li><a href="#">About Us</a></li>
                            <li><a href="#">Career</a></li>
                            <li><a href="#">Blog</a></li>
                            <li><a href="#">Resources</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-md-3 mb-4 mb-md-0">
                        <h3>Support</h3>
                        <ul class="list-unstyled">
                            <li><a href="#">Support</a></li>
                            <li><a href="#">Privacy</a></li>
                            <li><a href="#">Terms of Service</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-md-3 mb-4 mb-md-0">
                        <h3>Contact Us</h3>
                        <div class="footer-social">
                            <a href="#"><span class="icon-facebook"></span></a>
                            <a href="#"><span class="icon-twitter"></span></a>
                            <a href="#"><span class="icon-instagram"></span></a>
                            <a href="#"><span class="icon-linkedin"></span></a>
                        </div>
                    </div>
                </div>

                <div class="row text-center">
                    <div class="col-12">
                        <p class="copyright"><small>
                                <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                                Copyright &copy;
                                <script>document.write(new Date().getFullYear());</script> All rights reserved | This
                                template is made
                                with <i class="icon-heart text-danger" aria-hidden="true"></i> by <a
                                    href="https://colorlib.com" target="_blank">Colorlib</a>
                                <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                            </small></p>
                    </div>
                </div>
            </div>
        </footer>

    </div>

    <!-- SCRIPTS -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/isotope.pkgd.min.js"></script>
    <script src="js/stickyfill.min.js"></script>
    <script src="js/jquery.fancybox.min.js"></script>
    <script src="js/jquery.easing.1.3.js"></script>

    <script src="js/jquery.waypoints.min.js"></script>
    <script src="js/jquery.animateNumber.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/quill.min.js"></script>


    <script src="js/bootstrap-select.min.js"></script>

    <script src="js/custom.js"></script>



</body>

</html>