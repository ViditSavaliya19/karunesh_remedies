<?php
/**
 * SEO Metadata Generator
 */

$page = getCurrentPage();
$pageTitle = getPageTitle($page);
$pageDescription = getPageDescription($page);
$pageUrl = BASE_URL . '/?page=' . $page;

// Schema.org Organization
$organizationSchema = [
    "@context" => "https://schema.org",
    "@type" => "Organization",
    "name" => "Karunesh Remedies",
    "url" => BASE_URL,
    "logo" => ASSETS_URL . "/images/logo.png",
    "description" => "Leading pharmaceutical solutions provider",
    "sameAs" => [
        "https://www.linkedin.com/company/karunesh-remedies",
        "https://www.facebook.com/karuneshremedies"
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

?>
