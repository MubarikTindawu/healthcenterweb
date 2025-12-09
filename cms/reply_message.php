<?php
// reply_message.php - CMS module to compose a custom reply for a specific inquiry

// === PHPMailer Setup and File Check ===
$mailer_path = '../cms/phpmailer/';
$required_files = ['Exception.php', 'PHPMailer.php', 'SMTP.php'];

foreach ($required_files as $file) {
    if (!file_exists($mailer_path . $file)) {
        die("PHPMailer file missing. Check path: " . htmlspecialchars($mailer_path . $file));
    }
    require $mailer_path . $file;
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// === DATABASE & SESSION SETUP ===
session_start();
include '../config/db_config.php';

// CRITICAL SECURITY CHECK
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

// =======================================================
// GLOBAL CONFIGURATION (Moved outside function to resolve warning)
// --- START: SMTP CONFIGURATION - YOU MUST UPDATE THESE! ---
// =======================================================
$SMTP_HOST = 'smtp.gmail.com';     
$SMTP_USER = 'yahayamubariktindawu092@gmail.com'; 
$SMTP_PASS = 'qqxn jjtg woir rubv'; 
$SMTP_PORT = 587;                  
$CLINIC_NAME = "Health Center Web"; // *** THIS IS NOW GLOBAL ***
$CLINIC_EMAIL = $SMTP_USER; 
// =======================================================

$status_message = '';
$inquiry_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$inquiry_data = null;


// =======================================================
// FUNCTION: SEND CUSTOM EMAIL using PHPMailer (SMTP)
// =======================================================
function send_custom_email($recipient_email, $sender_name, $subject, $body) {
    
    // We access the global configuration variables here
    global $SMTP_HOST, $SMTP_USER, $SMTP_PASS, $SMTP_PORT, $CLINIC_NAME, $CLINIC_EMAIL;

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
        $mail->isHTML(false); // Plain text is usually best for system replies
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true; 
        
    } catch (Exception $e) {
        error_log("PHPMailer Error for Custom Reply: " . $mail->ErrorInfo);
        return false; 
    }
}


// -------------------------------------------------------
// 1. FETCH INQUIRY DATA
// -------------------------------------------------------
if ($inquiry_id > 0) {
    $sql_fetch = "SELECT * FROM inquiries WHERE id = ?";
    if ($stmt_fetch = mysqli_prepare($link, $sql_fetch)) {
        mysqli_stmt_bind_param($stmt_fetch, "i", $inquiry_id);
        if (mysqli_stmt_execute($stmt_fetch)) {
            $result_fetch = mysqli_stmt_get_result($stmt_fetch);
            $inquiry_data = mysqli_fetch_assoc($result_fetch);
        }
        mysqli_stmt_close($stmt_fetch);
    }
    
    if (!$inquiry_data) {
        $status_message = '<div class="alert alert-danger">Inquiry not found or invalid ID.</div>';
        $inquiry_id = 0; // Prevent form display
    }
} else {
    $status_message = '<div class="alert alert-danger">Invalid inquiry ID provided.</div>';
}


// -------------------------------------------------------
// 2. HANDLE FORM SUBMISSION (SEND EMAIL)
// -------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && $inquiry_data) {
    
    // Use FILTER_SANITIZE_STRING (or appropriate filters) for security
    $subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_STRING);
    $body = filter_input(INPUT_POST, 'body', FILTER_SANITIZE_STRING);
    
    // Basic validation
    if (empty($subject) || empty($body)) {
        $status_message = '<div class="alert alert-warning">Subject and message body cannot be empty.</div>';
    } else {
        
        $recipient_email = $inquiry_data['sender_email'];
        $sender_name = $inquiry_data['sender_name'];
        
        // Try to send the custom email
        $email_sent = send_custom_email($recipient_email, $sender_name, $subject, $body);

        if ($email_sent) {
            // Mark as read in the database
            $sql_update = "UPDATE inquiries SET is_read = 1 WHERE id = ?";
            if ($stmt_update = mysqli_prepare($link, $sql_update)) {
                mysqli_stmt_bind_param($stmt_update, "i", $inquiry_id);
                mysqli_stmt_execute($stmt_update);
                mysqli_stmt_close($stmt_update);
            }
            
            $success_msg = 'Custom reply sent successfully to ' . htmlspecialchars($recipient_email) . '. Inquiry marked as replied.';
            // Redirect back to the main list with success message
            header("location: inquiries.php?status=success&message=" . urlencode($success_msg));
            exit;
            
        } else {
            $status_message = '<div class="alert alert-danger">Error: Email failed to send. Check PHPMailer configuration and XAMPP error logs for details.</div>';
        }
    }
}

// -------------------------------------------------------
// INCLUDE HEADER & RENDER FORM
// -------------------------------------------------------
include 'cms_header.php'; 
?>

<div class="container-fluid">
    <?php echo $status_message; // Display status messages here ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary"><i class="bi bi-chat-text me-2"></i>Custom Reply for Inquiry #<?php echo $inquiry_id; ?></h2>
        <a href="inquiries.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Inbox</a>
    </div>

    <?php if ($inquiry_data): ?>

        <!-- Context Card: Original Inquiry -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light fw-bold">
                <i class="bi bi-info-circle me-1"></i> Original Inquiry Details
            </div>
            <div class="card-body">
                <p><strong>From:</strong> <?php echo htmlspecialchars($inquiry_data['sender_name']); ?> &lt;<?php echo htmlspecialchars($inquiry_data['sender_email']); ?>&gt;</p>
                <p><strong>Received:</strong> <?php echo htmlspecialchars(date('M j, Y, g:i A', strtotime($inquiry_data['received_at']))); ?></p>
                <hr>
                <p class="mb-0"><strong>Message:</strong></p>
                <div class="p-3 bg-light rounded small border">
                    <?php echo nl2br(htmlspecialchars($inquiry_data['message'])); ?>
                </div>
            </div>
        </div>

        <!-- Reply Form -->
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white fw-bold">
                Compose Custom Email Reply
            </div>
            <div class="card-body">
                <form action="reply_message.php?id=<?php echo $inquiry_id; ?>" method="POST">
                    
                    <div class="mb-3">
                        <label for="recipientEmail" class="form-label">To:</label>
                        <input type="email" class="form-control" id="recipientEmail" value="<?php echo htmlspecialchars($inquiry_data['sender_email']); ?>" disabled>
                    </div>
                    
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject:</label>
                        <input type="text" class="form-control" id="subject" name="subject" required 
                               value="<?php echo htmlspecialchars('Re: Your Inquiry to ' . $CLINIC_NAME); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="body" class="form-label">Message Body:</label>
                        <textarea class="form-control" id="body" name="body" rows="10" required 
                                  placeholder="Enter your detailed response here. Explain the information they requested or provide alternative steps..."><?php 
                                  // Pre-populate a simple salutation and closing
                                  echo "Dear " . htmlspecialchars($inquiry_data['sender_name']) . ",\n\n";
                                  echo "Regarding your message received on " . htmlspecialchars(date('M j, Y', strtotime($inquiry_data['received_at']))) . ":\n\n";
                                  echo "...\n\n"; // Placeholder for the actual content
                                  echo "Sincerely,\n" . $CLINIC_NAME . " Administration";
                                  ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-success btn-lg w-100 mt-3">
                        <i class="bi bi-send-fill me-2"></i> Send Custom Reply & Mark as Replied
                    </button>
                </form>
            </div>
        </div>

    <?php endif; ?>
</div>

<?php 
mysqli_close($link);
include 'cms_footer.php'; 
?>