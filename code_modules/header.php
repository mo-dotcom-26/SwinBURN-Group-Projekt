<?php
// Default values if a page does not define them
$pageTitle = $pageTitle ?? 'SwinBURN - Study Equipment & Tools';
$metaDescription = $metaDescription ?? 'SwinBURN supplies university students with essential study equipment and focus tools to support their academic journey.';
$metaKeywords = $metaKeywords ?? 'SwinBURN, university tools, study essentials, earbuds, study equipment, student gear';
$currentPage = $currentPage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- SEO and Page Information -->
    <meta name="description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="keywords" content="<?= htmlspecialchars($metaKeywords, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="author" content="SwinBURN / Moritz">

    <!-- Browser Icon -->
    <link rel="icon" type="image/png" href="images/fire.png">

    <!-- Basic Metadata -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Stylesheet -->
    <link rel="stylesheet" href="styleSwin.css">
</head>
<body>
    <div class="fire-overlay">
        <img src="images/animation.gif" alt="Fire animation">
    </div>

    <!-- Cross Page Navigation Menu -->
    <header>
        <nav aria-label="Main navigation">
            <img class="logo" src="images/logo.png" alt="SwinBURNLogo">
            <a href="index.php"<?= $currentPage === 'index' ? ' aria-current="page"' : '' ?>>Home</a>
            <a href="about.php"<?= $currentPage === 'about' ? ' aria-current="page"' : '' ?>>About</a>
            <a href="jobs.php"<?= $currentPage === 'jobs' ? ' aria-current="page"' : '' ?>>Jobs</a>
            <a href="apply.php"<?= $currentPage === 'apply' ? ' aria-current="page"' : '' ?>>Apply</a>
        </nav>
    </header>
