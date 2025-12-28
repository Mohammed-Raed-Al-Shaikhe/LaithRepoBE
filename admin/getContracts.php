<?php
include "../connect.php";

$stmt = $con->prepare("
    SELECT contracts.*, employer.*, job_seekers.*, jobs.*  
    FROM contracts 
    LEFT JOIN employer ON employer.employer_id = contracts.employer_id
    LEFT JOIN job_seekers ON job_seekers.jobseeker_id = contracts.jobseeker_id
    LEFT JOIN jobs ON jobs.job_id = contracts.job_id
");
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($data);
?>