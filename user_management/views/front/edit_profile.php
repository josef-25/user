<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: /user_management/index.php?action=login");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile - User Management</title>
    <link rel="stylesheet" href="/user_management/assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="form-box">
            <h2>Edit Profile</h2>
            
            <div class="message error" id="formError" style="display: none;"></div>

            <form action="/user_management/index.php?action=process_update_profile" method="POST" enctype="multipart/form-data" id="editProfileForm">
                <div class="input-group">
                    <label>Nickname:</label>
                    <input type="text" name="nickname" id="nickname" value="<?php echo !empty($profileData['nickname']) ? htmlspecialchars($profileData['nickname']) : ''; ?>">
                    <span class="error" id="nicknameError"></span>
                    <small>Maximum 100 characters</small>
                </div>
                
                <div class="input-group">
                    <label>Profile Photo:</label>
                    <input type="file" name="profile_photo" id="profile_photo" accept="image/*">
                    <span class="error" id="profile_photoError"></span>
                    <small>JPEG, PNG, or GIF under 2MB</small>
                </div>
                
                <div class="input-group">
                    <label>Bio:</label>
                    <textarea name="bio" id="bio" rows="4" placeholder="Tell us about yourself..."><?php echo !empty($profileData['bio']) ? htmlspecialchars($profileData['bio']) : ''; ?></textarea>
                    <span class="error" id="bioError"></span>
                    <small>Maximum 1000 characters</small>
                </div>
                
                <button type="submit" class="btn">Update Profile</button>
                <a href="/user_management/index.php?action=user_profile" class="btn" style="background: #666; text-align: center; display: block; margin-top: 10px;">Cancel</a>
            </form>
        </div>
    </div>
    <script src="/user_management/assets/js/profile_validation.js"></script>
</body>
</html>