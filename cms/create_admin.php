<?php
/**
 * create_admin.php
 * WARNING: This script should be run ONCE and then DELETED immediately.
 * Creates the initial Administrator account in the 'users' table.
 */
include '../config/db_config.php'; // <-- UPDATED PATH

// --- CONFIGURATION ---
$admin_username = "admin";
$admin_password = "password123"; // CHANGE THIS PASSWORD AFTER RUNNING!
$admin_role = "Admin";
$admin_email = "admin@kpalbehealth.org";
// ---------------------

// Hash the password securely
// Note: In a real environment, you need a password_verify() call in login.php
$hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

// Check if the user already exists to prevent duplicates
$check_sql = "SELECT id FROM users WHERE username = ?";
if ($check_stmt = mysqli_prepare($link, $check_sql)) {
    mysqli_stmt_bind_param($check_stmt, "s", $admin_username);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);

    if (mysqli_stmt_num_rows($check_stmt) > 0) {
        echo "<h1 style='color: red;'>Error: Admin account '{$admin_username}' already exists.</h1>";
        echo "<p>Please delete this file and proceed to login. No action was taken.</p>";
        mysqli_stmt_close($check_stmt);
        mysqli_close($link);
        exit;
    }
    mysqli_stmt_close($check_stmt);
}

// SQL to insert the new admin user.
$sql_insert = "INSERT INTO users (username, password, role, email) 
               VALUES (?, ?, ?, ?)";

if ($stmt = mysqli_prepare($link, $sql_insert)) {
    // Bind parameters
    mysqli_stmt_bind_param($stmt, "ssss", $param_username, $param_password, $param_role, $param_email);
    
    // Set parameters
    $param_username = $admin_username;
    $param_password = $hashed_password;
    $param_role = $admin_role;
    $param_email = $admin_email;
    
    // Execute the insertion
    if (mysqli_stmt_execute($stmt)) {
        echo "<h1 style='color: green;'>SUCCESS!</h1>";
        echo "<p>Administrator account created successfully!</p>";
        echo "<p><strong>Username:</strong> " . htmlspecialchars($admin_username) . "</p>";
        echo "<p><strong>Password:</strong> " . htmlspecialchars($admin_password) . " (Please log in and change this immediately!)</p>";
        echo "<p style='color: red; font-weight: bold;'>!!! FOR SECURITY, DELETE THE 'create_admin.php' FILE NOW !!!</p>";
    } else {
        echo "<h1 style='color: red;'>CRITICAL ERROR!</h1>";
        echo "<p>Could not execute query. Database table or connection may be incorrect.</p>";
        echo "<p>MySQL Error: " . mysqli_error($link) . "</p>";
    }

    // Close statement
    mysqli_stmt_close($stmt);

} else {
    echo "<h1 style='color: red;'>CRITICAL ERROR!</h1>";
    echo "<p>SQL statement preparation failed. Please check your 'users' table columns: it should have at least 'username', 'password', 'role', and 'email'.</p>";
}

// Close connection
mysqli_close($link);
?>