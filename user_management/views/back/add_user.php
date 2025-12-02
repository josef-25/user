<?php
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: /user_management/index.php?action=login");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add User - Admin Dashboard</title>
    <link rel="stylesheet" href="/user_management/assets/css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="dashboard-header">
            <h1>Add New User</h1>
            <div class="user-info">
                Welcome, <?php echo $_SESSION['user_name']; ?>!
                <a href="/user_management/index.php?action=dashboard" class="logout-btn">Back to Dashboard</a>
                <a href="/user_management/index.php?action=logout" class="logout-btn">Logout</a>
            </div>
        </div>
        
        <div class="form-box" style="margin: 20px auto; max-width: 600px;">
            <h2>Add New User</h2>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="message error">
                    <?php 
                    switch($_GET['error']) {
                        case 'password_length': 
                            echo "Password must be at least 6 characters";
                            break;
                        case 'email_exists':
                            echo "Email already exists!";
                            break;
                    }
                    ?>
                </div>
            <?php endif; ?>
            
            <form action="/user_management/index.php?action=process_add_user" method="POST" id="addUserForm">
                <div class="input-group">
                    <label>Name:</label>
                    <input type="text" name="name" id="name" required>
                    <span class="error" id="nameError"></span>
                </div>
                
                <div class="input-group">
                    <label>Last Name:</label>
                    <input type="text" name="last_name" id="last_name" required>
                    <span class="error" id="last_nameError"></span>
                </div>
                
                <div class="input-group">
                    <label>Email:</label>
                    <input type="email" name="email" id="email" required>
                    <span class="error" id="emailError"></span>
                </div>
                
                <div class="input-group">
                    <label>Role:</label>
                    <select name="role" id="role" required>
                        <option value="">Select Role</option>
                        <option value="user">User</option>
                        <option value="influencer">Influencer</option>
                        <option value="admin">Admin</option>
                    </select>
                    <span class="error" id="roleError"></span>
                </div>
                
                <div class="input-group">
                    <label>Living Place:</label>
                    <input type="text" name="living_place" id="living_place" required>
                    <span class="error" id="living_placeError"></span>
                </div>
                
                <div class="input-group">
                    <label>Birth Date:</label>
                    <input type="date" name="birth_date" id="birth_date" required>
                    <span class="error" id="birth_dateError"></span>
                </div>
                
                <div class="input-group">
                    <label>Password:</label>
                    <input type="password" name="password" id="password" required>
                    <span class="error" id="passwordError"></span>
                </div>
                
                <button type="submit" class="btn">Add User</button>
                <a href="/user_management/index.php?action=dashboard" class="btn" style="background: #666; text-align: center; display: block; margin-top: 10px;">Cancel</a>
            </form>
        </div>
    </div>
    <script src="/user_management/assets/js/admin_validation.js"></script>
</body>
</html>