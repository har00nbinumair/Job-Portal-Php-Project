<?php
session_start();
if (isset($_SESSION['candidateId'])) {
    $accId = $_SESSION['candidateId'];
}
if (isset($_POST['viewJob'])) {
    $jobId = $_POST['jobId'];
} else {
    header("Location: candidateDashboard.php");
    exit();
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

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="css/style.css">

</head>

<body id="top">

    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous"
        src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v21.0"></script>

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
                    <div class="site-logo col-6"><a href="candidateDashboard.php">E-RECRUITEMENT</a></div>

                    <nav class="mx-auto site-navigation">
                    <ul class="site-menu js-clone-nav d-none d-xl-block ml-0 pl-0">
                            <li><a href="candidateDashboard.php" class="nav-link active">Home</a></li>
                            <li class="has-children">
                                <a href="#">Pages</a>
                                <ul class="dropdown">
                                    <li><a href="candidate-feedback.php">Feedback</a></li>
                                    <li><a href="my-applications.php">My Applications</a></li>
                                </ul>
                            </li>
                            <?php
                            if (isset($accId)) {
                                ?>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                            class="bi bi-bell " viewBox="0 0 16 16">
                                            <path
                                                d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4 4 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4 4 0 0 0-3.203-3.92zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5 5 0 0 1 13 6c0 .88.32 4.2 1.22 6" />
                                        </svg>
                                        <?php
                                        $notificationQuery1 = "SELECT * FROM `interview` WHERE `status`='0' AND `accId`='$accId'";
                                        $notificationQuery2 = "SELECT * FROM `application` WHERE `status`='Shortlisted' AND `accId`='$accId' AND `notification`='0'";
                                        $notificationQuery3 = "SELECT * FROM `notification` WHERE `status`='0' AND `accId`='$accId'";
                                        $notificationResult1 = mysqli_query($conn, $notificationQuery1);
                                        $notificationResult2 = mysqli_query($conn, $notificationQuery2);
                                        $notificationResult3 = mysqli_query($conn, $notificationQuery3);
                                        $notificationCount1 = mysqli_num_rows($notificationResult1);
                                        $notificationCount2 = mysqli_num_rows($notificationResult2);
                                        $notificationCount3 = mysqli_num_rows($notificationResult3);
                                        $notificationCount = $notificationCount1 + $notificationCount2 + $notificationCount3;
                                        if ($notificationCount > 0) {
                                            ?>
                                            <?php
                                            echo '<span class="badge badge-danger">' . $notificationCount . '</span>';
                                        } ?>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <p class="dropdown-item border text-light fw-bold"
                                            style="background-color: #89ba16;"><strong>New Notifications</strong></p>
                                        <?php
                                        if ($notificationCount1 > 0) {
                                            while ($row = mysqli_fetch_assoc($notificationResult1)) {
                                                $jobId = $row['jobId'];
                                                $jobQuery = "SELECT * FROM `createjob` WHERE `id`='$jobId'";
                                                $jobResult = mysqli_query($conn, $jobQuery);
                                                $jobRow = $jobResult->fetch_assoc();
                                                $jobTitle = $jobRow['title'];
                                                ?>
                                                <p class="dropdown-item">Job Interview For
                                                    "<?php echo $jobTitle; ?>"<br>
                                                    Check Email for further information
                                                </p>
                                                <hr>
                                                <?php
                                            }
                                        }
                                        ?>
                                        <?php
                                        if ($notificationCount2 > 0) {
                                            while ($row = mysqli_fetch_assoc($notificationResult2)) {
                                                $jobId = $row['jobId'];
                                                $jobQuery = "SELECT * FROM `createjob` WHERE `id`='$jobId'";
                                                $jobResult = mysqli_query($conn, $jobQuery);
                                                $jobRow = $jobResult->fetch_assoc();
                                                $jobTitle = $jobRow['title'];
                                                ?>
                                                <p class="dropdown-item">Congratulation! Shortlisted For
                                                    "<?php echo $jobTitle; ?>"<br>
                                                </p>
                                                <hr>

                                                <?php
                                            } ?>
                                            <?php
                                            if ($notificationCount3 > 0) {
                                                while ($row = mysqli_fetch_assoc($notificationResult3)) {
                                                    $jobId = $row['jobId'];
                                                    $jobQuery = "SELECT * FROM `createjob` WHERE `id`='$jobId'";
                                                    $jobResult = mysqli_query($conn, $jobQuery);
                                                    $jobRow = $jobResult->fetch_assoc();
                                                    $jobTitle = $jobRow['title'];
                                                    ?>
                                                    <p class="dropdown-item">New Job Alert for
                                                        "<?php echo $jobTitle; ?>"<br> Job
                                                    </p>
                                                    <hr>


                                                    <?php
                                                }
                                            }
                                        } ?>
                                    </div>

                                </li><?php
                            } ?>
                            <?php
                            if (!isset($_SESSION['candidateLogin'])) {
                                echo '<li class="d-lg-none"><a href="candidateLogin.php">Log In</a></li>';
                            } ?>
                        </ul>
                    </nav>

                    <div class="right-cta-menu text-right d-flex aligin-items-center col-6">
                        <div class="ml-auto">
                            <?php
                            if (!isset($_SESSION['candidateLogin'])) {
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
        <?php
        $query = "SELECT * FROM createjob WHERE `id` = '$jobId'";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        ?>

        <!-- HOME -->
        <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');"
            id="home-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-7">
                        <h1 class="text-white font-weight-bold"><?php echo $row['title']; ?></h1>
                        <div class="custom-breadcrumbs">
                            <a href="#">Home</a> <span class="mx-2 slash">/</span>
                            <a href="#">Job</a> <span class="mx-2 slash">/</span>
                            <span class="text-white"><strong><?php echo $row['title']; ?></strong></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="site-section">
            <div class="container">
                <div class="row align-items-center mb-5">
                    <div class="col-lg-8 mb-4 mb-lg-0">
                        <div class="d-flex align-items-center">
                            <div class="border p-2 d-inline-block mr-3 rounded">
                                <img src="<?php echo 'uploadedcmpLogo\ '.$row['logo']; ?>" alt="Image">
                            </div>
                            <div>
                                <h2><?php echo $row['title']; ?></h2>
                                <div>
                                    <span class="ml-0 mr-2 mb-2"><span
                                            class="icon-briefcase mr-2"></span><?php echo $row['cmpName']; ?></span>
                                    <span class="m-2"><span
                                            class="icon-room mr-2"></span><?php echo $row['location']; ?> City</span>
                                    <span class="m-2"><span class="icon-clock-o mr-2"></span><span
                                            class="text-primary"><?php echo $row['type']; ?></span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-8">
                        <div class="mb-5">
                            <figure class="mb-5"><img src="<?php echo 'uploadedjobImage\ '.$row['image']; ?>"
                                    alt="Image" class="img-fluid rounded">
                            </figure>
                            <h3 class="h5 d-flex align-items-center mb-4 text-primary"><span
                                    class="icon-align-left mr-3"></span>Job
                                Description</h3>
                            <p><?php echo $row['description']; ?></p>
                        </div>

                        <div class="mb-5">
                            <h3 class="h5 d-flex align-items-center mb-4 text-primary"><span
                                    class="icon-align-left mr-3"></span>Job
                                Requirements</h3>
                            <p><?php echo $row['requirements']; ?></p>
                        </div>
                        <div class="row mb-5">
                            <div class="col-12 col-md-6">
                                <a>
                                    <form action="application.php" method="post" class="w-100 h-100">
                                        <input type="hidden" name="jobId" value="<?php echo $jobId; ?>">
                                        <button type="submit" class="btn btn-block btn-primary btn-md"
                                            name="apply">Apply Now</button>
                                    </form>
                                </a>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-4">
                        <div class="bg-light p-3 border rounded mb-4">
                            <h3 class="text-primary  mt-3 h5 pl-3 mb-3 ">Job Summary</h3>
                            <ul class="list-unstyled pl-3 mb-0">
                                <li class="mb-2"><strong class="text-black">Published on:</strong>
                                    <?php echo $row['postDate']; ?></li>
                                <li class="mb-2"><strong class="text-black">Vacancy:</strong>
                                    <?php echo $row['vacancies']; ?></li>
                                <li class="mb-2"><strong class="text-black">Employment Status:</strong>
                                    <?php echo $row['type']; ?></li>
                                <li class="mb-2"><strong class="text-black">Experience:</strong>
                                    <?php echo $row['experience']; ?></li>
                                <li class="mb-2"><strong class="text-black">Job Location:</strong>
                                    <?php echo $row['location']; ?> City
                                </li>
                                <li class="mb-2"><strong class="text-black">Application Deadline:</strong>
                                    <?php echo $row['deadline']; ?></li>
                            </ul>
                        </div>
                        <div class="bg-light p-3 border rounded">
                            <h3 class="text-primary  mt-3 h5 pl-3 mb-3 ">Share</h3>
                            <div class="px-3">
                                <iframe
                                    src="https://www.facebook.com/plugins/share_button.php?href=http%3A%2F%2Flocalhost%2FjobPortal%2Fcandidate-job-single.php&layout&size&width=77&height=20&appId"
                                    width="77" height="20" style="border:none;overflow:hidden" scrolling="no"
                                    frameborder="0" allowfullscreen="true"
                                    allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
                            </div>
                        </div>

                    </div>
                </div>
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

    <script src="js/bootstrap-select.min.js"></script>

    <script src="js/custom.js"></script>


</body>

</html>