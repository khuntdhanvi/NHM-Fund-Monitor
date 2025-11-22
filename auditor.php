<?php
session_start();
require 'functions.php';
if (!isLoggedIn() || $_SESSION['user']['role'] != 'auditor') {
    header('Location: index.php');
}

global $pdo;
$projects = $pdo->query("SELECT * FROM projects")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $projectId = $_POST['project_id'];
    $milestoneId = $_POST['milestone_id'];
    $file = $_FILES['file'];
    $lat = $_POST['lat'];
    $long = $_POST['long'];
    
    // Upload file
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($file["name"]);
    move_uploaded_file($file["tmp_name"], $targetFile);
    
    // Insert into DB
    $stmt = $pdo->prepare("INSERT INTO uploads (project_id, milestone_id, file_path, geo_lat, geo_long) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$projectId, $milestoneId, $targetFile, $lat, $long]);
    
    // Update milestone status if provided
    if (isset($_POST['status'])) {
        $stmt = $pdo->prepare("UPDATE milestones SET status = ? WHERE id = ?");
        $stmt->execute([$_POST['status'], $milestoneId]);
    }
    
    $success = "Upload successful!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Field Auditor Interface</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
        <div class="container">
            <a class="navbar-brand" href="#">Auditor Portal</a>
            <a href="?logout=1" class="btn btn-outline-light">Logout</a>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>Upload Evidence & Update Milestones</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Project</label>
                <select name="project_id" class="form-control" required>
                    <?php foreach ($projects as $proj): ?>
                    <option value="<?php echo $proj['id']; ?>"><?php echo $proj['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Milestone (Optional)</label>
                <input type="number" name="milestone_id" class="form-control" placeholder="Milestone ID">
            </div>
            <div class="mb-3">
                <label>Status Update</label>
                <select name="status" class="form-control">
                    <option value="">No Change</option>
                    <option value="completed">Completed</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Upload Photo/Video</label>
                <input type="file" name="file" class="form-control" required>
            </div>
            <input type="hidden" name="lat" id="lat">
            <input type="hidden" name="long" id="long">
            <button type="submit" class="btn btn-primary">Submit</button>
            <?php if (isset($success)) echo "<p class='text-success'>$success</p>"; ?>
        </form>
    </div>
    <script src="js/script.js"></script>
    <?php if (isset($_GET['logout'])) logout(); ?>
</body>
</html>
