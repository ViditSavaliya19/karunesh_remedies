<?php
/**
 * Admin Functions & Utilities
 */

/**
 * Get dashboard statistics
 */
function getDashboardStats() {
    return [
        'total_pages' => 9,
        'total_products' => 5,
        'total_subscribers' => 150,
        'recent_messages' => 3,
        'total_blog_posts' => 6
    ];
}

/**
 * Get recent contact messages
 */
function getRecentMessages($limit = 5) {
    return [
        [
            'id' => 1,
            'name' => 'John Smith',
            'email' => 'john@example.com',
            'subject' => 'Request Quote',
            'message' => 'Interested in bulk drug supply...',
            'date' => '2024-12-25 10:30',
            'read' => false
        ],
        [
            'id' => 2,
            'name' => 'Sarah Johnson',
            'email' => 'sarah@pharma.com',
            'subject' => 'API Manufacturing',
            'message' => 'Need custom API synthesis...',
            'date' => '2024-12-24 15:45',
            'read' => false
        ],
        [
            'id' => 3,
            'name' => 'Mike Chen',
            'email' => 'mike@company.com',
            'subject' => 'Partnership Inquiry',
            'message' => 'Exploring partnership opportunities...',
            'date' => '2024-12-23 09:20',
            'read' => true
        ]
    ];
}

/**
 * Get all pages
 */
function getAllPages() {
    return [
        ['id' => 1, 'title' => 'Home', 'slug' => 'home', 'status' => 'Published', 'author' => 'Admin', 'date' => '2024-12-01'],
        ['id' => 2, 'title' => 'About Us', 'slug' => 'about-us', 'status' => 'Published', 'author' => 'Admin', 'date' => '2024-12-02'],
        ['id' => 3, 'title' => 'Services', 'slug' => 'services', 'status' => 'Published', 'author' => 'Admin', 'date' => '2024-12-03'],
        ['id' => 4, 'title' => 'Products', 'slug' => 'products', 'status' => 'Published', 'author' => 'Admin', 'date' => '2024-12-04'],
        ['id' => 5, 'title' => 'Quality Control', 'slug' => 'quality-control', 'status' => 'Published', 'author' => 'Admin', 'date' => '2024-12-05'],
    ];
}

/**
 * Get all products
 */
function getAllProducts() {
    return [
        ['id' => 1, 'name' => 'Paracetamol', 'category' => 'Bulk Drugs', 'status' => 'Active', 'purity' => '99.8%', 'date' => '2024-12-01'],
        ['id' => 2, 'name' => 'Ibuprofen', 'category' => 'Bulk Drugs', 'status' => 'Active', 'purity' => '99.5%', 'date' => '2024-12-02'],
        ['id' => 3, 'name' => 'Metformin HCl', 'category' => 'APIs', 'status' => 'Active', 'purity' => '99.7%', 'date' => '2024-12-03'],
        ['id' => 4, 'name' => 'Aspirin', 'category' => 'Bulk Drugs', 'status' => 'Active', 'purity' => '99.9%', 'date' => '2024-12-04'],
        ['id' => 5, 'name' => 'Atorvastatin Calcium', 'category' => 'APIs', 'status' => 'Active', 'purity' => '99.2%', 'date' => '2024-12-05'],
    ];
}

/**
 * Get blog posts
 */
function getAllBlogPosts() {
    return [
        ['id' => 1, 'title' => 'The Future of Pharmaceutical Manufacturing', 'author' => 'Admin', 'status' => 'Published', 'date' => '2024-12-15'],
        ['id' => 2, 'title' => 'ISO Compliance Excellence', 'author' => 'Admin', 'status' => 'Published', 'date' => '2024-12-10'],
        ['id' => 3, 'title' => 'API Innovation & Development', 'author' => 'Admin', 'status' => 'Draft', 'date' => '2024-12-20'],
    ];
}

/**
 * Format date
 */
function formatAdminDate($date) {
    return date('M d, Y h:i A', strtotime($date));
}

/**
 * Get status badge HTML
 */
function getStatusBadge($status) {
    $colors = [
        'Published' => 'bg-green-100 text-green-800',
        'Draft' => 'bg-yellow-100 text-yellow-800',
        'Active' => 'bg-green-100 text-green-800',
        'Inactive' => 'bg-gray-100 text-gray-800',
    ];
    $class = $colors[$status] ?? 'bg-gray-100 text-gray-800';
    return "<span class='$class px-3 py-1 rounded-full text-sm font-medium'>$status</span>";
}

?>
