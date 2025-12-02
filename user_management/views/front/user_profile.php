<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: /user_management/index.php?action=login");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile - User Management</title>
    <link rel="stylesheet" href="/user_management/assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="form-box">
            <h2>My Profile</h2>
            
            <?php if (isset($_GET['message']) && $_GET['message'] == 'profile_updated'): ?>
                <div class="message success">Profile updated successfully!</div>
            <?php endif; ?>

            <div class="profile-header">
                <div class="profile-photo">
                    <img src="<?php echo !empty($profileData['profile_photo']) ? '/user_management/' . htmlspecialchars($profileData['profile_photo']) : '/user_management/assets/images/default-avatar.png'; ?>" alt="Profile Photo" class="avatar">
                </div>
                <div class="profile-info">
                    <h3><?php echo htmlspecialchars($profileData['name'] . ' ' . $profileData['last_name']); ?></h3>
                    <p class="nickname"><?php echo !empty($profileData['nickname']) ? '@' . htmlspecialchars($profileData['nickname']) : 'No nickname set'; ?></p>
                </div>
            </div>

            <div class="profile-details">
                <h4>Personal Information</h4>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Email:</label>
                        <span><?php echo htmlspecialchars($profileData['email']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Role:</label>
                        <span class="role-badge <?php echo htmlspecialchars($profileData['role']); ?>">
                            <?php echo htmlspecialchars(ucfirst($profileData['role'])); ?>
                        </span>
                    </div>
                    <div class="info-item">
                        <label>Living Place:</label>
                        <span><?php echo htmlspecialchars($profileData['living_place']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Birth Date:</label>
                        <span><?php echo htmlspecialchars($profileData['birth_date']); ?></span>
                    </div>
                </div>

                <h4>Bio</h4>
                <div class="bio-section">
                    <?php if (!empty($profileData['bio'])): ?>
                        <p><?php echo nl2br(htmlspecialchars($profileData['bio'])); ?></p>
                    <?php else: ?>
                        <p class="no-bio">No bio yet. <a href="/user_management/index.php?action=edit_profile">Add one now!</a></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="profile-actions">
                <a href="/user_management/index.php?action=edit_profile" class="btn">Edit Profile</a>
                <a href="/user_management/index.php?action=profile" class="btn" style="background: #999;">Back</a>
            </div>
        </div>
    </div>
</body>
</html>