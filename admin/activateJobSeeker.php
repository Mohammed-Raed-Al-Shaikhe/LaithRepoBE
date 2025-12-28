<?php
include "../connect.php";

if (!isset($_GET['id'])) {
    die("JobSeeker ID missing");
}

$jobseekerrId = intval($_GET['id']);

updateData(
    "job_seekers",
    array("jobseeker_status" => "active"),
    "jobseeker_id = $jobseekerrId",
    false
);

header("Location: jobSeekersPage.php?success=activated");
exit;