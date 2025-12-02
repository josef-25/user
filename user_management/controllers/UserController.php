<?php
class UserController {
    private $userDAO;
    private $profileDAO;

    public function __construct($db) {
        $this->userDAO = new UserDAO($db);
        $this->profileDAO = new ProfileDAO($db);
    }

    // AUTHENTICATION METHODS
    public function showLogin() {
        include 'views/front/login.php';
    }

    public function showRegister() {
        include 'views/front/register.php';
    }

    public function showForgotPassword() {
        include 'views/front/forgot_password.php';
    }

    public function processRegister() {
        if ($_POST) {
            // Validate password length first
            if (strlen($_POST['password']) < 6) {
                header("Location: /user_management/index.php?action=register&error=password_length");
                exit();
            }

            // Create UserEntity object
            $user = new UserEntity(
                null,
                $_POST['name'],
                $_POST['last_name'],
                $_POST['email'],
                $_POST['role'],
                $_POST['living_place'],
                $_POST['birth_date'],
                ''
            );
            
            // Set password (already validated length)
            $user->setPassword($_POST['password']);
            
            // Use DAO to save
            $result = $this->userDAO->create($user);
            
            if ($result instanceof UserEntity) {
                header("Location: /user_management/index.php?action=login&message=success");
            } else {
                header("Location: /user_management/index.php?action=register&error=email_exists");
            }
            exit();
        }
    }

    public function processLogin() {
        if ($_POST) {
            // Get user by email using DAO
            $user = $this->userDAO->getByEmail($_POST['email']);
            
            if ($user && $user->verifyPassword($_POST['password'])) {
                $_SESSION['user_id'] = $user->getId();
                $_SESSION['user_name'] = $user->getName();
                $_SESSION['user_role'] = $user->getRole();
                
                if ($user->isAdmin()) {
                    header("Location: /user_management/index.php?action=dashboard");
                } else {
                    header("Location: /user_management/index.php?action=user_profile");
                }
                exit();
            } else {
                header("Location: /user_management/index.php?action=login&error=invalid_credentials");
                exit();
            }
        }
    }

    public function processPasswordReset() {
        if ($_POST) {
            $email = $_POST['email'];
            $newPassword = $_POST['new_password'];
            $confirmPassword = $_POST['confirm_password'];
            
            // Check if passwords match
            if ($newPassword !== $confirmPassword) {
                header("Location: /user_management/index.php?action=forgot_password");
                exit();
            }
            
            // Check if email exists
            $user = $this->userDAO->getByEmail($email);
            if (!$user) {
                header("Location: /user_management/index.php?action=forgot_password");
                exit();
            }
            
            // Validate password length
            if (strlen($newPassword) < 6) {
                header("Location: /user_management/index.php?action=forgot_password");
                exit();
            }
            
            // Update password
            $result = $this->userDAO->updatePassword($email, $newPassword);
            
            if ($result) {
                header("Location: /user_management/index.php?action=login&message=password_reset");
            } else {
                header("Location: /user_management/index.php?action=forgot_password");
            }
            exit();
        }
    }

