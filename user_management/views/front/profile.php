<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: /user_management/index.php?action=login");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
    <link rel="stylesheet" href="/user_management/assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="form-box">
            <h2>Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
            <p>This is your user profile page.</p>
            <p>Role: <?php echo $_SESSION['user_role']; ?></p>
            <p>Regular users cannot access the admin dashboard.</p>
            <a href="/user_management/index.php?action=login" class="btn">Logout</a>
        </div>
    </div>
</body>
</html>