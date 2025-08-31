<?php
if (isset($_POST['received-applications']) || isset($_POST['shortlist'])) {
    $jobId = isset($_POST['jobId']) ? $_POST['jobId'] : '';
}
$jobId = isset($_POST['jobId']) ? $_POST['jobId'] : null;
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
if (isset($_POST['shortlist'])) {
    $applicationId = $_POST['applicationId'];
    $jobId = $_POST['jobId']; // Retrieve jobId from the form
    $sql = "UPDATE `application` SET `status`='Shortlisted' WHERE `id`='$applicationId'";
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
                            <div class="row mb-5 justify-content-center">
                                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                                    <input type="text" class="form-control form-control-lg" name="degree"
                                        placeholder="Degree">
                                </div>
                                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                                    <input class="form-control" id="experience" name="experience" name="experience"
                                        placeholder="Experience" title="Experience">
                                </div>
                                <div class="col-12 col-sm-6 col-md-6 col-lg-3 mb-4 mb-lg-0">
                                    <button type="submit" name="search"
                                        class="btn btn-primary btn-lg btn-block text-white btn-search"><span
                                            class="icon-search icon mr-2"></span>Filter Applications</button>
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
        <?php
        if (isset($_POST['search'])) {
            $job_experience = $_POST['experience'];
            $degree = $_POST['degree'];

            $count_sql = "SELECT * FROM `application` WHERE `jobId`='$jobId' AND `status`='Applied'";

            if (!empty($job_experience)) {
                $count_sql .= " AND experience LIKE '%" . $conn->real_escape_string($job_experience) . "%'";
            }
            if (!empty($location)) {
                $count_sql .= " AND degree LIKE '%" . $conn->real_escape_string($degree) . "%'";
            }

            $result = mysqli_query($conn, $count_sql);
        } else {

            $sql = "SELECT * FROM `application` WHERE `jobId`='$jobId' AND `status`='Applied'";
            $result = mysqli_query($conn, $sql);

        }
        if (mysqli_num_rows($result) > 0) {
            ?>
            <section class="my-5">

                <h1 class="font-weight-bold text-center mb-5">Received Applications</h1>
                <table id="example" class="table table-striped table-bordered " style="width:100%">
                    <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Degree</th>
                            <th>Experience</th>
                            <th>
                                Resume
                            </th>
                            <!-- <th><a download="file-sample_100kB.doc" href="222.pdf" target="_blank">donload</a></th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                            <tr>
                                <td><?php echo $row['fullName']; ?></td>
                                <td>
                                    <p><?php echo $row['email']; ?></p>
                                <td><?php echo $row['phone']; ?></td>
                                <td><?php echo $row['degree']; ?></td>
                                <td><?php echo $row['experience']; ?></td>
                                <td><img src="resumes\<?php echo $row['resume']; ?>" alt="resume"
                                        style="height: 100px; width: 80px;"></td>
                                <td>
                                    <a download="resume\<?php echo $row['resume']; ?>"
                                        href="resume\<?php echo $row['resume']; ?>"
                                        class="btn btn-sm btn-outline-primary">Download</a><br>
                                    <a>
                                        <form method="post">
                                            <input type="hidden" name="applicationId" value="<?php echo $row['id']; ?>">
                                            <input type="hidden" name="jobId" value="<?php echo $jobId; ?>">
                                            <button type="submit" name="shortlist"
                                                class="btn btn-sm btn-outline-primary my-1">Shortlist</button>
                                        </form>
                                    </a>
                                </td>

                                <!-- <td>
                                    <form action="edit-post.php" method="post">
                                        <input type="hidden" name="jobId" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="edit" class=" btn btn-sm btn-outline-primary">Edit</button>
                                    </form>
                                </td> -->
                            </tr>
                        <?php }
        } else {
            echo '<div class="alert alert-danger text-center m-5" role="alert">
        No Application!
    </div>';
        } ?>
                </tbody>
            </table>
        </section>


        <section class="my-5">
            <?php

            $sql = "SELECT * FROM `application` WHERE `jobId`='$jobId' AND `status`='Shortlisted'";
            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result) > 0) {
                ?>

                <h1 class="font-weight-bold text-center mb-5">Shortlisted Candidates</h1>
                <table id="example" class="table table-striped table-bordered " style="width:100%">
                    <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Degree</th>
                            <th>Experience</th>
                            <th>
                                Resume
                            </th>
                            <!-- <th><a download="file-sample_100kB.doc" href="222.pdf" target="_blank">donload</a></th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                            <tr>
                                <td><?php echo $row['fullName']; ?></td>
                                <td>
                                    <p><?php echo $row['email']; ?></p>
                                    <a>
                                        <form action="mail.php" method="post">
                                            <input type="hidden" name="jobId" value="<?php echo $jobId; ?>">
                                            <input type="hidden" name="candidateId" value="<?php echo $row['accId']; ?>">
                                            <button type="submit" name="sendMail"
                                                class="btn btn-sm btn-outline-primary">Contact</button>
                                        </form>
                                    </a>
                                </td>
                                <td><?php echo $row['phone']; ?></td>
                                <td><?php echo $row['degree']; ?></td>
                                <td><?php echo $row['experience']; ?></td>
                                <td><img src="resumes\<?php echo $row['resume']; ?>" alt="resume"
                                        style="height: 100px; width: 80px;"></td>
                                <td>
                                    <a download="resume\<?php echo $row['resume']; ?>"
                                        href="resume\<?php echo $row['resume']; ?>"
                                        class="btn btn-sm btn-outline-primary">Download</a><br>
                                        <a>
                                        <form method="post" action="interview.php">
                                            <input type="hidden" name="applicationId" value="<?php echo $row['id']; ?>">
                                            <input type="hidden" name="jobId" value="<?php echo $jobId; ?>">
                                            <button type="submit" name="interview"
                                                class="btn btn-sm btn-outline-primary my-1">Interview</button>
                                        </form>
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }

            } else {
                echo '<div class="alert alert-danger text-center m-5" role="alert">
No Candidate Shortlisted!
</div>';
            }

            ?>
                </tbody>
            </table>
        </section>


        <section class="my-5">
            <?php

            $sql = "SELECT * FROM `application` WHERE `jobId`='$jobId' AND `status`='Interview'";
            $result = mysqli_query($conn, $sql);
            $titlesql = "SELECT * FROM `createjob` WHERE `id`='$jobId'";
            $titlesqlResult  = mysqli_query($conn, $titlesql);
            $jobRow = mysqli_fetch_assoc($titlesqlResult);
            if (mysqli_num_rows($result) > 0) {
                ?>

                <h1 class="font-weight-bold text-center mb-5">Upcomming Interviews</h1>
                <table id="example" class="table table-striped table-bordered " style="width:100%">
                    <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Job Title</th>
                            <th>Date</th>
                            <th>
                                Time
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                            $applicationId = $row['id'];
                            $interviewsql = "SELECT * FROM `interview` WHERE `jobId`='$jobId'";
                            $interviewsqlResult = mysqli_query($conn, $interviewsql);
                            $interviewRow = mysqli_fetch_assoc( $interviewsqlResult);
                            ?>
                            <tr>
                                <td><?php echo $row['fullName']; ?></td>
                                <td>
                                    <p><?php echo $row['email']; ?></p>
                                    <a>
                                        <form action="mail.php" method="post">
                                            <input type="hidden" name="jobId" value="<?php echo $jobId; ?>">
                                            <input type="hidden" name="candidateId" value="<?php echo $row['accId']; ?>">
                                            <button type="submit" name="sendMail"
                                                class="btn btn-sm btn-outline-primary">Contact</button>
                                        </form>
                                    </a>
                                </td>
                                <td><?php echo $row['phone']; ?></td>
                                <td><?php echo $jobRow['title']; ?></td>
                                <td><?php echo $interviewRow['date']; ?></td>
                                <td><?php echo $interviewRow['time']; ?></td>
                            </tr>
                            <?php
                        }

            } else {
                echo '<div class="alert alert-danger text-center m-5" role="alert">
No Interview!
</div>';
            }

            ?>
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
                                <script>document.write(new Date().getFullYear());</script> All rights
                                reserved | This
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