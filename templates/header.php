<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../includes/shop.php';

$navUsername = trim((string) ($_SESSION['username'] ?? ''));
if ($navUsername === '') $navUsername = 'Profile';
$navAvatarPath = '';

if (!empty($_SESSION['loggedin']) && $_SESSION['loggedin'] === true && !empty($_SESSION['id'])) {
    if (!isset($pdo) || !($pdo instanceof PDO)) {
        require_once __DIR__ . '/../includes/config.php';
    }

    $navAvatarStmt = $pdo->prepare('SELECT avatar_path FROM user_details WHERE user_id = ? LIMIT 1');
    $navAvatarStmt->execute([(int) $_SESSION['id']]);
    $navAvatarPath = (string) ($navAvatarStmt->fetchColumn() ?: '');
}
?>
<!DOCTYPE html>

<html lang="en">

    <head>
        
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= htmlspecialchars($pageTitle ?? 'Lockmebox', ENT_QUOTES, 'UTF-8') ?></title>
        <link rel="icon" type="image/png" href="/assets/images/favicon_48x48.png">

        <?php if (!empty($noindex)): ?>
        <meta name="robots" content="noindex, nofollow">
        <?php endif; ?>

        <?php if (!empty($ogTitle)): ?>
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="LockMeBox">
        <meta property="og:title" content="<?= htmlspecialchars($ogTitle, ENT_QUOTES, 'UTF-8') ?>">
        <meta property="og:description" content="<?= htmlspecialchars($ogDescription ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <?php if (!empty($ogImage)): ?>
        <meta property="og:image" content="<?= htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>
        <meta name="twitter:card" content="summary_large_image">
        <?php endif; ?>
        <script src="https://code.jquery.com/jquery-1.10.2.js"></script>
        
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"> 
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
        <link rel="stylesheet"  href="/assets/css/style.css">

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script> 
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

      
        <script>
            const boxHistoryData = <?= json_encode(
                $boxHistory ?? null,
                JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT
            ) ?>;

            window.boxDetails = <?= json_encode(
                $boxDetails ?? null,
                JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
            ) ?>;
        </script>

        <script src="/assets/js/autorefresh_script.js" defer></script>
        <script src="/assets/js/open_dialog.js" defer></script>
        <script src="/assets/js/lock_dialog.js" defer></script>
        <script src="/assets/js/open_app_script.js" defer></script>
        <script src="/assets/js/lock_dialog_random_time.js" defer></script>
        <script src="/assets/js/box_details_calendar.js" defer></script> 
        <script src="/assets/js/box_actions.js" defer></script>
        <script src="/assets/js/box_share.js" defer></script>
        <script src="/assets/js/box_status.js" defer></script>
        <script src="/assets/js/user_profile.js" defer></script>
        <script src="/assets/js/box_details.js" defer></script>
        <script src="/assets/js/lockees.js" defer></script>
        <script src="/assets/js/remote_access.js" defer></script>
    </head>
       
    <body class="<?= $bodyClass ?? '' ?>">   

        <script>
            if (window.history.replaceState) {
                window.history.replaceState(null, null, window.location.href);
            }
        </script>



<!-- GLOBAL NAVBAR -->
<nav class="topbar">

    <div class="topbar-inner">

        <!-- LEFT -->
        <div class="logo">
            <a href="/">
                <img src="/assets/images/logo_white.png" alt="Lockmebox Logo">
            </a>
        </div>

        <!-- CENTER -->
        <div class="top-center">
            <a href="/community.php">COMMUNITY</a>
            <a href="/faq.php">FAQ</a>
                <a href="<?= htmlspecialchars(shopUrl('header'), ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="nav-shop">SHOP</a>
        </div>

        <!-- RIGHT -->
        <div class="top-right">

            <?php if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>

                <a href="/profile_page.php" class="nav-profile" title="Profile" aria-label="Profile for <?= htmlspecialchars($navUsername, ENT_QUOTES, 'UTF-8') ?>">
                    <?php if ($navAvatarPath !== ''): ?>
                        <img class="nav-profile-avatar" src="/<?= htmlspecialchars(ltrim($navAvatarPath, '/'), ENT_QUOTES, 'UTF-8') ?>" alt="">
                    <?php else: ?>
                        <i class="ti ti-user" aria-hidden="true"></i>
                    <?php endif; ?>
                    <span class="nav-profile-name"><?= htmlspecialchars($navUsername, ENT_QUOTES, 'UTF-8') ?></span>
                </a>

                <a href="/logout.php" title="Logout">
                    <i class="ti ti-logout"></i>
                </a>

            <?php else: ?>

                <a href="/control_center.php" title="Login">
                    <i class="ti ti-login"></i>
                </a>

            <?php endif; ?>

        </div>

    </div>

</nav>

 