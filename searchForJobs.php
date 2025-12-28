<?php
include "./connect.php";

$jobField = filterRequest("jobField");
$jobFieldDecoded = html_entity_decode($jobField, ENT_QUOTES, 'UTF-8');
$jobType = filterRequest("jobType");
$jobLocation = filterRequest("jobLocation");
$minSalary = filterRequest("minSalary");
$maxSalary = filterRequest("maxSalary");

$sql = "SELECT * FROM jobs WHERE 1=1";
$params = [];

/* Job Field */
if (!empty($jobField)) {
    $sql .= " AND (job_field = ? OR job_field = ?)";
    $params[] = $jobField;
    $params[] = $jobFieldDecoded;
}

/* Job Type */
if (!empty($jobType)) {
    $sql .= " AND job_type = ?";
    $params[] = $jobType;
}

/* Location */
if (!empty($jobLocation)) {
    $sql .= " AND job_location = ?";
    $params[] = $jobLocation;
}

/* Salary */
if ($minSalary > 0) {
    $sql .= " AND job_salary >= ?";
    $params[] = $minSalary;
}

if ($maxSalary > 0) {
    $sql .= " AND job_salary <= ?";
    $params[] = $maxSalary;
}

$stmt = $con->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($data) {
    echo json_encode(["status" => "success", "data" => $data]);
} else {
    echo json_encode(["status" => "failed"]);
}

// include "./connect.php";

// $jobField = filterRequest("jobField");
// $jobFieldDecoded = html_entity_decode($jobField, ENT_QUOTES, 'UTF-8');
// $jobType = filterRequest("jobType");
// $jobLocation = filterRequest("jobLocation");
// $minSalary = filterRequest("minSalary");
// $maxSalary = filterRequest("maxSalary");

// $stmt = $con->prepare("SELECT * FROM jobs 
//     WHERE (job_field = ? OR job_field = ?) 
//     AND job_type = ? 
//     AND job_location = ? 
//     AND job_salary >= ? 
//     AND job_salary <= ?"
//     );
// $stmt->execute(array($jobField, $jobFieldDecoded, $jobType, $jobLocation, $minSalary, $maxSalary));
// $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// if ($data) {
//     echo json_encode(["status" => "success", "data" => $data]);
// } else {
//     echo json_encode(["status" => "failed"]);
// }
?>

