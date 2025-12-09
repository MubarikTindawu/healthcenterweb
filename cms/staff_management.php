<?php
/**
 * staff_management.php
 * CMS module for managing staff accounts (CRUD operations for the 'users' table).
 * This page should ONLY be accessible by users with the 'Admin' role.
 */

session_start();
// Include the database config
require_once '../config/db_config.php'; 

// Include the header, which handles the basic login security check
include 'cms_header.php'; 

// --------------------------------------------------------------------------------
// CRITICAL AUTHORIZATION CHECK: Only allow 'Admin' role access
// --------------------------------------------------------------------------------
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    // Attempt to fetch role if not already in session (for robustness)
    $current_user_id = $_SESSION['id'] ?? null;
    $is_admin = false;
    if ($current_user_id) {
        $sql_role = "SELECT role FROM users WHERE id = ?";
        if ($stmt = mysqli_prepare($link, $sql_role)) {
            mysqli_stmt_bind_param($stmt, "i", $current_user_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            if ($row = mysqli_fetch_assoc($result)) {
                if ($row['role'] === 'Admin') {
                    $is_admin = true;
                    $_SESSION['role'] = 'Admin'; // Update session for future checks
                }
            }
            mysqli_stmt_close($stmt);
        }
    }
    
    if (!$is_admin) {
        // Not an admin: redirect or display an error
        echo '<div class="alert alert-danger mt-4" role="alert">
                <h4 class="alert-heading">Access Denied!</h4>
                <p>You do not have the required administrative permissions to view this page.</p>
                <hr>
                <p class="mb-0"><a href="dashboard.php" class="alert-link">Return to Dashboard</a></p>
              </div>';
        include 'cms_footer.php';
        exit;
    }
}

$status_message = '';
$current_user_id = $_SESSION['id'];

