<!DOCTYPE html>
<html>
<head>
    <title>Register - User Management</title>
    <link rel="stylesheet" href="/user_management/assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="form-box">
            <h2>Register</h2>
            
            <?php if (isset($_GET['message']) && $_GET['message'] == 'success'): ?>
                <div class="message success">Registration successful! Please login.</div>
            <?php endif; ?>
            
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
            
            <form action="/user_management/index.php?action=process_register" method="POST" id="registerForm">
                <div class="input-group">
                    <label>Name:</label>
                    <input type="text" name="name" id="name">
                    <span class="error" id="nameError"></span>
                </div>
                
                <div class="input-group">
                    <label>Last Name:</label>
                    <input type="text" name="last_name" id="last_name">
                    <span class="error" id="last_nameError"></span>
                </div>
                
                <div class="input-group">
                    <label>Email:</label>
                    <input type="text" name="email" id="email">
                    <span class="error" id="emailError"></span>
                </div>
                
                <div class="input-group">
                    <label>Role:</label>
                    <select name="role" id="role">
                        <option value="">Select Role</option>
                        <option value="user">User</option>
                        <option value="influencer">Influencer</option>
                    </select>
                    <span class="error" id="roleError"></span>
                </div>
                
                <div class="input-group">
                    <label>Living Place:</label>
                    <input type="text" name="living_place" id="living_place">
                    <span class="error" id="living_placeError"></span>
                </div>
                
                <div class="input-group">
                    <label>Birth Date:</label>
                    <input type="date" name="birth_date" id="birth_date">
                    <span class="error" id="birth_dateError"></span>
                </div>
                
                <div class="input-group">
                    <label>Password:</label>
                    <input type="password" name="password" id="password">
                    <span class="error" id="passwordError"></span>
                </div>
                
                <button type="submit" class="btn">Register</button>
            </form>
            
            <p class="link">Already have account? <a href="/user_management/index.php?action=login">Login here</a></p>
        </div>
    </div>
    <script src="/user_management/assets/js/register.js"></script>
</body>
</html>