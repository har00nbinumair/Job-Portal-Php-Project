<?php
session_start();
if (isset($_SESSION['candidateLogin'])) {
    $accId = $_SESSION['candidateId'];
    // echo $accId;
    $login = $_SESSION['candidateLogin'];
} else {
    header('Location: candidateLogin.php');
    exit;
}
// Function to redirect to a different page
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

        <!-- HOME -->
        <section class="section-hero overlay inner-page bg-image" style="background-image: url('images/hero_1.jpg');"
            id="home-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-7">
                        <h1 class="text-white font-weight-bold">Job Application</h1>
                        <div class="custom-breadcrumbs">
                            <a href="candidateDashboard.php">Home</a> <span class="mx-2 slash">/</span>
                            <span class="text-white"><strong>job Application</strong></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php
        if (isset($_POST['submit'])) {
            // Get the form values
            $fName = $_POST['name'];
            $phone = $_POST['phone'];
            $email = $_POST['email'];
            $linkedin = $_POST['linkedin'];
            $degree = $_POST['education'];
            $resume = $_FILES['resume']['name'];
            $resume_temp = $_FILES['resume']['tmp_name'];
            $resumeFolder = 'resumes\ ' . $resume;
            move_uploaded_file($resume_temp, $resumeFolder);
            $experience = $_POST['experience'];
            $jobId = $_POST['jobId'];
            $query = "INSERT INTO `application`(`accId`, `jobId`, `fullName`, `email`, `phone`, `degree`, `experience`, `linkedin`, `resume`) VALUES ('$accId','$jobId','$fName','$email','$phone','$degree','$experience','$linkedin','$resume')";
            $result = mysqli_query($conn, $query);
            if ($result) {
                echo '<div class="alert alert-success text-center" role="alert">
                Application Submitted Successfully!
                </div>';
            }
        } 
        if (isset($_POST['apply'])) {
            $jobId = $_POST['jobId'];
        } else {
            redirect('candidateDashboard.php');
        }
        
        ?>
        <section class="site-section">
            <div class="container">

                <div class="row align-items-center mb-5">
                    <div class="col-lg-8 mb-4 mb-lg-0">
                        <div class="d-flex align-items-center">
                            <div>
                                <h2>Job Application</h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mb-5">
                    <div class="col-lg-12">
                        <form class="p-4 p-md-5 border rounded" method="post" enctype="multipart/form-data">
                            <h3 class="text-black mb-5 border-bottom pb-2">Details</h3>
                            <input type="hidden" value="<?php echo $jobId; ?>" name="jobId">
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    placeholder="e.g. John Fitzgerald Kennedy">
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="text" class="form-control" id="email" name="email"
                                    placeholder="you@yourdomain.com">
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="text" class="form-control" id="phone" required name="phone"
                                    placeholder="03060000000">
                            </div>

                            <div class="form-group">
                                <label for="education">Last Education Degree</label>
                                <select class="selectpicker border rounded" id="education" name="education" required
                                    data-style="btn-black" data-width="100%" data-live-search="true" title="Education">
                                    <option value="Matric">Matric</option>
                                    <option value="Intermediate">Intermediate</option>
                                    <option value="Bachelors">Bachelors</option>
                                    <option value="Masters">Masters</option>
                                    <option value="Ph.D">Ph.D</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="job-experience">Experience</label>
                                <input class="form-control" placeholder="e.g. 2" type="text" id="job-experience"
                                    required name="experience" title="experience">
                            </div>

                            <div class="form-group">
                                <label for="linkedin">Linkedin Profile</label>
                                <input type="text" class="form-control" name="linkedin" id="company-linkedin"
                                    placeholder="https://">
                            </div>

                            <div class="form-group">
                                <label for="resume d-block">Upload Resume</label> <br>
                                <label class="btn btn-primary btn-md btn-file">
                                    Browse File<input type="file" required name="resume" hidden>
                                </label>
                            </div>
                            <div class="row align-items-center mb-5">

                                <div class="col-lg-4 ml-auto">
                                    <div class="row justify-content-end">
                                        <div class="col-12 col-lg-6">
                                            <button class="btn btn-block btn-primary btn-md"
                                                name="submit">Apply</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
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
    <script src="js/quill.min.js"></script>


    <script src="js/bootstrap-select.min.js"></script>

    <script src="js/custom.js"></script>



</body>

</html>