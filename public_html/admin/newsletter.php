<?php
/**
 * Admin Newsletter Management
 */

require_once __DIR__ . '/admin-config.php';

$stats = getDashboardStats();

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
                <a href="<?php echo ADMIN_BASE_URL; ?>/newsletter.php" class="block px-4 py-2 bg-blue-600 text-white rounded-lg font-medium">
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
            <h1 class="text-3xl font-bold text-gray-800 mb-8">Newsletter Management</h1>
            
            <!-- Stats -->
            <div class="grid grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-600">
                    <div class="text-3xl font-bold text-purple-600"><?php echo $stats['total_subscribers']; ?></div>
                    <p class="text-gray-600 text-sm mt-2">Total Subscribers</p>
                </div>
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-600">
                    <div class="text-3xl font-bold text-green-600">12</div>
                    <p class="text-gray-600 text-sm mt-2">Active Campaigns</p>
                </div>
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-orange-600">
                    <div class="text-3xl font-bold text-orange-600">34.5%</div>
                    <p class="text-gray-600 text-sm mt-2">Avg. Open Rate</p>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="flex gap-4 mb-8">
                <a href="<?php echo ADMIN_BASE_URL; ?>/newsletter/compose.php" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium">
                    Compose Newsletter
                </a>
                <a href="<?php echo ADMIN_BASE_URL; ?>/newsletter/subscribers.php" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium">
                    View Subscribers
                </a>
                <a href="<?php echo ADMIN_BASE_URL; ?>/newsletter/history.php" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium">
                    Campaign History
                </a>
            </div>
            
            <!-- Recent Campaigns -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="bg-gray-50 border-b border-gray-200 px-6 py-4">
                    <h2 class="text-xl font-bold text-gray-800">Recent Campaigns</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Subject</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Sent To</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Sent Date</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Open Rate</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-800">November Product Updates</td>
                                <td class="px-6 py-4 text-sm text-gray-600">150 subscribers</td>
                                <td class="px-6 py-4 text-sm text-gray-600">Nov 28, 2024</td>
                                <td class="px-6 py-4 text-sm text-gray-600">35.2%</td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <a href="#" class="text-blue-600 hover:text-blue-700">View</a>
                                </td>
                            </tr>
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-800">Quality Certifications Announcement</td>
                                <td class="px-6 py-4 text-sm text-gray-600">148 subscribers</td>
                                <td class="px-6 py-4 text-sm text-gray-600">Nov 15, 2024</td>
                                <td class="px-6 py-4 text-sm text-gray-600">38.1%</td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <a href="#" class="text-blue-600 hover:text-blue-700">View</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
