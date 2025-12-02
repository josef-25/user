<?php
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: /user_management/index.php?action=login");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="/user_management/assets/css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="dashboard-header">
            <h1>Admin Dashboard</h1>
            <div class="user-info">
                Welcome, <?php echo $_SESSION['user_name']; ?>!
                <a href="/user_management/index.php?action=logout" class="logout-btn">Logout</a>
            </div>
        </div>

        <!-- Success/Error Messages -->
        <?php if (isset($_GET['message'])): ?>
            <div class="message success" style="background: #e8f5e8; color: #2e7d32; padding: 15px; margin: 20px; border-radius: 4px; text-align: center;">
                <?php 
                switch($_GET['message']) {
                    case 'user_added': echo "User added successfully!"; break;
                    case 'user_updated': echo "User updated successfully!"; break;
                    case 'user_deleted': echo "User deleted successfully!"; break;
                }
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="message error" style="background: #ffebee; color: #c62828; padding: 15px; margin: 20px; border-radius: 4px; text-align: center;">
                <?php 
                switch($_GET['error']) {
                    case 'delete_failed': echo "Error deleting user!"; break;
                    case 'user_not_found': echo "User not found!"; break;
                }
                ?>
            </div>
        <?php endif; ?>
        
        <div class="dashboard-actions" style="padding: 20px; text-align: center;">
            <a href="/user_management/index.php?action=add_user" class="btn" style="display: inline-block; width: auto; padding: 12px 24px;">Add New User</a>
        </div>
        
        <div class="users-table-container">
            <h3>All Registered Users</h3>
            <table class="dashboard-table">
                <tr>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Living Place</th>
                    <th>Birth Date</th>
                    <th>Age</th>
                    <th>Actions</th>
                </tr>
                <?php foreach($users as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user->getId()); ?></td>
                    <td><?php echo htmlspecialchars($user->getName()); ?></td>
                    <td><?php echo htmlspecialchars($user->getLastName()); ?></td>
                    <td><?php echo htmlspecialchars($user->getEmail()); ?></td>
                    <td><span class="role-badge <?php echo htmlspecialchars($user->getRole()); ?>"><?php echo htmlspecialchars($user->getRole()); ?></span></td>
                    <td><?php echo htmlspecialchars($user->getLivingPlace()); ?></td>
                    <td><?php echo htmlspecialchars($user->getBirthDate()); ?></td>
                    <td><?php echo $user->getAge(); ?> years</td>
                    <td>
                        <a href="/user_management/index.php?action=edit_user&id=<?php echo $user->getId(); ?>" class="btn" style="background: #2196F3; padding: 8px 12px; font-size: 12px; display: inline-block; width: auto; margin: 2px;">Edit</a>
                        <a href="/user_management/index.php?action=delete_user&id=<?php echo $user->getId(); ?>" class="btn" style="background: #f44336; padding: 8px 12px; font-size: 12px; display: inline-block; width: auto; margin: 2px;" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</body>
</html>