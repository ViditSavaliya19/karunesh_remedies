<?php
/**
 * Admin Users Management (Admin Only)
 */

require_once __DIR__ . '/admin-config.php';

// Check admin role
if (!hasAdminRole('Admin')) {
    header('Location: ' . ADMIN_BASE_URL . '/dashboard.php');
    exit();
}

$users = getAllAdminUsers();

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
                    <a href="<?php echo ADMIN_BASE_URL; ?>/users.php" class="block px-4 py-2 bg-blue-600 text-white rounded-lg font-medium">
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
                <h1 class="text-3xl font-bold text-gray-800">User Management</h1>
                <a href="<?php echo ADMIN_BASE_URL; ?>/users/new.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                    + New User
                </a>
            </div>
            
            <!-- Users Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Username</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Email</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Role</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Created</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium text-gray-800"><?php echo esc($user['username']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-600"><?php echo esc($user['email']); ?></td>
                                    <td class="px-6 py-4">
                                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                                            <?php echo esc($user['role']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600"><?php echo $user['created']; ?></td>
                                    <td class="px-6 py-4 text-sm space-x-2">
                                        <a href="<?php echo ADMIN_BASE_URL; ?>/users/edit.php?id=<?php echo $user['id']; ?>" class="text-blue-600 hover:text-blue-700 font-medium">Edit</a>
                                        <a href="#" class="text-red-600 hover:text-red-700 font-medium" onclick="return confirm('Delete this user?')">Delete</a>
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