    // PROFILE METHODS
    public function showProfile() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /user_management/index.php?action=login");
            exit();
        }
        // Redirect to enhanced profile
        header("Location: /user_management/index.php?action=user_profile");
        exit();
    }

    public function showUserProfile() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /user_management/index.php?action=login");
            exit();
        }

        $user = $this->userDAO->getById($_SESSION['user_id']);
        $profileData = $this->profileDAO->getProfileWithUser($_SESSION['user_id']);
        
        include 'views/front/user_profile.php';
    }

    public function showEditProfile() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /user_management/index.php?action=login");
            exit();
        }

        $profileData = $this->profileDAO->getProfileWithUser($_SESSION['user_id']);
        include 'views/front/edit_profile.php';
    }

    public function processUpdateProfile() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /user_management/index.php?action=login");
            exit();
        }

        if ($_POST) {
            $nickname = $_POST['nickname'] ?? '';
            $bio = $_POST['bio'] ?? '';
            $profile_photo = null;

            // Handle file upload
            if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] == 0) {
                $profile_photo = $this->handleFileUpload($_FILES['profile_photo']);
            }

            $result = $this->profileDAO->updateProfile($_SESSION['user_id'], $nickname, $profile_photo, $bio);
            
            if ($result) {
                header("Location: /user_management/index.php?action=user_profile&message=profile_updated");
            } else {
                header("Location: /user_management/index.php?action=edit_profile");
            }
            exit();
        }
    }

    private function handleFileUpload($file) {
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $maxSize = 2 * 1024 * 1024;

        if (!in_array($file['type'], $allowedTypes) || $file['size'] > $maxSize) {
            return null;
        }

        $uploadDir = 'uploads/profiles/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . '_' . uniqid() . '_' . preg_replace("/[^a-zA-Z0-9\.]/", "_", $file['name']);
        $filePath = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            return $filePath;
        }

        return null;
    }

    // ADMIN CRUD METHODS
    public function showDashboard() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
            header("Location: /user_management/index.php?action=login");
            exit();
        }
        
        // Get array of UserEntity objects
        $users = $this->userDAO->getAll();
        include 'views/back/dashboard.php';
    }

    public function showAddUser() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
            header("Location: /user_management/index.php?action=login");
            exit();
        }
        include 'views/back/add_user.php';
    }

    public function processAddUser() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
            header("Location: /user_management/index.php?action=login");
            exit();
        }

        if ($_POST) {
            // Validate password length
            if (strlen($_POST['password']) < 6) {
                header("Location: /user_management/index.php?action=add_user&error=password_length");
                exit();
            }

            $user = new UserEntity(
                null,
                $_POST['name'],
                $_POST['last_name'],
                $_POST['email'],
                $_POST['role'],
                $_POST['living_place'],
                $_POST['birth_date'],
                ''
            );
            
            $user->setPassword($_POST['password']);
            
            $result = $this->userDAO->create($user);
            
            if ($result instanceof UserEntity) {
                header("Location: /user_management/index.php?action=dashboard&message=user_added");
            } else {
                header("Location: /user_management/index.php?action=add_user&error=email_exists");
            }
            exit();
        }
    }

    public function showEditUser() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
            header("Location: /user_management/index.php?action=login");
            exit();
        }

        if (isset($_GET['id'])) {
            $user = $this->userDAO->getById($_GET['id']);
            if ($user) {
                include 'views/back/edit_user.php';
            } else {
                header("Location: /user_management/index.php?action=dashboard&error=user_not_found");
            }
        } else {
            header("Location: /user_management/index.php?action=dashboard");
        }
    }

    public function processEditUser() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
            header("Location: /user_management/index.php?action=login");
            exit();
        }

        if ($_POST && isset($_POST['id'])) {
            $user = new UserEntity(
                $_POST['id'],
                $_POST['name'],
                $_POST['last_name'],
                $_POST['email'],
                $_POST['role'],
                $_POST['living_place'],
                $_POST['birth_date'],
                ''
            );
            
            $result = $this->userDAO->update($user);
            
            if ($result) {
                header("Location: /user_management/index.php?action=dashboard&message=user_updated");
            } else {
                header("Location: /user_management/index.php?action=edit_user&id=" . $_POST['id'] . "&error=email_exists");
            }
            exit();
        }
    }

    public function deleteUser() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
            header("Location: /user_management/index.php?action=login");
            exit();
        }

        if (isset($_GET['id'])) {
            $result = $this->userDAO->delete($_GET['id']);
            if ($result) {
                header("Location: /user_management/index.php?action=dashboard&message=user_deleted");
            } else {
                header("Location: /user_management/index.php?action=dashboard&error=delete_failed");
            }
            exit();
        }
    }

    public function logout() {
        session_destroy();
        header("Location: /user_management/index.php?action=login");
        exit();
    }
}
?>