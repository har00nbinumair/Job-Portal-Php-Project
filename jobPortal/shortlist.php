<?php 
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
    if ($result) {
        header("Location: received-applications.php");
}}