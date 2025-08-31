<?php
session_start();
if (
    isset($_SESSION['id'])) {
    $accId = $_SESSION['id'];
    $login = $_SESSION['login'];
} else {
    header("Location: recruiterLogin.php");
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
if (isset($_POST['deactivate'])) {
    $jobId = $_POST['jobId'];
    $sql = "UPDATE createjob SET `status`='inactive' WHERE `id`='$jobId' AND `accId`='$accId'";
    $result = mysqli_query($conn, $sql);
}
if (isset($_POST['activate'])) {
    $jobId = $_POST['jobId'];
    $sql = "UPDATE createjob SET `status`='active' WHERE `id`='$jobId' AND `accId`='$accId'";
    $result = mysqli_query($conn, $sql);
}
if (isset($_POST['delete'])) {
    $jobId = $_POST['jobId'];
    $sql = "DELETE FROM createjob WHERE `id`='$jobId' AND `accId`='$accId'";
    $result = mysqli_query($conn, $sql);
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
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css"> -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap4.css">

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
                    <div class="site-logo col-6"><a href="recruiterDashboard.php">E-Recruitment</br>System</a></div>

                    <nav class="mx-auto site-navigation">
            <ul class="site-menu js-clone-nav d-none d-xl-block ml-0 pl-0">
              <li><a href="recruiterDashboard.php" class="nav-link active">Home</a></li>
              <li class="has-children">
                <a href="#">Job Listings</a>
                <ul class="dropdown">
                  <li><a href="post-job.php">Post a Job</a></li>
                </ul>
              </li>
              <li class="has-children">
                <a href="services.html">Pages</a>
                <ul class="dropdown">
                  <li><a href="recruiter-feedback.php">Feedback</a></li>
                </ul>
              </li>
              <li><a href="recruiter-control-panel.php">Panel</a></li>
              <li class="d-lg-none"><a href="post-job.php"><span class="mr-2">+</span> Post a Job</a></li>
              <?php
              if (!isset($_SESSION['login'])) {
                echo '<li class="d-lg-none"><a href="candidateLogin.php">Log In</a></li>';
              } ?>
            </ul>
          </nav>

                    <div class="right-cta-menu text-right d-flex aligin-items-center col-6">
                        <div class="ml-auto">
                            <a href="post-job.php"
                                class="btn btn-outline-white border-width-2 d-none d-lg-inline-block"><span
                                    class="mr-2 icon-add"></span>Post a Job</a>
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
        <?php if (isset($_POST['search'])) {
            $job_title = $_POST['title'];
            $location = $_POST['region'];
            $job_type = $_POST['type'];

            $count_sql = "SELECT * FROM createjob WHERE `accId`='$accId'";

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

            $sql = "SELECT * FROM createjob WHERE `accId`='$accId'";
            $result = mysqli_query($conn, $sql);

        }
        if (mysqli_num_rows($result) > 0) {
            ?>
            <section class="my-5">

                <h1 class="font-weight-bold text-center mb-5">Jobs Posted</h1>
                <table id="example" class="table table-striped table-bordered " style="width:100%">
                    <thead>
                        <tr>
                            <th>Job Title</th>
                            <th>Location</th>
                            <th>Type</th>
                            <th>Vacancies</th>
                            <th>Status</th>
                            <th>Posted On</th>
                            <th>
                                Change Status
                            </th>
                            <th>
                                Edit
                            </th>
                            <th>
                                Delete
                            </th>
                            <th>
                                Applications
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                            <tr>
                                <td><?php echo $row['title']; ?></td>
                                <td><?php echo $row['location']; ?></td>
                                <td><?php echo $row['type']; ?></td>
                                <td><?php echo $row['vacancies']; ?></td>
                                <td><?php echo $row['status']; ?></td>
                                <td><?php echo $row['postDate']; ?></td>

                                <td>
                                    <form method="post">
                                        <input type="hidden" name="jobId" value="<?php echo $row['id']; ?>">
                                        <?php
                                        if ($row['status'] == 'active') {
                                            echo '<button type="submit" name="deactivate"
                                            class=" btn btn-sm btn-outline-primary">Deactivate</button>';
                                        } else {
                                            echo '<button type="submit" name="activate"
                                            class=" btn btn-sm btn-outline-success">Activate</button>';
                                        }
                                        ?>
                                    </form>
                                </td>
                                <td>
                                    <form action="edit-post.php" method="post">
                                        <input type="hidden" name="jobId" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="edit" class=" btn btn-sm btn-outline-primary">Edit</button>
                                    </form>
                                </td>
                                <td>
                                    <form method="post">
                                        <input type="hidden" name="jobId" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="delete"
                                            class=" btn btn-sm btn-outline-primary">Delete</button>
                                    </form>
                                </td>
                                <td>
                                    <form method="post" action="received-applications.php">
                                        <input type="hidden" name="jobId" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="received-applications"
                                            class=" btn btn-sm btn-outline-primary">Applications</button>
                                    </form>
                                </td>
                            </tr>
                        <?php }
        } else {
            echo '<div class="alert alert-danger text-center m-5" role="alert">
        No Jobs Listed!
    </div>';
        } ?>
                </tbody>
            </table>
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
    <!-- <link rel="stylesheet" href="https://code.jquery.com/jquery-3.7.1.js"> -->
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"> -->
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js"> -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/js/dataTables.js">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/js/dataTables.js">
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