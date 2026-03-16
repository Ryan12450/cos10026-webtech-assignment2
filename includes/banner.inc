<?php
/**
 * Reusable banner component for page headers
 * Displays a banner with an image, title, and description
 * 
 * Required variables:
 * $bannerImage - Path to the banner image (relative to root)
 * $bannerTitle - Title text for the banner
 * $bannerDescription - Description text for the banner
 * $bannerAlt - Alt text for the banner image (optional, defaults to banner title)
 */

// Set default alt text if not provided
$bannerAlt = isset($bannerAlt) ? $bannerAlt : $bannerTitle . ' Banner';
?>

<!-- == Page Header == -->
<header class="header">
    <div class="banner-container">
        <img src="<?php echo $bannerImage; ?>" alt="<?php echo $bannerAlt; ?>">
        <h1 class="banner-title"><?php echo $bannerTitle; ?></h1>
        <p class="banner-description"><?php echo $bannerDescription; ?></p>
    </div>
</header>
<!-- == End Page Header == --> 