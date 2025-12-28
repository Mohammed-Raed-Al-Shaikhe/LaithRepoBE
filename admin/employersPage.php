<?php
$data = file_get_contents("http://localhost:8012/jobflex/admin/getEmployers.php");
$employers = json_decode($data, true);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Employers</title>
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

            <li><a href="../dashboard.html"><i class="fas fa-home"></i>
                    <p>Dashboard</p>
                </a></li>
            <li><a class="active" href="employersPage.php"><i class="fas fa-user-group"></i>
                    <p>Employers</p>
                </a></li>
            <li><a href="jobseekersPage.php"><i class="fas fa-user-group"></i>
                    <p>Job Seekers</p>
                </a></li>
            <li><a href="jobsPage.php"><i class="fas fa-pen"></i>
                    <p>Jobs</p>
                </a></li>
            <li><a href="applicationsPage.php"><i class="fas fa-briefcase"></i>
                    <p>Applications</p>
                </a></li>
            <li><a href="contractsPage.php"><i class="fas fa-file-contract"></i>
                    <p>Contracts</p>
                </a></li>

            <li class="log-out"><a href="../login.html"><i class="fas fa-right-from-bracket"></i>
                    <p>Logout</p>
                </a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="content">

        <div class="title-info">
            <p>Employers</p>
            <i class="fas fa-user-group"></i>
        </div>

        <div class="data-info">

            <table class="styled-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Business Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($employers as $emp): ?>
                        <tr>
                            <td><?= $emp['employer_id'] ?></td>
                            <td><?= $emp['employer_businessName'] ?></td>
                            <td><?= $emp['employer_email'] ?></td>
                            <td>0<?= $emp['employer_phone'] ?></td>
                            <td class="actions-cell">
                                <div class="dropdown">
                                    <i class="fas fa-ellipsis-vertical dots"
                                        onclick="toggleMenu(this)"></i>
                                    <div class="dropdown-menu">
                                        <a href="activateEmployer.php?id=<?= $emp['employer_id'] ?>"
                                            class="activate">
                                            <i class="fas fa-check-circle"></i> Activate
                                        </a>

                                        <a href="suspendEmployer.php?id=<?= $emp['employer_id'] ?>"
                                            class="suspend">
                                            <i class="fas fa-ban"></i> Suspend
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>

    </div>
    <script>
function toggleMenu(icon) {
    // Close all other menus
    document.querySelectorAll('.dropdown-menu').forEach(menu => {
        if (menu !== icon.nextElementSibling) {
            menu.style.display = 'none';
        }
    });

    // Toggle current
    const menu = icon.nextElementSibling;
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
}

// Close menu when clicking outside
document.addEventListener('click', function (e) {
    if (!e.target.classList.contains('dots')) {
        document.querySelectorAll('.dropdown-menu').forEach(menu => {
            menu.style.display = 'none';
        });
    }
});
</script>
</body>

</html>