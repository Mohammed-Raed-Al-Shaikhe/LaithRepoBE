<?php
include "../connect.php";

if (!isset($_GET['id'])) {
    die("Employer ID missing");
}

$employerId = intval($_GET['id']);

updateData(
    "employer",
    array("employer_status" => "suspended"),
    "employer_id = $employerId",
    false
);

header("Location: employersPage.php?success=suspended");
exit;