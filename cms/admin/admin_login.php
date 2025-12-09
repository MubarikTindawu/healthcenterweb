<?php
// Start the session at the very beginning of the script
session_start();

// Hardcoded credentials for demonstration purposes (replace with database lookup in production)
$valid_username = "admin";
$valid_password_hash = password_hash("secure_password_123", PASSWORD_DEFAULT); 

$message = "";

// 1. Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // 2. Validate credentials
    if ($username === $valid_username && password_verify($password, $valid_password_hash)) {
        
        // 3. Success: Set the session flag and redirect to the protected page
        $_SESSION['admin_logged_in'] = true;
        
        // Redirect to the protected page (admin_add.php)
        header("Location: admin_add.php");
        exit; // Stop further script execution
    } else {
        // 4. Failure: Set an error message
        $message = "Invalid username or password.";
    }
}

// 5. If the admin is already logged in, redirect them away from the login page
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin_add.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #eef2ff; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="bg-white p-10 rounded-xl shadow-2xl w-full max-w-sm">
        <h1 class="text-3xl font-extrabold text-indigo-700 mb-6 text-center">Admin Access</h1>

        <!-- Display error/status message -->
        <?php if ($message): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline"><?php echo htmlspecialchars($message); ?></span>
            </div>
        <?php endif; ?>

        <form action="admin_login.php" method="POST" class="space-y-6">
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <input type="text" id="username" name="username" required 
                       class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" id="password" name="password" required 
                       class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150">
            </div>

            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-md text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200 transform hover:scale-[1.01]">
                Log In
            </button>
        </form>
    </div>

</body>
</html>