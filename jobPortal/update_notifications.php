<?php
session_start();
if (isset($_POST['accId'])) {
    $accId = $_POST['accId'];
    $conn = mysqli_connect("YOUR_DB_HOST", "YOUR_DB_USERNAME", "YOUR_DB_PASSWORD", "YOUR_DB_NAME");
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Update the interview status
    $updateInterviewQuery = "UPDATE `interview` SET `status`='1' WHERE `accId`='$accId' AND `status`='0'";
    mysqli_query($conn, $updateInterviewQuery);

    // Update the shortlist status
    $updateShortlistQuery = "UPDATE `application` SET `notification`='1' WHERE `accId`='$accId' AND `notification`='0' AND `status`='Shortlisted'";
    mysqli_query($conn, $updateShortlistQuery);

    $updateJobQuery = "UPDATE `notification` SET `status`='1' WHERE `accId`='$accId' AND `status`='0'";
    mysqli_query($conn, $updateJobQuery);

    mysqli_close($conn);
}
