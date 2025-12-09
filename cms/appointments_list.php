<?php
// appointments_list.php - CMS module to view and manage public appointment requests

// === IMPORTANT: PHPMailer Setup and File Check ===
$mailer_path = '../cms/phpmailer/';
$required_files = ['Exception.php', 'PHPMailer.php', 'SMTP.php'];

foreach ($required_files as $file) {
    if (!file_exists($mailer_path . $file)) {
        // Since you previously fixed the path, this shouldn't trigger, but keeps the safety check.
        die("
            <div style='padding: 20px; background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; margin: 15px; border-radius: 5px;'>
                <h3>PHPMailer Missing File Error</h3>
                <p>The required PHPMailer file <strong>" . htmlspecialchars($mailer_path . $file) . "</strong> could not be found.</p>
                <p><strong>Action:</strong> Please ensure you have downloaded the PHPMailer source and placed the <code>Exception.php</code>, <code>PHPMailer.php</code>, and <code>SMTP.php</code> files inside the <code>vendor/PHPMailer/src/</code> directory relative to the <code>cms/</code> folder.</p>
            </div>
        ");
    }
    require $mailer_path . $file;
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// === DATABASE & SESSION SETUP ===
include '../config/db_config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CRITICAL SECURITY CHECK: Check if the user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

$status_message = '';

// =======================================================
// FUNCTION: SEND EMAIL NOTIFICATION TO PATIENT using PHPMailer (SMTP)
// =======================================================
function send_appointment_email($recipient_email, $patient_name, $new_status, $appointment_date, $appointment_time, $service_name) {
    
    // --- START: SMTP CONFIGURATION - YOU MUST UPDATE THESE! ---
    // --- RECOMMENDED: Use a dedicated App Password if using Gmail/Google Workspace ---
    $SMTP_HOST = 'smtp.gmail.com';     // Common host for Gmail, or use your web host's SMTP
    $SMTP_USER = 'yahayamubariktindawu092@gmail.com'; // The email address you are sending from
    $SMTP_PASS = 'qqxn jjtg woir rubv'; // IMPORTANT: Use an App Password, NOT your main password
    $SMTP_PORT = 587;                  // 587 uses STARTTLS (PHPMailer::ENCRYPTION_STARTTLS)
    $CLINIC_NAME = "Kpalbe Health Center Web";
    $CLINIC_EMAIL = $SMTP_USER; // Should match the sender email
    // --- END: SMTP CONFIGURATION ---

    $mail = new PHPMailer(true); // Passing `true` enables exceptions

    try {
        // Server settings for debugging and configuration
        $mail->isSMTP();                                           
        $mail->Host       = $SMTP_HOST;                     
        $mail->SMTPAuth   = true;                                   
        $mail->Username   = $SMTP_USER;                     
        $mail->Password   = $SMTP_PASS;                              
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
        $mail->Port       = $SMTP_PORT;                                    
        $mail->CharSet    = 'UTF-8';
        
        // TEMPORARY: Enable verbose debugging to see connection errors
        // You MUST comment this out or set it to 0 once emailing works.
        $mail->SMTPDebug = 2; 
        $mail->Debugoutput = 'html'; // Display debug output nicely in the browser

        // Recipients
        $mail->setFrom($CLINIC_EMAIL, $CLINIC_NAME . ' Administration');
        $mail->addAddress($recipient_email, $patient_name);

        // Content
        $mail->isHTML(false); // Set email format to plain text
        $mail->Subject = "Your Appointment Status Update from {$CLINIC_NAME}";
        
        $message = "Dear {$patient_name},\n\n";
        
        if ($new_status == 'Approved') {
            $message .= "We are pleased to confirm that your appointment has been APPROVED.\n\n";
            $message .= "Details:\n";
            $message .= "  Service: {$service_name}\n";
            $message .= "  Date: {$appointment_date}\n";
            $message .= "  Time: {$appointment_time}\n\n";
            $message .= "Please arrive 15 minutes early. We look forward to seeing you!\n";
        } else if ($new_status == 'Rejected') {
            $message .= "We regret to inform you that your appointment request for {$service_name} on {$appointment_date} at {$appointment_time} has been REJECTED at this time.\n\n";
            $message .= "This may be due to a scheduling conflict or unavailability.\n";
            $message .= "Please contact us directly to reschedule.\n";
        } else if ($new_status == 'Cancelled') {
            $message .= "Your appointment for {$service_name} on {$appointment_date} at {$appointment_time} has been CANCELLED.\n\n";
            $message .= "If you did not initiate this change, please contact us immediately.\n";
        } else {
            $message .= "Your appointment status has been updated to: {$new_status}.\n";
        }

        $message .= "\n\nThank you for choosing {$CLINIC_NAME}.\n";
        $message .= "Sincerely,\n";
        $message .= "The {$CLINIC_NAME} Administration\n";

        $mail->Body = $message;

        $mail->send();
        return true; // Email sent successfully
        
    } catch (Exception $e) {
        // Log the detailed PHPMailer error (will appear in your XAMPP error log file)
        error_log("PHPMailer Error for Appointment #{$_GET['id']}: " . $mail->ErrorInfo);
        return false; // Email failed to send
    }
}

// -------------------------------------------------------
// FUNCTIONALITY: Handle status updates (Approve, Reject, Cancel, Pending)
// -------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['action']) && isset($_GET['id'])) {
    
    $appointment_id = (int)$_GET['id'];
    $action = $_GET['action'];
    $new_status = '';
    
    // Ensure correct status strings for database/email consistency
    switch ($action) {
        case 'approve':
            $new_status = 'Approved';
            break;
        case 'reject':
            $new_status = 'Rejected';
            break;
        case 'cancel':
            $new_status = 'Cancelled';
            break;
        case 'pending':
            $new_status = 'Pending';
            break;
        default:
            header("location: appointments_list.php");
            exit;
    }

    // Step 1: Retrieve all appointment details *before* updating the status (needed for email)
    // (This uses $link, which is defined in db_config.php)
    $appt_data = null;
    $sql_fetch = "SELECT patient_name, patient_email, appointment_date, appointment_time, reason FROM appointments WHERE id = ?";
    if ($stmt_fetch = mysqli_prepare($link, $sql_fetch)) {
        mysqli_stmt_bind_param($stmt_fetch, "i", $appointment_id);
        if (mysqli_stmt_execute($stmt_fetch)) {
            $result_fetch = mysqli_stmt_get_result($stmt_fetch);
            $appt_data = mysqli_fetch_assoc($result_fetch);
        }
        mysqli_stmt_close($stmt_fetch);
    }
    
    // Stop if data retrieval failed
    if (!$appt_data) {
        $status_message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error: Could not retrieve appointment details for email notification. <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    } else {

        // Step 2: Update the status in the database
        $sql_update = "UPDATE appointments SET status = ? WHERE id = ?";
        
        if ($stmt = mysqli_prepare($link, $sql_update)) {
            mysqli_stmt_bind_param($stmt, "si", $new_status, $appointment_id);
            
            if (mysqli_stmt_execute($stmt)) {

                // --- Email Notification Logic ---
                $email_success = true;
                $email_message = "Status updated successfully.";

                // Only send email for final decisions (Approved, Rejected, Cancelled)
                if ($new_status == 'Approved' || $new_status == 'Rejected' || $new_status == 'Cancelled') {
                    
                    // Parse service name from the reason field
                    $reason_lines = explode("\n", $appt_data['reason']);
                    $service_name = trim(str_replace('Service Requested:', '', $reason_lines[0]));

                    $email_sent = send_appointment_email(
                        $appt_data['patient_email'], 
                        $appt_data['patient_name'], 
                        $new_status, 
                        $appt_data['appointment_date'], 
                        $appt_data['appointment_time'],
                        $service_name
                    );

                    if ($email_sent) {
                        $email_message = "Status updated and **Email notification sent** to " . htmlspecialchars($appt_data['patient_email']) . ".";
                    } else {
                        $email_success = false;
                        // IMPORTANT: Warn the user about PHPMailer config.
                        $email_message = "Status updated, but **email failed to send**. Check PHPMailer configuration (SMTP, User, Pass) and XAMPP error logs for details.";
                        
                        // If debugging is active, the detailed PHPMailer error will be visible above the rest of the page content.
                    }
                }
                // --- END Email Notification Logic ---

                // Success: Redirect with a full message
                $final_message = "Appointment ID " . $appointment_id . " status changed to {$new_status}. " . $email_message;
                header("location: appointments_list.php?status=success&message=" . urlencode($final_message));
                exit;
            } else {
                // DB update failure
                $status_message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error: Could not update appointment status. ' . mysqli_error($link) . ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            }
            mysqli_stmt_close($stmt);
        } else {
            $status_message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Database preparation error: ' . mysqli_error($link) . ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
        }
    }
}

// Check for status messages after successful redirect
if (isset($_GET['status']) && $_GET['status'] == 'success' && isset($_GET['message'])) {
    // The message includes the result of the email attempt
    $status_message = '<div class="alert alert-success alert-dismissible fade show" role="alert">' . htmlspecialchars($_GET['message']) . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
}

// -------------------------------------------------------
// FETCH ALL APPOINTMENTS
// -------------------------------------------------------
$appointments = [];

// Order by Pending first, then by date/time
$sql_select = "SELECT * FROM appointments ORDER BY FIELD(status, 'Pending', 'Approved', 'Rejected', 'Cancelled'), appointment_date ASC, appointment_time ASC";

$result = mysqli_query($link, $sql_select);

if ($result) {
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $appointments[] = $row;
        }
        mysqli_free_result($result);
    }
} else {
    // CRITICAL: Handle the database error
    $status_message .= '<div class="alert alert-danger">Database Error: Could not retrieve appointments. ' . mysqli_error($link) . '</div>';
}

