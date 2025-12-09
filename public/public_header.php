<?php
// PHP variable to determine the current page for navigation highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kpalbe Health Center – Compassionate Community Care</title>
    
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- CORRECTED CSS PATH: Points to the shared assets/css/style.css file -->
    <link rel="stylesheet" href="../assets/css/style.css"> 
    
    <!-- Google Font: Open Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<!-- Top Bar for Hours and Emergency (Changed py-1 to py-2 for better spacing) -->
<div class="top-bar text-white py-2">
    <div class="container d-flex justify-content-between flex-column flex-md-row text-center text-md-start">
        <span class="d-block d-md-inline small">🕘 Mon - Sun: 8:00 AM - 4:00 PM</span>
        <span class="emergency fw-bold small">🚨 Emergency: Call 020-753-819</span>
    </div>
</div>

<!-- Main Navigation -->
<nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="index.php">Kpalbe Health Center</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active fw-bold' : 'text-dark'; ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'services.php') ? 'active fw-bold' : 'text-dark'; ?>" href="services.php">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'about.php') ? 'active fw-bold' : 'text-dark'; ?>" href="about.php">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'contact.php') ? 'active fw-bold' : 'text-dark'; ?>" href="contact.php">Contact</a>
                </li>
                <!-- Book Appointment Button -->
                <li class="nav-item d-grid d-md-block ms-md-3 mb-2 mb-md-0">
                    <a class="btn btn-primary btn-sm text-white" href="appointments.php">Book Appointment</a>
                </li>
                <!-- Staff Login Button (Path: public/ -> config/) -->
                <li class="nav-item d-grid d-md-block ms-md-2">
                    <a class="btn btn-outline-dark btn-sm" href="../cms/login.php">Staff Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main>
<div class="container my-5">
<!-- Content for specific page will go here -->