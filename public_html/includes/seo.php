<?php
/**
 * SEO Metadata Generator
 */

$page = getCurrentPage();
$pageTitle = getPageTitle($page);
$pageDescription = getPageDescription($page);
$pageUrl = getCanonicalUrl($page);

// Schema.org Organization
$organizationSchema = [
    "@context" => "https://schema.org",
    "@type" => "Organization",
    "name" => "Karunesh Remedies",
    "url" => BASE_URL,
    "logo" => ASSETS_URL . "/images/logo.png",
    "description" => "Leading pharmaceutical solutions provider",
    "sameAs" => [
        "https://www.linkedin.com/company/karunesh-remedies"
    ],
    "contactPoint" => [
        "@type" => "ContactPoint",
        "telephone" => "+91-XXXXX-XXXXX",
        "contactType" => "Sales"
    ],
    "address" => [
        "@type" => "PostalAddress",
        "streetAddress" => "Your Address",
        "addressLocality" => "City",
        "addressRegion" => "State",
        "postalCode" => "PIN",
        "addressCountry" => "IN"
    ]
];

$breadcrumbsSchema = [
    "@context" => "https://schema.org",
    "@type" => "BreadcrumbList",
    "itemListElement" => [
        [
            "@type" => "ListItem",
            "position" => 1,
            "name" => "Home",
            "item" => BASE_URL
        ]
    ]
];

if ($page === 'product' && !empty($_GET['slug'])) {
    $productName = getProductNameFromSlug($_GET['slug']);
    $breadcrumbsSchema['itemListElement'][] = [
        "@type" => "ListItem",
        "position" => 2,
        "name" => "Products",
        "item" => getCanonicalUrl('products')
    ];
    $breadcrumbsSchema['itemListElement'][] = [
        "@type" => "ListItem",
        "position" => 3,
        "name" => $productName,
        "item" => $pageUrl
    ];
} elseif ($page !== 'home') {
    $breadcrumbsSchema['itemListElement'][] = [
        "@type" => "ListItem",
        "position" => 2,
        "name" => getPageTitle($page),
        "item" => $pageUrl
    ];
}

?>
