<?php
/**
 * Admin Settings (Admin Only)
 */

require_once __DIR__ . '/admin-config.php';

// Check admin role
if (!hasAdminRole('Admin')) {
    header('Location: ' . ADMIN_BASE_URL . '/dashboard.php');
    exit();
}

$settings = [
    'site_title' => 'Karunesh Remedies',
    'site_email' => 'info@karuneshremedies.in',
    'site_phone' => '+91-XXX-XXX-XXXX',
    'maintenance_mode' => false,
    'backup_enabled' => true,
    'backup_frequency' => 'daily'
];

?>

<?php include __DIR__ . '/includes/admin-header.php'; ?>

<div class="flex">
    <!-- Sidebar -->
    <div class="w-64 bg-white border-r border-gray-200">
        <div class="p-6">
            <nav class="space-y-2">
                <a href="<?php echo ADMIN_BASE_URL; ?>/dashboard.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                    <span>📊 Dashboard</span>
                </a>
                <a href="<?php echo ADMIN_BASE_URL; ?>/pages.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                    <span>📄 Pages</span>
                </a>
                <a href="<?php echo ADMIN_BASE_URL; ?>/products.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                    <span>📦 Products</span>
                </a>
                <a href="<?php echo ADMIN_BASE_URL; ?>/contact-messages.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                    <span>✉️ Messages</span>
                </a>
                <a href="<?php echo ADMIN_BASE_URL; ?>/newsletter.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                    <span>📧 Newsletter</span>
                </a>
                <a href="<?php echo ADMIN_BASE_URL; ?>/blog.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                    <span>📝 Blog</span>
                </a>
                <?php if (hasAdminRole('Admin')): ?>
                    <a href="<?php echo ADMIN_BASE_URL; ?>/users.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                        <span>👥 Users</span>
                    </a>
                    <a href="<?php echo ADMIN_BASE_URL; ?>/settings.php" class="block px-4 py-2 bg-blue-600 text-white rounded-lg font-medium">
                        <span>⚙️ Settings</span>
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="flex-1">
        <?php include __DIR__ . '/includes/admin-nav.php'; ?>
        
        <div class="p-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-8">Settings</h1>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- General Settings -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">General Settings</h2>
                    
                    <form method="POST" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Site Title</label>
                            <input type="text" value="<?php echo esc($settings['site_title']); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Site Email</label>
                            <input type="email" value="<?php echo esc($settings['site_email']); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Site Phone</label>
                            <input type="text" value="<?php echo esc($settings['site_phone']); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        </div>
                        
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium mt-4">
                            Save Changes
                        </button>
                    </form>
                </div>
                
                <!-- System Settings -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">System Settings</h2>
                    
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <input type="checkbox" id="maintenance" <?php echo $settings['maintenance_mode'] ? 'checked' : ''; ?> class="h-4 w-4 text-blue-600">
                            <label for="maintenance" class="ml-3 text-gray-700">Enable Maintenance Mode</label>
                        </div>
                        
                        <div class="flex items-center">
                            <input type="checkbox" id="backup" <?php echo $settings['backup_enabled'] ? 'checked' : ''; ?> class="h-4 w-4 text-blue-600">
                            <label for="backup" class="ml-3 text-gray-700">Enable Automatic Backups</label>
                        </div>
                        
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Backup Frequency</label>
                            <select class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                <option value="hourly">Hourly</option>
                                <option value="daily" selected>Daily</option>
                                <option value="weekly">Weekly</option>
                            </select>
                        </div>
                        
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium mt-4">
                            Save Changes
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Danger Zone -->
            <div class="bg-red-50 border-l-4 border-red-600 rounded-lg p-6 mt-8">
                <h2 class="text-xl font-bold text-red-800 mb-4">Danger Zone</h2>
                <p class="text-gray-700 mb-4">These actions are irreversible. Please proceed with caution.</p>
                <div class="space-y-2">
                    <button class="block w-full text-left px-4 py-2 bg-red-100 hover:bg-red-200 text-red-800 rounded font-medium">
                        Clear Cache
                    </button>
                    <button class="block w-full text-left px-4 py-2 bg-red-100 hover:bg-red-200 text-red-800 rounded font-medium">
                        Reset All Settings
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
