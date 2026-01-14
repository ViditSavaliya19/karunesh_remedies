<?php
/**
 * Admin Dashboard
 */

require_once __DIR__ . '/admin-config.php';

$stats = getDashboardStats();
$recent_messages = getRecentMessages(3);
$csrf_token = generateAdminCSRFToken();

?>

<?php include __DIR__ . '/includes/admin-header.php'; ?>

<div class="flex">
    <!-- Sidebar -->
    <div class="w-64 bg-white border-r border-gray-200">
        <div class="p-6">
            <nav class="space-y-2">
                <a href="<?php echo ADMIN_BASE_URL; ?>/dashboard.php" class="block px-4 py-2 bg-blue-600 text-white rounded-lg font-medium">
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
            <h1 class="text-3xl font-bold text-gray-800 mb-8">Dashboard</h1>
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-600">
                    <div class="flex items-center">
                        <div class="text-3xl font-bold text-blue-600"><?php echo $stats['total_pages']; ?></div>
                        <div class="ml-4">
                            <p class="text-gray-600 text-sm">Total Pages</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-600">
                    <div class="flex items-center">
                        <div class="text-3xl font-bold text-green-600"><?php echo $stats['total_products']; ?></div>
                        <div class="ml-4">
                            <p class="text-gray-600 text-sm">Products</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-600">
                    <div class="flex items-center">
                        <div class="text-3xl font-bold text-purple-600"><?php echo $stats['total_subscribers']; ?></div>
                        <div class="ml-4">
                            <p class="text-gray-600 text-sm">Subscribers</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-orange-600">
                    <div class="flex items-center">
                        <div class="text-3xl font-bold text-orange-600"><?php echo $stats['recent_messages']; ?></div>
                        <div class="ml-4">
                            <p class="text-gray-600 text-sm">New Messages</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-600">
                    <div class="flex items-center">
                        <div class="text-3xl font-bold text-red-600"><?php echo $stats['total_blog_posts']; ?></div>
                        <div class="ml-4">
                            <p class="text-gray-600 text-sm">Blog Posts</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Messages -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="bg-gray-50 border-b border-gray-200 px-6 py-4 flex justify-between items-center">
                    <h2 class="text-xl font-bold text-gray-800">Recent Contact Messages</h2>
                    <a href="<?php echo ADMIN_BASE_URL; ?>/contact-messages.php" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                        View All →
                    </a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Name</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Subject</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Date</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Status</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_messages as $msg): ?>
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm text-gray-800"><?php echo esc($msg['name']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-800"><?php echo esc($msg['subject']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-600"><?php echo formatAdminDate($msg['date']); ?></td>
                                    <td class="px-6 py-4">
                                        <?php 
                                        $status = $msg['read'] ? 'Read' : 'Unread';
                                        echo getStatusBadge($status === 'Unread' ? 'Draft' : 'Published');
                                        ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">View</a>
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
