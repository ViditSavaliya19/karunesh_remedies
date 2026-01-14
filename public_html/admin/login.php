<?php
/**
 * Admin Login Page
 */

require_once __DIR__ . '/includes/auth.php';

// If already logged in, redirect to dashboard
if (isAdminLoggedIn()) {
    header('Location: ' . ADMIN_BASE_URL . '/dashboard.php');
    exit();
}

$error = '';
$csrf_token = generateAdminCSRFToken();

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !verifyAdminCSRFToken($_POST['csrf_token'])) {
        $error = 'Security token validation failed. Please try again.';
    } else {
        $username = sanitizeAdmin($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($username) || empty($password)) {
            $error = 'Please enter both username and password.';
            logAdminLogin($username, false);
        } else {
            $user = getAdminUser($username);
            
            if ($user && verifyAdminPassword($password, $user['password'])) {
                // Set session
                $_SESSION['admin_user_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_role'] = $user['role'];
                $_SESSION['admin_email'] = $user['email'];
                
                logAdminActivity('LOGIN', 'User logged in');
                logAdminLogin($username, true);
                
                header('Location: ' . ADMIN_BASE_URL . '/dashboard.php');
                exit();
            } else {
                $error = 'Invalid username or password.';
                logAdminLogin($username, false);
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Karunesh Remedies - Admin Login">
    <meta name="robots" content="noindex, nofollow">
    
    <title>Admin Login - Karunesh Remedies</title>
    
    <!-- Tailwind CSS -->
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Inter', system-ui, sans-serif;
        }
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-lg shadow-2xl p-8">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-blue-900">KR Admin</h1>
                <p class="text-gray-600 mt-2">Karunesh Remedies Administration</p>
            </div>
            
            <?php if (!empty($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <?php echo esc($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="space-y-6">
                <input type="hidden" name="csrf_token" value="<?php echo esc($csrf_token); ?>">
                
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                        Username
                    </label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        required 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Enter your username"
                        autocomplete="username"
                    >
                </div>
                
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Password
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                    >
                </div>
                
                <button 
                    type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded-lg transition duration-200"
                >
                    Sign In
                </button>
            </form>
            
            <div class="mt-6 p-4 bg-blue-50 rounded-lg text-sm text-gray-600">
                <p><strong>Demo Credentials:</strong></p>
                <p>Username: <code class="text-blue-600">admin</code></p>
                <p>Password: <code class="text-blue-600">admin123</code></p>
            </div>
        </div>
        
        <div class="text-center mt-8 text-white text-sm">
            <p>&copy; 2024 Karunesh Remedies. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
