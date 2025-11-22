<?php
session_start();
require 'functions.php';
if (!isLoggedIn() || $_SESSION['user']['role'] != 'admin') {
    header('Location: index.php');
}

$summary = getProjectSummary();
$anomalies = detectAnomalies();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">NHM Fund Monitor</a>
            <a href="?logout=1" class="btn btn-outline-light">Logout</a>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>Problem Overview</h2>
        <p>Despite significant allocations, funds remain unspent due to lack of visibility and coordination.</p>
        <h2>Objective</h2>
        <p>Develop a real-time platform for monitoring NHM grants in Gujarat.</p>
        
        <h3>Performance Dashboard</h3>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>District</th>
                    <th>Scheme</th>
                    <th>Total Allocated</th>
                    <th>Total Spent</th>
                    <th>Utilization (%)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($summary as $row): ?>
                <tr>
                    <td><?php echo $row['district']; ?></td>
                    <td><?php echo $row['scheme']; ?></td>
                    <td><?php echo $row['total_allocated']; ?></td>
                    <td><?php echo $row['total_spent']; ?></td>
                    <td><?php echo round(($row['total_spent'] / $row['total_allocated']) * 100, 2); ?>%</td>
                    <td><span class="badge bg-<?php echo ($row['total_spent'] / $row['total_allocated'] > 0.8) ? 'success' : 'warning'; ?>"><?php echo ($row['total_spent'] / $row['total_allocated'] > 0.8) ? 'Good' : 'Needs Attention'; ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <h3>Anomalies Detected (AI Feature)</h3>
        <ul class="list-group">
            <?php if (empty($anomalies)): ?>
                <li class="list-group-item">No anomalies detected.</li>
            <?php else: ?>
                <?php foreach ($anomalies as $anom): ?>
                <li class="list-group-item list-group-item-danger">Project: <?php echo $anom['name']; ?> - High expenditure but low progress.</li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
    <?php if (isset($_GET['logout'])) logout(); ?>
</body>
</html>
