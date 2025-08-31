<?php
session_start();
if (isset($_SESSION['candidateId'])) {
    $accId = $_SESSION['candidateId'];
}

// echo $accId;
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
    <title>E-Recruitment System &mdash; Website Template by Colorlib</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <meta name="author" content="Free-Template.co" />
    <link rel="shortcut icon" href="ftco-32x32.png">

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
                    <div class="site-logo col-6 "><a href="candidateDashboard.php">E-Recruitment</a></div>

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
        <section class="home-section section-hero overlay bg-image" style="background-image: url('images/hero_1.jpg');"
            id="home-section">

            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-md-12">
                        <div class="mb-5 text-center">
                            <h1 class="text-white font-weight-bold">The Easiest Way To Get Your Dream Job</h1>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Cupiditate est, consequuntur
                                perferendis.</p>
                        </div>
                        <form method="post" class="search-jobs-form">
                            <div class="row mb-5">
                                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                                    <input type="text" class="form-control form-control-lg" name="title"
                                        placeholder="Job title">
                                </div>
                                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                                    <input class="form-control" id="job-region" name="region" name="region"
                                        placeholder="Location" title="Select Region">
                                </div>
                                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                                    <select class="selectpicker" data-style="btn-white btn-lg" name="type"
                                        data-width="100%" data-live-search="true" title="Select Job Type">
                                        <option value="Part Time">Part Time</option>
                                        <option value="Full Time">Full Time</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                                    <button type="submit" name="search"
                                        class="btn btn-primary btn-lg btn-block text-white btn-search"><span
                                            class="icon-search icon mr-2"></span>Search Job</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <a href="#next" class="scroll-button smoothscroll">
                <span class=" icon-keyboard_arrow_down"></span>
            </a>

        </section>


        <section class="site-section">
            <div class="container"><?php
            if (isset($_POST['search'])) {
                $job_title = $_POST['title'];
                $location = $_POST['region'];
                $job_type = $_POST['type'];

                $count_sql = "SELECT * FROM createjob WHERE `status`='active'";

                if (!empty($job_title)) {
                    $count_sql .= " AND title LIKE '%" . $conn->real_escape_string($job_title) . "%'";
                }
                if (!empty($location)) {
                    $count_sql .= " AND location LIKE '%" . $conn->real_escape_string($location) . "%'";
                }
                if (!empty($job_type)) {
                    $count_sql .= " AND type LIKE '%" . $conn->real_escape_string($job_type) . "%'";
                }

                $result = mysqli_query($conn, $count_sql);
            } else {

                $sql = "SELECT * FROM createjob WHERE `status`='active'";
                $result = mysqli_query($conn, $sql);

            }
            if (mysqli_num_rows($result) > 0) {
                ?>
                    <div class="row mb-5 justify-content-center">
                        <div class="col-md-7 text-center">
                            <h2 class="section-title mb-2"><?php echo mysqli_num_rows($result) . ' Jobs Listed';
                            ?></h2>
                        </div>
                    </div>
                    <?php

                    while ($row = mysqli_fetch_array($result)) {
                        // print_r($row);
                        // echo 'uploadedcmpLogo\  '.$row['logo'];
                        ?>
                        <ul class="job-listings mb-5">
                            <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">
                                <a>
                                    <form action="candidate-job-single.php" method="post" class="w-100 h-100">
                                        <input type="hidden" name="jobId" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="viewJob" style="opacity:0;" class="w-100 h-100"></button>
                                    </form>
                                </a>
                                <div class="job-listing-logo">
                                    <img src="<?php echo 'uploadedcmpLogo\ '.$row['logo']; ?>"
                                        alt="Free Website Template by Free-Template.co" class="img-fluid">
                                </div>

                                <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
                                    <div class="job-listing-position custom-width w-50 mb-3 mb-sm-0">
                                        <h2><?php echo $row['title']; ?></h2>
                                        <strong><?php echo $row['cmpName']; ?></strong>
                                    </div>
                                    <div class="job-listing-location mb-3 mb-sm-0 custom-width w-25">
                                        <span class="icon-room"></span> <?php echo $row['location']; ?>
                                    </div>
                                    <div class="job-listing-meta">
                                        <span class="badge badge-danger"><?php echo $row['type']; ?></span>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    <?php }
            } else {
                echo '<div class="alert alert-danger text-center" role="alert">
  No Jobs Listed!
</div>';
            }
            ?>

            </div>
        </section>

        <section class="py-5 bg-image overlay-primary fixed overlay"
            style="background-image: url('images/hero_1.jpg');">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="text-white">Looking For A Job?</h2>
                        <p class="mb-0 text-white lead">Lorem ipsum dolor sit amet consectetur adipisicing elit tempora
                            adipisci
                            impedit.</p>
                    </div>
                    <div class="col-md-3 ml-auto">
                        <a href="candidateLogin.php" class="btn btn-warning btn-block btn-lg">Sign Up</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="site-section">
            <div class="container"><?php
            if (isset($accId)) {
                $sql = "SELECT * FROM feedback WHERE `about`='candidate' AND `accId`='$accId'";
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    ?>
                        <div class="row mb-5 justify-content-center">
                            <div class="col-md-7 text-center">
                                <h2 class="section-title mb-2">Feedback</h2>
                            </div>
                        </div>
                        <?php

                        while ($row = mysqli_fetch_array($result)) {
                            ?>
                            <ul class="job-listings mb-2">
                                <li class="job-listing d-block d-sm-flex pb-3 pb-sm-0 align-items-center">
                                    <div class="job-listing-about d-sm-flex custom-width w-100 justify-content-between mx-4">
                                        <div class="job-listing-position custom-width w-100 mb-3 py-3 mb-sm-0">
                                            <h2><?php echo $row['name']; ?></h2>
                                            <strong><?php echo $row['feedback']; ?></strong>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        <?php }
                }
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

    <script src="js/bootstrap-select.min.js"></script>

    <script src="js/custom.js"></script>

    <script>
        $(document).ready(function () {
            $('.dropdown-toggle').on('click', function () {
                var accId = '<?php echo $accId; ?>';
                $.ajax({
                    type: 'POST',
                    url: 'update_notifications.php',
                    data: { accId: accId },
                    success: function (data) {
                        console.log('Notifications updated!');
                    }
                });
            });
        });
    </script>
</body>

</html>