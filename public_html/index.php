<?php
/**
 * Main Index File - Karunesh Remedies
 * Router for page loading
 */

// Start session
session_start();

// Include required files
require_once 'includes/functions.php';
require_once 'includes/seo.php';

// Get requested page
$page = getCurrentPage();

// Allowed pages
$allowed_pages = [
    'home',
    'about-us',
    'manufacturing',
    'services',
    'products',
    'product',
    'quality-control',
    'projects',
    'careers',
    'contact-us',
    'blog',
    'sitemap.xml',
];

// Validate page
if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}

// Serve sitemap directly as raw XML (no layout wrappers)
if ($page === 'sitemap.xml') {
    include 'pages/sitemap.xml.php';
    exit;
}

// Include header (contains HTML opening tags)
include 'includes/header.php';

// Include navigation
include 'includes/nav.php';

// Load page content
// Special routing for manufacturing page (located in product-categories folder)
if ($page === 'manufacturing') {
    $page_file = "product-categories/manufacturing.php";
} else {
    $page_file = "pages/$page.php";
}

if (file_exists($page_file)) {
    include $page_file;
} else {
    echo '<div class="max-w-7xl mx-auto px-4 py-16"><h1>Page not found</h1></div>';
}

// Include footer (contains HTML closing tags)
include 'includes/footer.php';
?>
