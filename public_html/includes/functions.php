<?php
/**
 * Karunesh Remedies - Helper Functions
 * Global utility functions for the website
 */

// Set base URL
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? 'https://' : 'http://';
$base_path = dirname($_SERVER['SCRIPT_NAME']); // Get the directory path
$base_path = ($base_path === '/' || $base_path === '\\') ? '' : $base_path;
define('BASE_URL', $protocol . $_SERVER['HTTP_HOST'] . $base_path);
define('ASSETS_URL', BASE_URL . '/assets');

/**
 * Safely output variables
 */
function esc($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect function
 */
function redirect($path) {
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit();
}

/**
 * Get current page name from URL path or query parameter
 */
function getCurrentPage() {
    // Check if page is passed via query parameter (for backward compatibility)
    if (isset($_GET['page'])) {
        return sanitize($_GET['page']);
    }
    
    // Extract page from URL path
    $request_uri = $_SERVER['REQUEST_URI'];
    $base_path = dirname($_SERVER['SCRIPT_NAME']);
    $base_path = ($base_path === '/' || $base_path === '\\') ? '' : $base_path;
    
    // Remove base path from request URI
    if ($base_path && strpos($request_uri, $base_path) === 0) {
        $request_uri = substr($request_uri, strlen($base_path));
    }
    
    // Remove leading slash and query string
    $request_uri = ltrim($request_uri, '/');
    $request_uri = strtok($request_uri, '?');
    
    // Remove trailing slash
    $request_uri = rtrim($request_uri, '/');
    
    // Handle product page with slug
    if (strpos($request_uri, 'product/') === 0) {
        $_GET['slug'] = sanitize(substr($request_uri, 8)); // Get slug after 'product/'
        return 'product';
    }
    
    // Return page or home as default
    return !empty($request_uri) ? sanitize($request_uri) : 'home';
}

/**
 * Sanitize input
 */
function sanitize($input) {
    return trim(htmlspecialchars($input, ENT_QUOTES, 'UTF-8'));
}

/**
 * Get page title based on current page
 */
function getPageTitle($page = 'home') {
    if ($page === 'product' && !empty($_GET['slug'])) {
        $productName = getProductNameFromSlug($_GET['slug']);
        return $productName . ' - Products | Karunesh Remedies';
    }

    $titles = [
        'home' => 'Karunesh Remedies - Premium Pharmaceutical Solutions',
        'about-us' => 'About Us - Karunesh Remedies',
        'services' => 'Our Services - Karunesh Remedies',
        'products' => 'Products - Karunesh Remedies',
        'manufacturing' => 'Manufacturing - Karunesh Remedies',
        'quality-control' => 'Quality Control - Karunesh Remedies',
        'projects' => 'Projects - Karunesh Remedies',
        'careers' => 'Careers - Karunesh Remedies',
        'contact-us' => 'Contact Us - Karunesh Remedies',
        'blog' => 'Blog - Karunesh Remedies',
    ];
    
    return $titles[$page] ?? 'Karunesh Remedies';
}

/**
 * Get page description
 */
function getPageDescription($page = 'home') {
    if ($page === 'product' && !empty($_GET['slug'])) {
        $productName = getProductNameFromSlug($_GET['slug']);
        return 'Learn about ' . $productName . ' from Karunesh Remedies, including specifications, quality standards, and availability.';
    }

    $descriptions = [
        'home' => 'Leading pharmaceutical solutions for global markets. Premium bulk drugs, APIs, and manufacturing excellence.',
        'about-us' => 'Discover Karunesh Remedies - A trusted pharmaceutical company with years of excellence and innovation.',
        'services' => 'Comprehensive pharmaceutical services including bulk drug production, API manufacturing, and quality assurance.',
        'products' => 'Explore our range of pharmaceutical products including bulk drugs, APIs, and intermediates.',
        'manufacturing' => 'Our advanced manufacturing capabilities ensure consistent quality for APIs and intermediates.',
        'quality-control' => 'Our rigorous quality control standards ensure premium pharmaceutical products.',
        'projects' => 'View our successful pharmaceutical projects and case studies.',
        'careers' => 'Join our team of pharmaceutical professionals.',
        'contact-us' => 'Get in touch with Karunesh Remedies for inquiries and business opportunities.',
        'blog' => 'Latest news and insights from the pharmaceutical industry.',
    ];
    
    return $descriptions[$page] ?? 'Leading pharmaceutical solutions for global markets.';
}

/**
 * Check if page is active
 */
function isPageActive($page) {
    return getCurrentPage() === $page ? 'active' : '';
}

/**
 * Convert product slug to readable name
 */
function getProductNameFromSlug($slug) {
    $sanitized = sanitize($slug);
    $spaced = str_replace(['-', '_'], ' ', $sanitized);
    $spaced = preg_replace('/\s+/', ' ', $spaced);
    return ucwords(trim($spaced));
}

/**
 * Build canonical URL for the current or given page, including product slugs
 */
function getCanonicalUrl($page = null) {
    $page = $page ?? getCurrentPage();
    $base = rtrim(BASE_URL, '/');

    if ($page === 'home' || $page === '') {
        return $base;
    }

    if ($page === 'product' && !empty($_GET['slug'])) {
        $slug = sanitize($_GET['slug']);
        return $base . '/product/' . rawurlencode($slug);
    }

    return $base . '/' . ltrim($page, '/');
}

/**
 * CSRF Token Generation
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF Token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

?>
