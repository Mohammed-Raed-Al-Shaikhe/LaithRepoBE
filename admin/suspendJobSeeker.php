<?php
include "../connect.php";

if (!isset($_GET['id'])) {
    die("JobSeeker ID missing");
}

$JobSeekerId = intval($_GET['id']);

updateData(
    "job_seekers",
    array("jobseeker_status" => "suspended"),
    "jobseeker_id = $JobSeekerId",
    false
);

header("Location: jobSeekersPage.php?success=suspended");
exit;