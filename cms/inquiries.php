<?php
// inquiries.php - CMS module to view contact form submissions and reply

// === PHPMailer Setup and File Check ===
// Requires PHPMailer files to be in the ../vendor/PHPMailer/src/ directory
$mailer_path = '../cms/phpmailer/';
$required_files = ['Exception.php', 'PHPMailer.php', 'SMTP.php'];

foreach ($required_files as $file) {
    if (!file_exists($mailer_path . $file)) {
        die("
            <div style='padding: 20px; background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; margin: 15px; border-radius: 5px;'>
                <h3>PHPMailer File Missing Error</h3>
                <p>The required PHPMailer file <strong>" . htmlspecialchars($mailer_path . $file) . "</strong> could not be found.</p>
                <p><strong>Action:</strong> Please ensure you have downloaded and placed the PHPMailer source in <code>vendor/PHPMailer/src/</code> relative to the <code>cms/</code> folder.</p>
            </div>
        ");
    }
    require $mailer_path . $file;
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// === DATABASE & SESSION SETUP ===
session_start();
include '../config/db_config.php';

// CRITICAL SECURITY CHECK: Check if the user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

$status_message = '';

// =======================================================
// FUNCTION: SEND EMAIL INVITE TO BOOK APPOINTMENT (Quick Reply)
// =======================================================
function send_booking_invite_email($recipient_email, $sender_name, $original_message) {
    
    // --- START: SMTP CONFIGURATION - YOU MUST UPDATE THESE! ---
    // Use the credentials provided by your hosting company or a service like SendGrid, Mailgun, etc.
    $SMTP_HOST = 'smtp.gmail.com';     
    $SMTP_USER = 'yahayamubariktindawu092@gmail.com'; 
    $SMTP_PASS = 'qqxn jjtg woir rubv'; 
    $SMTP_PORT = 587;                  
    $CLINIC_NAME = "Kpalbe Health Center Web";
    $CLINIC_EMAIL = $SMTP_USER; 
    $APPOINTMENT_LINK = "https://yourwebsite.com/book-appointment.php"; // *** UPDATE THIS LINK ***
    // --- END: SMTP CONFIGURATION ---

    $mail = new PHPMailer(true); 

    try {
        // Server settings
        $mail->isSMTP();                                           
        $mail->Host       = $SMTP_HOST;                     
        $mail->SMTPAuth   = true;                                   
        $mail->Username   = $SMTP_USER;                     
        $mail->Password   = $SMTP_PASS;                              
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
        $mail->Port       = $SMTP_PORT;                                    
        $mail->CharSet    = 'UTF-8';
        $mail->SMTPDebug  = 0; // Set to 2 for debugging, 0 for production

        // Recipients
        $mail->setFrom($CLINIC_EMAIL, $CLINIC_NAME . ' Administration');
        $mail->addAddress($recipient_email, $sender_name);

        // Content
        $mail->isHTML(false); 
        $mail->Subject = "Invitation to Book Your Appointment with {$CLINIC_NAME}";
        
        $message = "Dear {$sender_name},\n\n";
        $message .= "Thank you for reaching out to us. We have received your message:\n";
        $message .= "--- Original Inquiry ---\n";
        $message .= substr($original_message, 0, 300) . (strlen($original_message) > 300 ? '...' : '') . "\n";
        $message .= "----------------------\n\n";
        
        $message .= "To serve you best, please use our online booking system to schedule a specific date and time for your consultation or service.\n\n";
        
        $message .= "Click here to book your appointment:\n";
        $message .= $APPOINTMENT_LINK . "\n\n";
        
        $message .= "We look forward to assisting you.\n";
        $message .= "Sincerely,\n";
        $message .= "The {$CLINIC_NAME} Administration\n";

        $mail->Body = $message;

        $mail->send();
        return true; 
        
    } catch (Exception $e) {
        error_log("PHPMailer Error for Inquiry Reply: " . $mail->ErrorInfo);
        return false; 
    }
}


// -------------------------------------------------------
// FUNCTIONALITY: Handle QUICK INVITE action
// -------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['action']) && $_GET['action'] == 'send_reply' && isset($_GET['id'])) {
    
    $inquiry_id = (int)$_GET['id'];
    $reply_message = '';

    // Step 1: Retrieve inquiry details
    $inquiry_data = null;
    $sql_fetch = "SELECT sender_name, sender_email, message FROM inquiries WHERE id = ?";
    if ($stmt_fetch = mysqli_prepare($link, $sql_fetch)) {
        mysqli_stmt_bind_param($stmt_fetch, "i", $inquiry_id);
        if (mysqli_stmt_execute($stmt_fetch)) {
            $result_fetch = mysqli_stmt_get_result($stmt_fetch);
            $inquiry_data = mysqli_fetch_assoc($result_fetch);
        }
        mysqli_stmt_close($stmt_fetch);
    }

    if ($inquiry_data) {
        // Step 2: Send the booking invite email
        $email_sent = send_booking_invite_email(
            $inquiry_data['sender_email'], 
            $inquiry_data['sender_name'], 
            $inquiry_data['message']
        );

        if ($email_sent) {
            // Step 3: Mark as read
            $sql_update = "UPDATE inquiries SET is_read = 1 WHERE id = ?";
            if ($stmt_update = mysqli_prepare($link, $sql_update)) {
                mysqli_stmt_bind_param($stmt_update, "i", $inquiry_id);
                mysqli_stmt_execute($stmt_update);
                mysqli_stmt_close($stmt_update);
            }

            $reply_message = 'Quick Booking Invitation sent successfully to ' . htmlspecialchars($inquiry_data['sender_email']) . '. Inquiry marked as replied.';
            header("location: inquiries.php?status=success&message=" . urlencode($reply_message));
            exit;

        } else {
            $reply_message = 'Error sending Quick Booking Invitation email. Inquiry status NOT changed. Check PHPMailer configuration and XAMPP error logs.';
            header("location: inquiries.php?status=fail&message=" . urlencode($reply_message));
            exit;
        }

    } else {
        $status_message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error: Could not retrieve inquiry details. <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    }
}

// Check for status messages after successful redirect
if (isset($_GET['status']) && isset($_GET['message'])) {
    $alert_class = ($_GET['status'] == 'success') ? 'alert-success' : 'alert-danger';
    $status_message = '<div class="alert ' . $alert_class . ' alert-dismissible fade show" role="alert">' . htmlspecialchars($_GET['message']) . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
}


// -------------------------------------------------------
// FETCH ALL INQUIRIES
// -------------------------------------------------------
$inquiries = [];
// Select all columns, ordered by unread (0) first, then by date descending
$sql_select = "SELECT * FROM inquiries ORDER BY is_read ASC, received_at DESC";

$result = mysqli_query($link, $sql_select);

if ($result) {
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $inquiries[] = $row;
        }
        mysqli_free_result($result);
    }
} else {
    // CRITICAL: Handle the database error
    $status_message .= '<div class="alert alert-danger">Database Error: Could not retrieve inquiries. ' . mysqli_error($link) . '</div>';
}

