<?php
// 1. Start the session at the very beginning
session_start();

// 2. Load dependencies
require_once 'config/Database.php';
require_once 'controllers/AuthController.php';

// 3. Initialize Database and Controller
$database = new Database();
$db = $database->getConnection();
$auth = new AuthController($db);

/**
 * Requirement: Auto-login
 */
if (!isset($_SESSION['user_id'])) {
    $auth->checkAutoLogin();
}

// 4. Determine the action (default to 'home')
$action = $_GET['action'] ?? 'home';

/**
 * NEW REQUIREMENT: Session Gating
 * If the user tries to access 'home' or any profile action without being logged in,
 * force them to the login page.
 */
$protected_actions = ['home', 'profile', 'do_update_profile', 'do_change_password'];

if (in_array($action, $protected_actions) && !isset($_SESSION['user_id'])) {
    header("Location: index.php?action=login");
    exit();
}

/**
 * LOGIC REVERSAL:
 * If the user IS logged in and tries to go to 'login' or 'register', 
 * send them straight to 'home'.
 */
if (isset($_SESSION['user_id']) && ($action === 'login' || $action === 'register')) {
    header("Location: index.php?action=home");
    exit();
}

// 5. UI Layout - Header
include 'views/header.php'; 

// 6. Routing Logic
switch ($action) {
    case 'login':
        include 'views/login_view.php';
        break;
    case 'do_login':
        $auth->handleLogin();
        break;
    case 'register':
        include 'views/register_view.php';
        break;
    case 'do_register':
        $auth->handleRegister();
        break;
    case 'profile':
        $auth->showProfile();
        break;
    case 'do_update_profile':
        $auth->handleUpdateProfile();
        break;
    case 'do_change_password':
        $auth->handleChangePassword();
        break;
    case 'logout':
        $auth->logout();
        break;
    case 'home':
    default:
        include 'views/home.php';
        break;
}

// 7. UI Layout - Footer
include 'views/footer.php';
?>