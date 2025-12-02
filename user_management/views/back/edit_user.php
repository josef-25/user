<?php
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: /user_management/index.php?action=login");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User - Admin Dashboard</title>
    <link rel="stylesheet" href="/user_management/assets/css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="dashboard-header">
            <h1>Edit User</h1>
            <div class="user-info">
                Welcome, <?php echo $_SESSION['user_name']; ?>!
                <a href="/user_management/index.php?action=dashboard" class="logout-btn">Back to Dashboard</a>
                <a href="/user_management/index.php?action=logout" class="logout-btn">Logout</a>
            </div>
        </div>
        
        <div class="form-box" style="margin: 20px auto; max-width: 600px;">
            <h2>Edit User: <?php echo htmlspecialchars($user->getFullName()); ?></h2>
            
            <?php if (isset($_GET['error']) && $_GET['error'] == 'email_exists'): ?>
                <div class="message error" style="background: #ffebee; color: #c62828; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
                    Error: Email already exists!
                </div>
            <?php endif; ?>
            
            <form action="/user_management/index.php?action=process_edit_user" method="POST" id="editUserForm">
                <input type="hidden" name="id" value="<?php echo $user->getId(); ?>">
                
                <div class="input-group">
                    <label>Name:</label>
                    <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($user->getName()); ?>" required>
                    <span class="error" id="nameError"></span>
                </div>
                
                <div class="input-group">
                    <label>Last Name:</label>
                    <input type="text" name="last_name" id="last_name" value="<?php echo htmlspecialchars($user->getLastName()); ?>" required>
                    <span class="error" id="last_nameError"></span>
                </div>
                
                <div class="input-group">
                    <label>Email:</label>
                    <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user->getEmail()); ?>" required>
                    <span class="error" id="emailError"></span>
                </div>
                
                <div class="input-group">
                    <label>Role:</label>
                    <select name="role" id="role" required>
                        <option value="user" <?php echo $user->getRole() == 'user' ? 'selected' : ''; ?>>User</option>
                        <option value="influencer" <?php echo $user->getRole() == 'influencer' ? 'selected' : ''; ?>>Influencer</option>
                        <option value="admin" <?php echo $user->getRole() == 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                    <span class="error" id="roleError"></span>
                </div>
                
                <div class="input-group">
                    <label>Living Place:</label>
                    <input type="text" name="living_place" id="living_place" value="<?php echo htmlspecialchars($user->getLivingPlace()); ?>" required>
                    <span class="error" id="living_placeError"></span>
                </div>
                
                <div class="input-group">
                    <label>Birth Date:</label>
                    <input type="date" name="birth_date" id="birth_date" value="<?php echo htmlspecialchars($user->getBirthDate()); ?>" required>
                    <span class="error" id="birth_dateError"></span>
                </div>
                
                <button type="submit" class="btn">Update User</button>
                <a href="/user_management/index.php?action=dashboard" class="btn" style="background: #666; text-align: center; display: block; margin-top: 10px;">Cancel</a>
            </form>
        </div>
    </div>
    <script src="/user_management/assets/js/admin_validation.js"></script>
</body>
</html>