// -------------------------------------------------------
// INCLUDE HEADER 
// -------------------------------------------------------
include 'cms_header.php'; 
?>

<div class="container-fluid">
    <?php echo $status_message; // Display status messages here ?>
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary"><i class="bi bi-envelope-fill me-2"></i>Public Inquiries Inbox</h2>
    </div>

    <?php if (empty($inquiries)): ?>
        <div class="alert alert-info text-center" role="alert">
            No public inquiries have been submitted yet.
        </div>
    <?php else: ?>
        <div class="table-responsive shadow-sm rounded bg-white p-3">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 10%;">Status</th>
                        <th style="width: 20%;">Sender</th>
                        <th style="width: 20%;">Email</th>
                        <th style="width: 35%;">Message Snippet</th>
                        <th style="width: 10%;">Date</th>
                        <th style="width: 5%;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inquiries as $inquiry): 
                        $is_read = $inquiry['is_read'];
                        $row_class = $is_read ? 'table-light' : 'fw-bold'; 
                        $read_status_badge = $is_read 
                            ? '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Replied</span>'
                            : '<span class="badge bg-danger"><i class="bi bi-dot me-1"></i> New Inquiry</span>';
                    ?>
                    <tr class="<?php echo $row_class; ?>">
                        <td>
                            <?php echo $read_status_badge; ?>
                        </td>
                        <td><?php echo htmlspecialchars($inquiry['sender_name']); ?></td>
                        <td><?php echo htmlspecialchars($inquiry['sender_email']); ?></td>
                        <td>
                            <!-- Tooltip shows the full message -->
                            <span title="<?php echo htmlspecialchars($inquiry['message']); ?>">
                                <?php echo htmlspecialchars(substr($inquiry['message'], 0, 70)); ?>...
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars(date('M j, Y', strtotime($inquiry['received_at']))); ?></td>
                        <td>
                            <?php if (!$is_read): ?>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Reply
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <!-- Option 1: Quick Invite to Book (Uses existing PHP logic) -->
                                            <a class="dropdown-item text-primary" 
                                               href="inquiries.php?action=send_reply&id=<?php echo $inquiry['id']; ?>"
                                               onclick="return confirm('Send standard Booking Invitation to <?php echo htmlspecialchars($inquiry['sender_email']); ?>?');">
                                                <i class="bi bi-calendar-plus me-1"></i> Quick Invite to Book
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <!-- Option 2: Write Custom Reply (Navigates to new file) -->
                                            <a class="dropdown-item text-secondary" 
                                               href="reply_message.php?id=<?php echo $inquiry['id']; ?>">
                                                <i class="bi bi-chat-text me-1"></i> Write Custom Reply
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            <?php else: ?>
                                <span class="text-success small">Replied</span>
                            <?php endif; ?>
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