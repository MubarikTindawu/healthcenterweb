<?php
// submit_contact.php - Handles form submission, validates input, and inserts the message 
// into the 'inquiries' table.

// Configuration file for database connection
include '../config/db_config.php';

// Check if the form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Sanitize and Validate Input
    $name = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS));
    $email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $subject = trim(filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_SPECIAL_CHARS));
    $message = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS));

    // Basic validation check
    if (empty($name) || empty($email) || empty($subject) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Validation failed
        header("location: contact.php?status=error");
        exit;
    }

    // --- CRITICAL FIX ---
    // The user's table 'inquiries' only has one content column 'message',
    // so we combine the submitted subject and message for compatibility.
    $full_message_content = "Subject: " . $subject . "\n\n---\n\nMessage: " . $message;
    
    // 2. Prepare and Execute SQL Statement to Save to Database
    // Correctly using table 'inquiries' and column 'message'
    $sql_insert = "INSERT INTO inquiries (sender_name, sender_email, message) VALUES (?, ?, ?)";
    
    // Now we only bind three parameters (name, email, message)
    if ($stmt = mysqli_prepare($link, $sql_insert)) {
        // Bind variables to the prepared statement as parameters
        mysqli_stmt_bind_param($stmt, "sss", $param_name, $param_email, $param_message_content);
        
        // Set parameters
        $param_name = $name;
        $param_email = $email;
        $param_message_content = $full_message_content;
        
        // Attempt to execute the prepared statement
        if (mysqli_stmt_execute($stmt)) {
            // Database insert SUCCESS! Redirect with success status.
            header("location: contact.php?status=success");
            exit;
        } else {
            // Database execution failed - this is a critical error
            error_log("Contact form submission failed (DB error): " . mysqli_error($link));
            // Redirect with error
            header("location: contact.php?status=error");
            exit;
        }

        // Close statement
        mysqli_stmt_close($stmt);
    } else {
        // SQL preparation failed
        error_log("SQL Prepare failed for contact form: " . mysqli_error($link));
        // Redirect with error
        header("location: contact.php?status=error");
        exit;
    }

    // Close connection (only reached if no redirect occurred above, which is unlikely)
    mysqli_close($link);

} else {
    // If accessed directly without POST data
    header("location: contact.php");
    exit;
}
?>