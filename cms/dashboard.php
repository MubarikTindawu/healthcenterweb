<?php
/**
 * dashboard.php
 * Main landing page for the CMS, providing key statistics and links.
 */

session_start();
// Include the database config (required for fetching stats)
require_once '../config/db_config.php'; // <-- UPDATED PATH

// Include the header, which handles the security check (if not logged in, redirects to login.php)
include 'cms_header.php'; 

// --------------------------------------------------------------------------------
// 1. FETCH DASHBOARD STATS
// --------------------------------------------------------------------------------

// Total Inquiries
$total_inquiries = 0;
$result = mysqli_query($link, "SELECT COUNT(id) AS total FROM inquiries");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $total_inquiries = $row['total'];
}

// Unread Inquiries
$unread_inquiries = 0;
$result = mysqli_query($link, "SELECT COUNT(id) AS unread FROM inquiries WHERE is_read = 0");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $unread_inquiries = $row['unread'];
}

// Total Appointments (Assuming an 'appointments' table exists)
$total_appointments = 0;
$result = mysqli_query($link, "SELECT COUNT(id) AS total FROM appointments");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $total_appointments = $row['total'];
}

// Today's Appointments
$todays_appointments = 0;
// Assuming appointment_date is stored as 'YYYY-MM-DD'
$today_date = date('Y-m-d');
$sql = "SELECT COUNT(id) AS today_count FROM appointments WHERE appointment_date = ?";

if ($stmt = mysqli_prepare($link, $sql)) {
    mysqli_stmt_bind_param($stmt, "s", $today_date);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        $todays_appointments = $row['today_count'];
    }
    mysqli_stmt_close($stmt);
}


// Close the database connection
mysqli_close($link);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2 text-secondary"><i class="bi bi-speedometer2 me-2"></i> Dashboard Overview</h1>
</div>

<!-- Key Metric Cards -->
<div class="row">
    
    <!-- Card 1: Today's Appointments -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card text-white bg-primary shadow-lg h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="display-5 fw-bold"><?php echo $todays_appointments; ?></h3>
                        <p class="mb-0">Today's Appointments</p>
                    </div>
                    <i class="bi bi-calendar-day display-4"></i>
                </div>
                <a href="../cms/appointments_list.php" class="text-white small stretched-link text-decoration-none">View Details <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    
    <!-- Card 2: Total Appointments -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card text-white bg-success shadow-lg h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="display-5 fw-bold"><?php echo $total_appointments; ?></h3>
                        <p class="mb-0">Total Appointments Logged</p>
                    </div>
                    <i class="bi bi-calendar-check display-4"></i>
                </div>
                <a href="../cms/appointments_list.php" class="text-white small stretched-link text-decoration-none">Manage Appointments <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <!-- Card 3: Unread Inquiries -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card text-white bg-danger shadow-lg h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="display-5 fw-bold"><?php echo $unread_inquiries; ?></h3>
                        <p class="mb-0">New Public Inquiries</p>
                    </div>
                    <i class="bi bi-envelope-open display-4"></i>
                </div>
                <a href="inquiries.php" class="text-white small stretched-link text-decoration-none">View New Inquiries <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <!-- Card 4: Total Inquiries -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card text-white bg-info shadow-lg h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="display-5 fw-bold"><?php echo $total_inquiries; ?></h3>
                        <p class="mb-0">Total Inquiries Received</p>
                    </div>
                    <i class="bi bi-chat-dots display-4"></i>
                </div>
                <a href="inquiries.php" class="text-white small stretched-link text-decoration-none">View All Inquiries <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

</div>

<h3 class="mt-4 mb-3 text-secondary border-bottom pb-2">What's Next?</h3>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-primary"><i class="bi bi-list-task me-2"></i> Quick Actions</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><a href="appointments_list.php">Review Upcoming Appointments</a></li>
                    <li class="list-group-item"><a href="inquiries.php">Respond to New Inquiries (<?php echo $unread_inquiries; ?> unread)</a></li>
                    <li class="list-group-item"><a href="staff_management.php">Manage Staff Accounts</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-primary"><i class="bi bi-info-circle me-2"></i> System Information</h5>
                <p class="card-text small text-muted">
                    <i class="bi bi-person-fill me-2"></i> Logged in as: <span class="fw-bold text-dark"><?php echo htmlspecialchars($_SESSION['username'] ?? 'N/A'); ?></span>
                </p>
                <p class="card-text small text-muted">
                    <i class="bi bi-clock me-2"></i> Server Time: <span class="fw-bold text-dark"><?php echo date('F j, Y, g:i a'); ?></span>
                </p>
            </div>
        </div>
    </div>
</div>

<?php 
// Include the standard CMS footer
include 'cms_footer.php'; 
?>