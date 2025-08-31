<?php
function redirect($url)
{
    echo '<script>window.location.href = "' . $url . '";</script>';
    exit;
}
if (isset($_POST['edit'])) {
    $jobId = $_POST['jobId'];
} else {
    redirect('adminDashboard.php');
    exit;
}
session_start();

if (isset($_SESSION['adminLogin'])) {
    $accId = $_SESSION['adminId'];
    $login = $_SESSION['adminLogin'];
} else {
    redirect('candidateLogin.php');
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


if (isset($_POST['submit'])) {
    // Get the form values
    $jobId = $_POST['jobId'];
    $email = $_POST['email'];
    $title = $_POST['title'];
    $location = $_POST['location'];
    $region = $_POST['region'];
    $type = $_POST['type'];
    $description = $_POST['description'];
    $cmpName = $_POST['cmpName'];
    $cmpDescription = $_POST['cmpDescription'];
    $website = $_POST['website'];
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $imgFolder = 'uploadedjobImage\ ' . $image;
    move_uploaded_file($image_tmp, $imgFolder);
    $logo = $_FILES['logo']['name'];
    $logo_tmp = $_FILES['logo']['tmp_name'];
    $logoFolder = 'uploadedcmpLogo\ ' . $logo;
    move_uploaded_file($logo_tmp, $logoFolder);
    $deadline = $_POST['deadline'];
    $postDate = date('Y-m-d');
    $requirements = $_POST['requirements'];
    $experience = $_POST['experience'];
    $vacancies = $_POST['vacancies'];


    $query = "UPDATE `createjob` SET `image`='$image',`email`='$email',`title`='$title',`location`='$location',`region`='$region',`type`='$type',`description`='$description',`requirements`='$requirements',`experience`='$experience',`vacancies`='$vacancies',`postDate`='$postDate',`deadline`='$deadline',`cmpName`='$cmpName',`cmpDescription`='$cmpDescription',`website`='$website',`logo`='$logo',`status`='active' WHERE `id`='$jobId'";
    $result = mysqli_query($conn, $query);
    if ($result) {
        redirect('job-listings.php');
    }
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
                        <h1 class="text-white font-weight-bold">Edit Job</h1>
                        <div class="custom-breadcrumbs">
                            <a href="adminDashboard.php">Home</a> <span class="mx-2 slash">/</span>
                            <span class="text-white"><strong>Edit Job</strong></span>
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
                            <div>
                                <h2>Edit Job</h2>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                if ($jobId) {
                    $getQuery = "SELECT * FROM createjob WHERE `id` = '$jobId'";
                    $getResult = mysqli_query($conn, $getQuery);
                    if ($row = mysqli_fetch_array($getResult)) {
                        ?>
                        <div class="row mb-5">
                            <div class="col-lg-12">
                                <form class="p-4 p-md-5 border rounded" method="post" enctype="multipart/form-data">
                                    <h3 class="text-black mb-5 border-bottom pb-2">Job Details</h3>

                                    <div class="form-group">
                                        <label for="company-website-tw d-block">Upload Featured Image</label> <br>
                                        <label class="btn btn-primary btn-md btn-file">
                                            Browse File<input type="file" name="image" required hidden>
                                        </label>
                                    </div>

                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input type="text" class="form-control" id="email" value="<?php echo $row['email']; ?>"
                                            name="email" placeholder="you@yourdomain.com">
                                    </div>
                                    <div class="form-group">
                                        <label for="job-title">Job Title</label>
                                        <input type="text" class="form-control" id="job-title"
                                            value="<?php echo $row['title']; ?>" required name="title"
                                            placeholder="Product Designer">
                                    </div>
                                    <div class="form-group">
                                        <label for="job-location">Location</label>
                                        <input type="text" class="form-control" id="job-location"
                                            value="<?php echo $row['location']; ?>" required name="location"
                                            placeholder="e.g. New York">
                                    </div>

                                    <div class="form-group">
                                        <label for="job-region">Job Region</label>
                                        <input class="form-control" id="job-region" value="<?php echo $row['region']; ?>"
                                            name="region" placeholder="e.g. Toronto" title="Select Region">
                                    </div>

                                    <div class="form-group">
                                        <label for="job-type">Job Type</label>
                                        <select class="selectpicker border rounded" id="job-type" name="type" required
                                            data-style="btn-black" data-width="100%" data-live-search="true"
                                            title="Select Job Type">
                                            <option value="Part Time">Part Time</option>
                                            <option value="Full Time">Full Time</option>
                                        </select>
                                    </div>


                                    <div class="form-group">
                                        <label for="job-description">Job Description</label>
                                        <textarea class="editor w-100" required name="description" id="">
                                                                                                                    <?php echo $row['description']; ?></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="job-requirements">Job Requirements</label>
                                        <textarea class="editor w-100" required name="requirements" id="">
                                                                                                                    <?php echo $row['requirements']; ?></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="job-deadline">Deadline</label>
                                        <input class="form-control" type="date" id="job-deadline"
                                            value="<?php echo $row['deadline']; ?>" required name="deadline" title="Deadline">
                                    </div>

                                    <div class="form-group">
                                        <label for="experience">Experience Required</label>
                                        <input type="text" value="<?php echo $row['experience']; ?>" class="form-control"
                                            name="experience" id="experience" placeholder="e.g. 2 to 3 Years">
                                    </div>

                                    <div class="form-group">
                                        <label for="vacancies">Vacancies</label>
                                        <input type="text" class="form-control" required name="vacancies"
                                            value="<?php echo $row['vacancies']; ?>" id="vacancies" placeholder="e.g. 10">
                                    </div>

                                    <h3 class="text-black my-5 border-bottom pb-2">Company Details</h3>
                                    <div class="form-group">
                                        <label for="company-name">Company Name</label>
                                        <input type="text" value="<?php echo $row['cmpName']; ?>" class="form-control" required
                                            name="cmpName" id="company-name" placeholder="e.g. Adidas">
                                    </div>

                                    <div class="form-group">
                                        <label for="job-description">Company Description (Optional)</label>
                                        <textarea class="editor w-100" name="cmpDescription" id="">
                                                                                                                     <?php echo $row['cmpDescription']; ?></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="company-website">Website (Optional)</label>
                                        <input type="text" class="form-control" name="website"
                                            value="<?php echo $row['website']; ?>" id="company-website" placeholder="https://">
                                    </div>
                                    <input type="hidden" name="jobId" value="<?php echo $row['id']; ?>">
                                <?php }
                } ?>
                            <div class="form-group">
                                <label for="company-website-tw d-block">Upload Logo</label> <br>
                                <label class="btn btn-primary btn-md btn-file">
                                    Browse File<input type="file" required name="logo" hidden>
                                </label>
                            </div>
                            <div class="row align-items-center mb-5">

                                <div class="col-lg-4 ml-auto">
                                    <div class="row justify-content-end">
                                        <div class="col-12 col-lg-6">
                                            <button class="btn btn-block btn-primary btn-md" name="submit">Save
                                                Job</button>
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