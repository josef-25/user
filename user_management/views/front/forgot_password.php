<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password - User Management</title>
    <link rel="stylesheet" href="/user_management/assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="form-box">
            <h2>Reset Your Password</h2>
            
            <!-- Success message only (no error messages in HTML) -->
            <?php if (isset($_GET['message']) && $_GET['message'] == 'password_reset'): ?>
                <div class="message success">Password reset successfully! You can now login with your new password.</div>
            <?php endif; ?>

            <!-- Error container for JavaScript -->
            <div class="message error" id="formError" style="display: none;"></div>

            <form action="/user_management/index.php?action=process_password_reset" method="POST" id="forgotPasswordForm">
                <div class="input-group">
                    <label>Enter your email address:</label>
                    <input type="email" name="email" id="email" required>
                    <span class="error" id="emailError"></span>
                </div>
                
                <div class="input-group">
                    <label>New Password:</label>
                    <input type="password" name="new_password" id="new_password" required>
                    <span class="error" id="newPasswordError"></span>
                </div>
                
                <div class="input-group">
                    <label>Confirm New Password:</label>
                    <input type="password" name="confirm_password" id="confirm_password" required>
                    <span class="error" id="confirmPasswordError"></span>
                </div>
                
                <button type="submit" class="btn">Reset Password</button>
                <a href="/user_management/index.php?action=login" class="btn" style="background: #666; text-align: center; display: block; margin-top: 10px;">Back to Login</a>
            </form>
        </div>
    </div>
    <script src="/user_management/assets/js/forgot_password.js"></script>
</body>
</html>