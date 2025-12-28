<?php
include "./connect.php";

$seekerField = filterRequest("seekerField");
$seekerFieldDecoded = html_entity_decode($seekerField, ENT_QUOTES, 'UTF-8');
$seekerLocation = filterRequest("seekerLocation");
$minExperience = filterRequest("minExperience");
$maxExperience = filterRequest("maxExperience");

$sql = "SELECT * FROM job_seekers WHERE 1=1";
$params = [];

/* Job Field */
if (!empty($seekerField)) {
    $sql .= " AND (jobseeker_jobField = ? OR jobseeker_jobField = ?)";
    $params[] = $seekerField;
    $params[] = $seekerFieldDecoded;
}

/* Location */
if (!empty($seekerLocation)) {
    $sql .= " AND jobseeker_location = ?";
    $params[] = $seekerLocation;
}

/* Experience */
if ($minExperience > 0) {
    $sql .= " AND jobseeker_experience >= ?";
    $params[] = $minExperience;
}

if ($maxExperience > 0) {
    $sql .= " AND jobseeker_experience <= ?";
    $params[] = $maxExperience;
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

// $seekerField = filterRequest("seekerField");
// $seekerFieldDecoded = html_entity_decode($seekerField, ENT_QUOTES, 'UTF-8');
// $seekerLocation = filterRequest("seekerLocation");
// $minExperience = filterRequest("minExperience");
// $maxExperience = filterRequest("maxExperience");

// $stmt = $con->prepare("SELECT * FROM job_seekers 
//     WHERE (jobseeker_jobField = ? OR jobseeker_jobField = ?) 
//     AND jobseeker_location = ? 
//     AND jobseeker_experience >= ? 
//     AND jobseeker_experience <= ?"
//     );
// $stmt->execute(array($seekerField, $seekerFieldDecoded, $seekerLocation, $minExperience, $maxExperience));
// $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// if ($data) {
//     echo json_encode(["status" => "success", "data" => $data]);
// } else {
//     echo json_encode(["status" => "failed"]);
// }
?>