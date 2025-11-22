<?php
session_start();
require 'functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = authenticate($_POST['username'], $_POST['password']);
    if ($user) {
        $_SESSION['user'] = $user;
        header($user['role'] == 'admin' ? 'Location: dashboard.php' : 'Location: auditor.php');
    } else {
        $error = "Invalid credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>NHM Fund Monitor - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">NHM Fund Monitor - Accelerating Public Health Infrastructure</h1>
        <div class="row justify-content-center">
            <div class="col-md-4">
                <form method="POST">
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Login</button>
                    <?php if (isset($error)) echo "<p class='text-danger'>$error</p>"; ?>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
