<?php
if (session_status() == PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/lang.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LuxHorloge — Тансаг Цагнууд</title>
<link rel="stylesheet" href="/watch/css/style.css">
<script src="/watch/js/main.js" defer></script>
</head>
<body class="dark">

<!-- Custom Cursor -->
<div class="c-dot" id="cursorDot"></div>
<div class="c-ring" id="cursorRing"></div>

<header class="site-header" id="siteHeader">
  <div class="header-inner">

    <nav class="nav-left">
      <a href="/watch/index.php"><?php echo $t['nav_home']; ?></a>
      <a href="/watch/collection.php"><?php echo $t['nav_collections']; ?></a>
      <a href="/watch/about.php"><?php echo $t['nav_about']; ?></a>
      <a href="/watch/contact.php"><?php echo $t['nav_contact']; ?></a>
    </nav>

    <a href="/watch/index.php" class="brand">LuxHorloge</a>

    <nav class="nav-right">
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="/watch/profile.php"><?php echo htmlspecialchars($_SESSION['user_name']); ?></a>
        <a href="/watch/logout.php"><?php echo $t['nav_signout']; ?></a>
      <?php else: ?>
        <a href="/watch/login.php"><?php echo $t['nav_signin']; ?></a>
        <a href="/watch/register.php"><?php echo $t['nav_register']; ?></a>
      <?php endif; ?>

      <a href="/watch/cart.php" class="cart-link">
        <?php echo $t['nav_cart']; ?>
        <span class="cart-count"><?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?></span>
      </a>

      <?php if (isset($_SESSION['admin_logged'])): ?>
        <a href="/watch/admin/dashboard.php" class="admin-link"><?php echo $t['nav_admin']; ?></a>
      <?php endif; ?>

      <div class="lang-switcher">
        <a href="/watch/set_lang.php?l=mn" class="<?php echo $lang==='mn' ? 'lang-active' : ''; ?>">МН</a>
        <span>|</span>
        <a href="/watch/set_lang.php?l=en" class="<?php echo $lang==='en' ? 'lang-active' : ''; ?>">EN</a>
      </div>
    </nav>

  </div>
</header>

<main>
