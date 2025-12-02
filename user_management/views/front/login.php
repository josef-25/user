<!DOCTYPE html>
<html>
<head>
    <title>Login - User Management</title>
    <link rel="stylesheet" href="/user_management/assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="form-box">
            <h2>Login</h2>
            
            <!-- Success messages (allowed - not errors) -->
            <?php if (isset($_GET['message']) && $_GET['message'] == 'success'): ?>
                <div class="message success">Registration successful! Please login.</div>
            <?php endif; ?>
            
            <?php if (isset($_GET['message']) && $_GET['message'] == 'password_reset'): ?>
                <div class="message success">Password reset successfully! You can now login with your new password.</div>
            <?php endif; ?>

            <!-- Hidden field to pass server error to JavaScript -->
            <input type="hidden" id="serverError" value="<?php echo isset($_GET['error']) && $_GET['error'] == 'invalid_credentials' ? 'invalid_credentials' : ''; ?>">

            <form action="/user_management/index.php?action=process_login" method="POST" id="loginForm">
                <div class="input-group">
                    <label>Email Address:</label>
                    <input type="text" name="email" id="email">
                    <span class="error" id="emailError"></span>
                </div>
                
                <div class="input-group">
                    <label>Password:</label>
                    <input type="password" name="password" id="password">
                    <span class="error" id="passwordError"></span>
                </div>
                
                <button type="submit" class="btn">Login</button>
            </form>
            
            <div class="link-group">
                <p class="link">Don't have account? <a href="/user_management/index.php?action=register">Register here</a></p>
                <p class="link">Forgot your password? <a href="/user_management/index.php?action=forgot_password">Reset it here</a></p>
            </div>
        </div>
    </div>
    <script src="/user_management/assets/js/login.js"></script>
</body>
</html>