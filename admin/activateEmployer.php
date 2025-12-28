<?php
include "../connect.php";

if (!isset($_GET['id'])) {
    die("Employer ID missing");
}

$employerId = intval($_GET['id']);

updateData(
    "employer",
    array("employer_status" => "active"),
    "employer_id = $employerId",
    false
);

header("Location: employersPage.php?success=activated");
exit;