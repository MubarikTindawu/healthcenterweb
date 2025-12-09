<?php
/**
 * cms_header.php
 * Standard header for all CMS (Staff) pages.
 * Includes security checks, navigation, and layout start.
 * * NOTE: Assumes session_start() is called before inclusion in core files like dashboard.php
 */

// Define the current page for navigation highlighting
$current_page = basename($_SERVER['PHP_SELF']);

// Check if the user is logged in. If not, redirect to the login page.
// This check should be performed on every protected CMS page.
if ($current_page !== 'login.php' && (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true)) {
    header("location: login.php");
    exit;
}

// Security: Prevent caching for sensitive pages
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
header("Pragma: no-cache"); // HTTP 1.0.
header("Expires: 0"); // Proxies.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kpalbe Health Center CMS</title>
    
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS: Path from cms/ to assets/css/style.css -->
    <link rel="stylesheet" href="../assets/css/style.css"> 
    
    <!-- Google Font: Open Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom CMS Styling -->
    <style>
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1000;
            padding: 48px 0 0;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
            background-color: #f8f9fa; /* Light grey background */
        }
        .main-content {
            margin-left: 280px; /* Adjust margin to fit sidebar */
            padding-top: 20px;
        }
        @media (max-width: 992px) {
            .sidebar {
                position: static;
                height: auto;
                padding-top: 10px;
                padding-bottom: 10px;
                width: 100%;
            }
            .main-content {
                margin-left: 0;
            }
        }
        .sidebar .nav-link {
            font-weight: 500;
            color: #343a40;
            padding: 10px 15px;
        }
        .sidebar .nav-link.active {
            color: #fff;
            background-color: #007bff; /* Primary blue for active link */
            border-radius: 5px;
        }
    </style>
</head>
<body>

<!-- Main Top Navbar for Branding/Logout -->
<nav class="navbar navbar-dark sticky-top bg-primary flex-md-nowrap p-2 shadow">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fw-bold text-white" href="dashboard.php">
        <i class="bi bi-gear-fill me-2"></i> Kpalbe CMS
    </a>
    <div class="navbar-nav ms-auto">
        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
            <div class="nav-item text-nowrap">
                <span class="text-white me-3 small">Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Staff Member'); ?></span>
                <a class="btn btn-sm btn-outline-light me-2" href="logout.php">Sign out</a>
            </div>
        <?php endif; ?>
    </div>
</nav>

<!-- Main Layout: Sidebar and Content Area -->
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Navigation -->
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse bg-light">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>" aria-current="page" href="dashboard.php">
                            <i class="bi bi-house-door me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'appointments_list.php') ? 'active' : ''; ?>" href="appointments_list.php">
                            <i class="bi bi-calendar-check me-2"></i> Appointments
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'inquiries.php') ? 'active' : ''; ?>" href="inquiries.php">
                            <i class="bi bi-envelope me-2"></i> Public Inquiries
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'staff_management.php') ? 'active' : ''; ?>" href="staff_management.php">
                            <i class="bi bi-people me-2"></i> Staff Management
                        </a>
                    </li>
                </ul>
                <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                    <span>Quick Actions</span>
                </h6>
                <ul class="nav flex-column mb-2">
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../public/index.php">
                            <i class="bi bi-box-arrow-up-right me-2"></i> View Public Site
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Content Area Start -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">