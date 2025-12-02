<?php
// Start session once at the VERY BEGINNING
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Front Controller - MVC Router
include 'config/database.php';
include 'models/UserEntity.php';
include 'models/UserDAO.php';
include 'models/ProfileEntity.php';
include 'models/ProfileDAO.php';
include 'controllers/UserController.php';

// Database connection
$database = new Database();
$db = $database->getConnection();

// Create controller
$userController = new UserController($db);

// Get action from URL
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

// Route requests
switch($action) {
    case 'register':
        $userController->showRegister();
        break;
        
    case 'process_register':
        $userController->processRegister();
        break;
        
    case 'login':
        $userController->showLogin();
        break;
        
    case 'process_login':
        $userController->processLogin();
        break;
        
    case 'forgot_password':
        $userController->showForgotPassword();
        break;
        
    case 'process_password_reset':
        $userController->processPasswordReset();
        break;
        
    case 'dashboard':
        $userController->showDashboard();
        break;
        
    case 'profile':
        $userController->showProfile();
        break;

    // ADMIN CRUD ROUTES
    case 'add_user':
        $userController->showAddUser();
        break;
        
    case 'process_add_user':
        $userController->processAddUser();
        break;
        
    case 'edit_user':
        $userController->showEditUser();
        break;
        
    case 'process_edit_user':
        $userController->processEditUser();
        break;
        
    case 'delete_user':
        $userController->deleteUser();
        break;

    // PROFILE ROUTES
    case 'user_profile':
        $userController->showUserProfile();
        break;
        
    case 'edit_profile':
        $userController->showEditProfile();
        break;
        
    case 'process_update_profile':
        $userController->processUpdateProfile();
        break;
        
    case 'logout':
        $userController->logout();
        break;
        
    default:
        $userController->showLogin();
        break;
}
?>