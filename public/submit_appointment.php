<?php
// submit_appointment.php
// This script processes the appointment request form submitted from the public appointments.php page.

// --- 1. Include necessary files ---
// FIX: Using '../db_config.php' to correctly locate the file from the /public/ directory.
include '../config/db_config.php';

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("location: appointments.php");
    exit;
}

// --- 2. Initialize variables and status ---
$status = 'error'; 

// --- 3. Sanitize and Validate Inputs ---
$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$service_needed = trim($_POST['service_needed'] ?? '');
$preferred_date = trim($_POST['preferred_date'] ?? '');
$preferred_time = trim($_POST['preferred_time'] ?? '');
$message = trim($_POST['message'] ?? '');

// Combine the service requested and the detailed message into the single 'reason' field 
// required by your provided 'appointments' table structure.
$appointment_reason = "Service Requested: " . htmlspecialchars($service_needed) . "\n---\nDetails: " . htmlspecialchars($message);

// Basic validation: Check if required fields are present
if (empty($full_name) || empty($email) || empty($phone) || empty($service_needed) || empty($preferred_date) || empty($preferred_time)) {
    $status = 'error';
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $status = 'error';
} else {
    
    // --- 4. Database Insertion ---
    
    // CORRECTED SQL: The column names now match your provided schema:
    // full_name -> patient_name
    // email -> patient_email
    // preferred_date -> appointment_date
    // preferred_time -> appointment_time
    // (service_needed + message) -> reason
    $sql = "INSERT INTO appointments (patient_name, patient_email, patient_phone, appointment_date, appointment_time, reason) VALUES (?, ?, ?, ?, ?, ?)";
    
    if ($stmt = mysqli_prepare($link, $sql)) {
        
        // Bind variables (6 strings corresponding to the 6 columns in the SQL)
        mysqli_stmt_bind_param($stmt, "ssssss", 
            $full_name, 
            $email, 
            $phone, 
            $preferred_date, 
            $preferred_time, 
            $appointment_reason // This is the combined field
        );
        
        // Attempt to execute the prepared statement
        if (mysqli_stmt_execute($stmt)) {
            $status = 'success';
        } else {
            // Execution failed, log the detailed error
            error_log("Appointment insertion failed: " . mysqli_error($link));
            $status = 'error';
        }

        // Close statement
        mysqli_stmt_close($stmt);
        
    } else {
        // Preparation failed
        error_log("SQL Prepare failed: " . mysqli_error($link));
        $status = 'error';
    }
}

// Close connection before redirection
mysqli_close($link);

// --- 5. Redirect back to the form with the status ---
header("location: appointments.php?status=" . $status);
exit;

?>