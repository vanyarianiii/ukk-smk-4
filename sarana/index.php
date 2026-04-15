<?php
session_start();
require_once 'config/database.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'login';
$msg = isset($_SESSION['msg']) ? $_SESSION['msg'] : '';
unset($_SESSION['msg']);

// Initialize controllers
require_once 'controllers/AuthController.php';
require_once 'controllers/SiswaController.php';
require_once 'controllers/AdminController.php';

$authController = new AuthController($conn);
$siswaController = new SiswaController($conn);
$adminController = new AdminController($conn);

// Handle actions
switch ($page) {
    case 'register':
    case 'login':
        $authController->handleRegister();
        $authController->handleLogin();
        break;
    case 'logout':
        $authController->handleLogout();
        break;
    case 'form':
    case 'histori':
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') header('Location: ?page=login');
        $siswaController->handleAspirasiSubmit();
        break;
    default: // admin pages
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
            header('Location: ?page=login');
            exit;
        }
        $adminController->handleAdminActions();
        break;
}

// Include header
require_once 'includes/header.php';

// Load page content
if (!isset($_SESSION['role'])) {
    // Auth pages
    if ($page == 'register') {
        require 'views/auth/register.php';
    } else {
        require 'views/auth/login.php';
    }
} else {
    if ($_SESSION['role'] == 'siswa') {
        if ($page == 'form') {
            require 'views/siswa/form.php';
        } elseif ($page == 'histori') {
            $h = $siswaController->getHistori();
            require 'views/siswa/histori.php';
        }
    } else { // admin
        switch ($page) {
case 'aspirasi':
                require 'views/admin/aspirasi_fixed.php';
                break;



            case 'kategori':
                require 'views/admin/kategori.php';
                break;
            case 'siswa':
                require 'views/admin/siswa.php';
                break;
            case 'user_admin':
                require 'views/admin/user_admin.php';
                break;
            default:
                require 'views/admin/aspirasi.php';
        }
    }
}

require_once 'includes/footer.php';
?>

