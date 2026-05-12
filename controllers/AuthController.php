<?php
require_once 'models/User.php';

class AuthController {
    private $userModel;

    public function __construct($db) {
        $this->userModel = new User($db);
    }

    /**
     * Requirement: Login & Sessions
     * Handles authentication and "Remember Me" token generation
     */
    public function handleLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];
            
            $user = $this->userModel->verifyLogin($email, $password);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                // Requirement: Remember Me cookie + token
                if (isset($_POST['remember_me'])) {
                    $selector = bin2hex(random_bytes(8));
                    $token = random_bytes(32);
                    $expires = date('Y-m-d H:i:s', time() + (86400 * 10)); // 10 Days

                    $this->userModel->storeRememberToken($user['id'], $selector, hash('sha256', $token), $expires);
                    
                    // Format: selector:validator
                    setcookie('remember_me', $selector . ':' . bin2hex($token), time() + (86400 * 10), "/", "", false, true);
                }

                header("Location: index.php?action=home");
                exit();
            } else {
                $error = "Invalid email or password.";
                include 'views/login_view.php';
            }
        }
    }

    /**
     * Requirement: Registration
     * Validates unique email, password length, and hashes password
     */
    public function handleRegister() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $address = $_POST['address'];
            $phone = $_POST['phone'];
            $role = $_POST['role'];

            // Validation: Password Length
            if (strlen($password) < 8) {
                $error = "Password must be at least 8 characters.";
                include 'views/register_view.php';
                return;
            }

            // Validation: Unique Email
            if ($this->userModel->emailExists($email)) {
                $error = "This email is already registered.";
                include 'views/register_view.php';
                return;
            }

            // Execute Registration
            if ($this->userModel->register($name, $email, $password, $address, $phone, $role)) {
                header("Location: index.php?action=login&status=registered");
                exit();
            } else {
                $error = "Registration failed. Please try again.";
                include 'views/register_view.php';
            }
        }
    }

    /**
     * Requirement: Session-Gated Profile Page
     * Fetches fresh user data for the profile view
     */
    public function showProfile() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $user = $this->userModel->getUserById($_SESSION['user_id']);
        include 'views/profile_view.php';
    }

    /**
     * Requirement: Update Profile (Name, Email, Address, Phone, Pic)
     */
    public function handleUpdateProfile() {
        if (!isset($_SESSION['user_id'])) return;

        $id = $_SESSION['user_id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $address = $_POST['address'];
        $phone = $_POST['phone'];
        
        $profile_pic = null;

        // Handle File Upload for Profile Picture
        if (!empty($_FILES['profile_pic']['name'])) {
            $target_dir = "assets/uploads/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            
            $file_name = time() . "_" . basename($_FILES["profile_pic"]["name"]);
            $target_file = $target_dir . $file_name;
            
            if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
                $profile_pic = $target_file;
            }
        }

        if ($this->userModel->updateProfile($id, $name, $email, $address, $phone, $profile_pic)) {
            $_SESSION['name'] = $name; // Update session display name
            header("Location: index.php?action=profile&status=updated");
        }
    }

    /**
     * Requirement: Change Password (Requires Current Password)
     */
    public function handleChangePassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_SESSION['user_id'];
            $current_password = $_POST['current_password'];
            $new_password = $_POST['new_password'];

            // Fetch stored hash via Model
            $user = $this->userModel->getUserById($id);

            if (password_verify($current_password, $user['password_hash'])) {
                $new_hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $this->userModel->updatePassword($id, $new_hashed);
                header("Location: index.php?action=profile&status=pass_success");
            } else {
                header("Location: index.php?action=profile&status=pass_error");
            }
        }
    }

    /**
     * Requirement: Auto-login using tokens
     */
    public function checkAutoLogin() {
        if (isset($_COOKIE['remember_me'])) {
            $parts = explode(':', $_COOKIE['remember_me']);
            if (count($parts) !== 2) return;

            $selector = $parts[0];
            $validator = hex2bin($parts[1]);

            $tokenData = $this->userModel->getRememberToken($selector);

            if ($tokenData && hash_equals($tokenData['token_hash'], hash('sha256', $validator))) {
                if (strtotime($tokenData['expires_at']) > time()) {
                    $user = $this->userModel->getUserById($tokenData['user_id']);
                    if ($user) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['name'] = $user['name'];
                        $_SESSION['role'] = $user['role'];
                    }
                }
            }
        }
    }

    /**
     * Requirement: Logout & Cookie destruction
     */
    public function logout() {
        if (isset($_COOKIE['remember_me'])) {
            $parts = explode(':', $_COOKIE['remember_me']);
            $this->userModel->deleteToken($parts[0]);
            setcookie('remember_me', '', time() - 3600, '/');
        }

        session_unset();
        session_destroy();

        header("Location: index.php?action=login");
        exit();
    }
}