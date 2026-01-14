<?php
/**
 * Admin Navigation
 */

$current_page = basename($_SERVER['PHP_SELF'], '.php');
$user = getCurrentAdminUser();
?>

<nav class="bg-blue-900 text-white p-4 flex justify-between items-center">
    <div class="flex items-center space-x-8">
        <a href="<?php echo ADMIN_BASE_URL; ?>/dashboard.php" class="text-2xl font-bold">KR Admin</a>
        <div class="flex space-x-6">
            <a href="<?php echo ADMIN_BASE_URL; ?>/dashboard.php" 
               class="<?php echo $current_page === 'dashboard' ? 'border-b-2 border-white' : 'hover:text-blue-200'; ?> pb-2">
                Dashboard
            </a>
            <a href="<?php echo ADMIN_BASE_URL; ?>/pages.php" 
               class="<?php echo $current_page === 'pages' ? 'border-b-2 border-white' : 'hover:text-blue-200'; ?> pb-2">
                Pages
            </a>
            <a href="<?php echo ADMIN_BASE_URL; ?>/products.php" 
               class="<?php echo $current_page === 'products' ? 'border-b-2 border-white' : 'hover:text-blue-200'; ?> pb-2">
                Products
            </a>
            <a href="<?php echo ADMIN_BASE_URL; ?>/contact-messages.php" 
               class="<?php echo $current_page === 'contact-messages' ? 'border-b-2 border-white' : 'hover:text-blue-200'; ?> pb-2">
                Messages
            </a>
            <a href="<?php echo ADMIN_BASE_URL; ?>/blog.php" 
               class="<?php echo $current_page === 'blog' ? 'border-b-2 border-white' : 'hover:text-blue-200'; ?> pb-2">
                Blog
            </a>
            <a href="<?php echo ADMIN_BASE_URL; ?>/settings.php" 
               class="<?php echo $current_page === 'settings' ? 'border-b-2 border-white' : 'hover:text-blue-200'; ?> pb-2">
                Settings
            </a>
        </div>
    </div>
    
    <div class="flex items-center space-x-4">
        <span class="text-sm">Welcome, <strong><?php echo esc($user['username'] ?? 'User'); ?></strong></span>
        <a href="<?php echo ADMIN_BASE_URL; ?>/logout.php" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded">
            Logout
        </a>
    </div>
</nav>
