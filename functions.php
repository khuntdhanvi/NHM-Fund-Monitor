<?php
require 'config.php';

// Authenticate user
function authenticate($username, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

// Check if logged in
function isLoggedIn() {
    return isset($_SESSION['user']);
}

// Logout
function logout() {
    session_destroy();
    header('Location: index.php');
}

// AI Anomaly Detection: Rule-based - Flag if spent > 80% but milestones completed < 50%
function detectAnomalies() {
    global $pdo;
    $anomalies = [];
    $stmt = $pdo->query("SELECT p.id, p.name, p.allocated_fund, p.spent_fund, 
                        COUNT(CASE WHEN m.status = 'completed' THEN 1 END) AS completed_milestones,
                        COUNT(m.id) AS total_milestones
                        FROM projects p 
                        LEFT JOIN milestones m ON p.id = m.project_id 
                        GROUP BY p.id");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $spentPercent = ($row['spent_fund'] / $row['allocated_fund']) * 100;
        $progressPercent = ($row['total_milestones'] > 0) ? ($row['completed_milestones'] / $row['total_milestones']) * 100 : 0;
        if ($spentPercent > 80 && $progressPercent < 50) {
            $anomalies[] = $row;
        }
    }
    return $anomalies;
}

// Get project summary
function getProjectSummary() {
    global $pdo;
    return $pdo->query("SELECT district, scheme, SUM(allocated_fund) AS total_allocated, 
                        SUM(spent_fund) AS total_spent, COUNT(*) AS project_count 
                        FROM projects GROUP BY district, scheme")->fetchAll(PDO::FETCH_ASSOC);
}
?>
