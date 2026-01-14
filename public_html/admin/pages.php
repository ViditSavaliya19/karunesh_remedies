<?php
/**
 * Admin Pages Management
 */

require_once __DIR__ . '/admin-config.php';

$pages = getAllPages();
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
                <a href="<?php echo ADMIN_BASE_URL; ?>/pages.php" class="block px-4 py-2 bg-blue-600 text-white rounded-lg font-medium">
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
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Pages Management</h1>
                <a href="<?php echo ADMIN_BASE_URL; ?>/pages/new.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                    + New Page
                </a>
            </div>
            
            <!-- Pages Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Title</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Slug</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Author</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Published Date</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Status</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pages as $page): ?>
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium text-gray-800"><?php echo esc($page['title']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-600"><?php echo esc($page['slug']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-600"><?php echo esc($page['author']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-600"><?php echo formatAdminDate($page['date']); ?></td>
                                    <td class="px-6 py-4">
                                        <?php echo getStatusBadge($page['status']); ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm space-x-2">
                                        <a href="<?php echo ADMIN_BASE_URL; ?>/pages/edit.php?id=<?php echo $page['id']; ?>" class="text-blue-600 hover:text-blue-700 font-medium">Edit</a>
                                        <a href="#" class="text-red-600 hover:text-red-700 font-medium" onclick="return confirm('Delete this page?')">Delete</a>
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
