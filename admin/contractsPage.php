<?php
$data = file_get_contents("http://localhost:8012/jobflex/admin/getContracts.php");
$contracts = json_decode($data, true);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contracts</title>

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Main Dashboard CSS -->
    <link rel="stylesheet" href="../dashboard.css" />
</head>

<body>

<!-- Sidebar Menu -->
<div class="menu">
    <ul>
        <li class="profile">
            <div class="img-box">
                <img src="../me.jpg" alt="admin">
            </div>
            <h2>Mohammed Al-Shaikh</h2>
        </li>

        <li><a href="../dashboard.html"><i class="fas fa-home"></i><p>Dashboard</p></a></li>
        <li><a href="employersPage.php"><i class="fas fa-user-group"></i><p>Employers</p></a></li>
        <li><a href="jobseekersPage.php"><i class="fas fa-user-group"></i><p>Job Seekers</p></a></li>
        <li><a href="postsPage.php"><i class="fas fa-pen"></i><p>Posts</p></a></li>
        <li><a href="applicationsPage.php"><i class="fas fa-briefcase"></i><p>Applications</p></a></li>
        <li><a class="active" href="contractsPage.php"><i class="fas fa-file-contract"></i><p>Contracts</p></a></li>

        <li class="log-out"><a href="../login.html"><i class="fas fa-right-from-bracket"></i><p>Logout</p></a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="content">

    <div class="title-info">
        <p>Contracts</p>
        <i class="fas fa-file-contract"></i>
    </div>

    <div class="data-info">

        <table class="styled-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Job Owner</th>
                    <th>JobSeeker First Name</th>
                    <th>JobSeeker Last Name</th>
                    <th>Job Title</th>
                    <th>Job Field</th>
                    <th>Contract Title</th>
                    <th>Contract Body</th>
                    <th>Contract Status</th>
                    <th>Salary</th>
                    <th>Employer Signature</th>
                    <th>JobSeeker Signature</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Creation Date</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach($contracts as $contract): ?>
                <tr>
                    <td><?= $contract['contract_id'] ?></td>
                    <td><?= $contract['job_owner'] ?></td>
                    <td><?= $contract['jobseeker_firstName'] ?></td>
                    <td><?= $contract['jobseeker_lastName'] ?></td>
                    <td><?= $contract['job_name'] ?></td>
                    <td><?= $contract['job_field'] ?></td>
                    <td><?= $contract['contract_title'] ?></td>
                    <td><?= $contract['contract_body'] ?></td>
                    <td><?= $contract['contract_status'] ?></td>
                    <td><?= $contract['salary'] ?></td>
                    <td><?= $contract['employer_signature'] ?></td>
                    <td><?= $contract['jobseeker_signature'] ?></td>
                    <td><?= $contract['start_date'] ?></td>
                    <td><?= $contract['end_date'] ?></td>
                    <td><?= $contract['created_at'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>

</div>

</body>
</html>