<?php
/**
 * Admin Contact Messages Management
 */

require_once __DIR__ . '/admin-config.php';

$messages = getRecentMessages(50);
$csrf_token = generateAdminCSRFToken();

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
                <a href="<?php echo ADMIN_BASE_URL; ?>/contact-messages.php" class="block px-4 py-2 bg-blue-600 text-white rounded-lg font-medium">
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
                    <a href="<?php echo ADMIN_BASE_URL; ?>/settings.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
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
            <h1 class="text-3xl font-bold text-gray-800 mb-8">Contact Messages</h1>
            
            <!-- Messages Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">From</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Subject</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Message</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Date</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Status</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $msg): ?>
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium text-gray-800"><?php echo esc($msg['name']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-600"><?php echo esc($msg['subject']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate"><?php echo esc($msg['message']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-600"><?php echo formatAdminDate($msg['date']); ?></td>
                                    <td class="px-6 py-4">
                                        <?php echo getStatusBadge($msg['read'] ? 'Published' : 'Draft'); ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm space-x-2">
                                        <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">View</a>
                                        <a href="#" class="text-red-600 hover:text-red-700 font-medium" onclick="return confirm('Delete this message?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