// -------------------------------------------------------
// INCLUDE HEADER 
// -------------------------------------------------------
include 'cms_header.php'; 
?>

<div class="container-fluid">
    <?php echo $status_message; // Display status messages here ?>
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary"><i class="bi bi-calendar-range-fill me-2"></i>Appointment Requests</h2>
        <span class="badge bg-info text-dark">Total Requests: <?php echo count($appointments); ?></span>
    </div>

    <?php if (empty($appointments)): ?>
        <div class="alert alert-info text-center" role="alert">
            No appointment requests have been submitted yet.
        </div>
    <?php else: ?>
        <div class="table-responsive shadow-sm rounded bg-white p-3">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 5%;">ID</th>
                        <th style="width: 15%;">Status</th>
                        <th style="width: 25%;">Patient & Contact</th>
                        <th style="width: 20%;">Date & Service</th>
                        <th style="width: 25%;">Details (Reason)</th>
                        <th style="width: 10%;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appt): 
                        $status = $appt['status'];
                        $row_class = match ($status) {
                            'Approved' => 'table-success',
                            'Rejected', 'Cancelled' => 'table-danger',
                            default => 'fw-bold', // Pending
                        };
                        $status_badge_class = match ($status) {
                            'Approved' => 'bg-success',
                            'Rejected', 'Cancelled' => 'bg-danger',
                            default => 'bg-warning text-dark',
                        };
                        
                        // Parse the 'reason' field to separate service and message
                        $reason_lines = explode("\n", $appt['reason']);
                        $service_line = array_shift($reason_lines); 
                        
                        // Extract just the service name (removes "Service Requested: ")
                        $service_display = htmlspecialchars(trim(str_replace('Service Requested:', '', $service_line))); 
                        $message_display = htmlspecialchars(implode("\n", $reason_lines)); // Gets the rest (Details)

                        // Safe date/time handling
                        $createdAtDisplay = 'N/A';
                        if (isset($appt['created_at']) && !empty($appt['created_at'])) {
                            $createdAtDisplay = htmlspecialchars(date('M j, Y', strtotime($appt['created_at'])));
                        }

                        $appointmentDateDisplay = 'N/A';
                        if (isset($appt['appointment_date']) && !empty($appt['appointment_date'])) {
                            $appointmentDateDisplay = htmlspecialchars(date('M j, Y', strtotime($appt['appointment_date'])));
                        }

                        $appointmentTimeDisplay = 'N/A';
                        if (isset($appt['appointment_time']) && !empty($appt['appointment_time'])) {
                            $appointmentTimeDisplay = htmlspecialchars(date('g:i A', strtotime($appt['appointment_time'])));
                        }
                    ?>
                    <tr class="<?php echo $row_class; ?>">
                        <td>
                            <span class="text-muted small">#<?php echo $appt['id']; ?></span>
                        </td>
                        <td>
                            <span class="badge <?php echo $status_badge_class; ?> mb-1"><?php echo htmlspecialchars($status); ?></span>
                            <div class="small text-muted mt-1" title="Booked At"><i class="bi bi-clock me-1"></i><?php echo $createdAtDisplay; ?></div>
                        </td>
                        <td>
                            <div class="fw-bold"><?php echo htmlspecialchars($appt['patient_name']); ?></div>
                            <div class="small text-muted"><i class="bi bi-envelope me-1"></i><?php echo htmlspecialchars($appt['patient_email']); ?></div>
                        </td>
                        <td>
                            <div class="fw-bold text-primary"><?php echo $service_display; ?></div>
                            <div class="small"><i class="bi bi-calendar-check me-1"></i><?php echo $appointmentDateDisplay; ?></div>
                            <div class="small"><i class="bi bi-clock me-1"></i><?php echo $appointmentTimeDisplay; ?></div>
                        </td>
                        <td>
                            <!-- Display the message portion, using a title attribute for full visibility on hover -->
                            <span title="<?php echo $message_display; ?>">
                                <?php 
                                    // Strip out any remaining separator lines from the message before display
                                    $clean_message = str_replace('---', '', $message_display);
                                    echo htmlspecialchars(substr($clean_message, 0, 70)); 
                                    if (strlen($clean_message) > 70) echo '...';
                                ?>
                            </span>
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Action
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item text-success" href="appointments_list.php?action=approve&id=<?php echo $appt['id']; ?>">Approve</a></li>
                                    <li><a class="dropdown-item text-warning" href="appointments_list.php?action=pending&id=<?php echo $appt['id']; ?>">Mark Pending</a></li>
                                    <li><a class="dropdown-item text-danger" href="appointments_list.php?action=reject&id=<?php echo $appt['id']; ?>">Reject</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger" href="appointments_list.php?action=cancel&id=<?php echo $appt['id']; ?>">Cancel</a></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php 
mysqli_close($link);
include 'cms_footer.php'; 
?>