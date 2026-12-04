<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Default values if a page does not define them
$pageTitle = $pageTitle ?? 'SwinBURN - Study Equipment & Tools';
$metaDescription = $metaDescription ?? 'SwinBURN supplies university students with essential study equipment and focus tools to support their academic journey.';
$metaKeywords = $metaKeywords ?? 'SwinBURN, university tools, study essentials, earbuds, study equipment, student gear';
$currentPage = $currentPage ?? '';

// Check login state from login.php ($_SESSION['manager'])
$isLoggedIn = !empty($_SESSION['manager']);
$userInitials = '';

if ($isLoggedIn) {
    $managerName = trim((string) $_SESSION['manager']);
    // Split on spaces, dots, underscores, or hyphens (e.g. "john.doe" -> "JD", "moritz" -> "MO")
    $parts = preg_split('/[\s._-]+/', $managerName, -1, PREG_SPLIT_NO_EMPTY);
    if (count($parts) >= 2) {
        $first = mb_substr($parts[0], 0, 1, 'UTF-8');
        $last = mb_substr($parts[count($parts) - 1], 0, 1, 'UTF-8');
        $userInitials = mb_strtoupper($first . $last, 'UTF-8');
    } elseif (count($parts) === 1) {
        $userInitials = mb_strtoupper(mb_substr($parts[0], 0, 2, 'UTF-8'), 'UTF-8');
    }
}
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
    <link rel="stylesheet" href="styles/styleSwin.css">
</head>
<body>
    <div class="fire-overlay">
        <img src="images/animation.gif" alt="Fire animation">
    </div>

    <!-- Cross Page Navigation Menu -->
    <header>
        <nav aria-label="Main navigation">
            <a class="logo-link" href="index.php"><img class="logo" src="images/logo.png" alt="SwinBURN logo - go to the Home page"></a>
            <a href="index.php"<?= $currentPage === 'index' ? ' aria-current="page"' : '' ?>>Home</a>
            <a href="about.php"<?= $currentPage === 'about' ? ' aria-current="page"' : '' ?>>About</a>
            <a href="jobs.php"<?= $currentPage === 'jobs' ? ' aria-current="page"' : '' ?>>Jobs</a>
            <a href="apply.php"<?= $currentPage === 'apply' ? ' aria-current="page"' : '' ?>>Apply</a>
            <?php if ($isLoggedIn): ?>
                <a href="manage.php"<?= $currentPage === 'manage' ? ' aria-current="page"' : '' ?>>Manage</a>
            <?php endif; ?>

            <div class="nav-auth">
                <?php if ($isLoggedIn): ?>
                    <?php if ($userInitials !== ''): ?>
                        <span class="nav-initials" title="Logged in as <?= htmlspecialchars($managerName, ENT_QUOTES, 'UTF-8') ?>" aria-label="Logged in user initials">
                            <?= htmlspecialchars($userInitials, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    <?php endif; ?>
                    <a href="logout.php" class="nav-auth-link">Log out</a>
                <?php else: ?>
                    <a href="login.php" class="nav-auth-link"<?= $currentPage === 'login' ? ' aria-current="page"' : '' ?>>Login</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>