// --------------------------------------------------------------------------------
// 1. HANDLE ADD NEW USER (POST Request)
// --------------------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_user'])) {
    $new_username = trim($_POST['username']);
    $new_password = trim($_POST['password']);
    $new_email = trim($_POST['email']);
    $new_role = trim($_POST['role']);

    // Basic Validation
    if (empty($new_username) || empty($new_password) || empty($new_email) || empty($new_role)) {
        $status_message = '<div class="alert alert-warning alert-dismissible fade show" role="alert">All fields are required.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    } else {
        // Securely hash the password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        // Prepare SQL insert statement
        $sql_insert = "INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)";
        
        if ($stmt = mysqli_prepare($link, $sql_insert)) {
            mysqli_stmt_bind_param($stmt, "ssss", $new_username, $hashed_password, $new_email, $new_role);
            
            if (mysqli_stmt_execute($stmt)) {
                $status_message = '<div class="alert alert-success alert-dismissible fade show" role="alert">New user <strong>' . htmlspecialchars($new_username) . '</strong> created successfully!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            } else {
                // Check for duplicate entry error (e.g., duplicate username)
                if (mysqli_errno($link) == 1062) {
                    $status_message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error: Username already exists.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
                } else {
                    $status_message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error creating user: ' . mysqli_error($link) . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
                }
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// --------------------------------------------------------------------------------
// 2. HANDLE DELETE USER (GET Request)
// --------------------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $user_to_delete_id = (int)$_GET['id'];
    
    // CRITICAL: Prevent deleting the currently logged-in Admin account
    if ($user_to_delete_id === $current_user_id) {
        $status_message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">You cannot delete your own active Admin account.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    } else {
        $sql_delete = "DELETE FROM users WHERE id = ?";
        if ($stmt = mysqli_prepare($link, $sql_delete)) {
            mysqli_stmt_bind_param($stmt, "i", $user_to_delete_id);
            if (mysqli_stmt_execute($stmt)) {
                $status_message = '<div class="alert alert-success alert-dismissible fade show" role="alert">User ID ' . $user_to_delete_id . ' deleted successfully.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            } else {
                $status_message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error deleting user: ' . mysqli_error($link) . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            }
            mysqli_stmt_close($stmt);
        }
    }
}


// --------------------------------------------------------------------------------
// 3. FETCH ALL USERS
// --------------------------------------------------------------------------------
$users = [];
$sql_select = "SELECT id, username, email, role, created_at FROM users ORDER BY role DESC, username ASC";
$result = mysqli_query($link, $sql_select);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    mysqli_free_result($result);
} else {
    $status_message .= '<div class="alert alert-danger">Database Error: Could not retrieve user list. ' . mysqli_error($link) . '</div>';
}

?>

<div class="container-fluid">
    <?php echo $status_message; // Display status messages here ?>
    
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h2 class="text-primary"><i class="bi bi-people-fill me-2"></i>Staff Account Management</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="bi bi-person-plus-fill me-2"></i> Add New Staff
        </button>
    </div>

    <!-- Staff List Table -->
    <div class="table-responsive shadow-sm rounded bg-white p-3">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th style="width: 5%;">ID</th>
                    <th style="width: 20%;">Username</th>
                    <th style="width: 30%;">Email</th>
                    <th style="width: 15%;">Role</th>
                    <th style="width: 20%;">Created Date</th>
                    <th style="width: 10%;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): 
                    $is_current_user = ($user['id'] == $current_user_id);
                    $role_badge = match ($user['role']) {
                        'Admin' => 'bg-danger',
                        'Doctor' => 'bg-info',
                        default => 'bg-secondary',
                    };
                ?>
                <tr class="<?php echo $is_current_user ? 'table-warning fw-bold' : ''; ?>">
                    <td><?php echo htmlspecialchars($user['id']); ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><span class="badge <?php echo $role_badge; ?>"><?php echo htmlspecialchars($user['role']); ?></span></td>
                    <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($user['created_at']))); ?></td>
                    <td>
                        <?php if ($is_current_user): ?>
                            <span class="text-muted small">You (Admin)</span>
                        <?php else: ?>
                            <!-- Delete button (opens modal for confirmation) -->
                            <button class="btn btn-sm btn-outline-danger" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteUserModal"
                                    data-user-id="<?php echo $user['id']; ?>"
                                    data-username="<?php echo htmlspecialchars($user['username']); ?>"
                                    title="Delete User">
                                <i class="bi bi-trash"></i>
                            </button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Modal for Adding New User -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="addUserModalLabel">Add New Staff Account</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="add_user" value="1">
                        
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="Doctor">Doctor</option>
                                <option value="Nurse">Nurse</option>
                                <option value="Admin">Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Create Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Modal for Deleting User Confirmation -->
    <div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteUserModalLabel"><i class="bi bi-exclamation-triangle-fill me-2"></i> Confirm Deletion</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete the user account for <strong id="delete-username-placeholder"></strong>? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <a id="confirmDeleteLink" href="#" class="btn btn-danger">Yes, Delete Account</a>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Custom JS for Delete Confirmation Modal -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var deleteUserModal = document.getElementById('deleteUserModal');
    deleteUserModal.addEventListener('show.bs.modal', function (event) {
        // Button that triggered the modal
        var button = event.relatedTarget;
        
        // Extract info from data-bs-* attributes
        var userId = button.getAttribute('data-user-id');
        var username = button.getAttribute('data-username');
        
        // Update the modal's content.
        var usernamePlaceholder = deleteUserModal.querySelector('#delete-username-placeholder');
        var confirmDeleteLink = deleteUserModal.querySelector('#confirmDeleteLink');
        
        usernamePlaceholder.textContent = username;
        // Set the href for the confirmation button
        confirmDeleteLink.href = 'staff_management.php?action=delete&id=' + userId;
    });
});
</script>

<?php 
mysqli_close($link);
include 'cms_footer.php'; 
?>