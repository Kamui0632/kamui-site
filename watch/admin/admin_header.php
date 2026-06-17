<?php
if (session_status() == PHP_SESSION_NONE) session_start();

// Гарчиг (хуудсын нэр) тодорхойлох
$admin_pages = [
    'dashboard'    => ['Хянах самбар',   'Ерөнхий тойм'],
    'products'     => ['Цагнууд',        'Бараа удирдлага'],
    'add-product'  => ['Цаг нэмэх',      'Шинэ бараа'],
    'edit-product' => ['Цаг засах',      'Бараа засварлах'],
    'orders'       => ['Захиалгууд',     'Захиалга удирдлага'],
    'announcement' => ['Мэдэгдэл',       'Мэдэгдэл тохируулга'],
    'hero'         => ['Hero видео',     'Нүүр хуудас медиа'],
    'manage_admin' => ['Adminууд',       'Хэрэглэгч удирдлага'],
];
$base = basename($_SERVER['PHP_SELF'], '.php');
$page_title  = $admin_pages[$base][0] ?? 'Admin';
$page_eyebrow = $admin_pages[$base][1] ?? 'LuxHorloge';
?>
<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($page_title); ?> — LuxHorloge Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="/watch/admin/admin.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<!-- ── SIDEBAR ── -->
<div class="admin-wrap">
<nav class="sidebar">

  <a href="/watch/index.php" class="sidebar-logo" target="_blank">
    <span class="logo-brand">LuxHorloge</span>
    <span class="logo-label">Admin Panel</span>
  </a>

  <div class="sidebar-nav">
    <div class="sidebar-section">Үндсэн</div>
    <a href="/watch/admin/dashboard.php" <?php if($base==='dashboard') echo 'class="active"'; ?>>
      <span class="nav-icon">◈</span> Хянах самбар
    </a>
    <a href="/watch/admin/orders.php" <?php if($base==='orders') echo 'class="active"'; ?>>
      <span class="nav-icon">◎</span> Захиалгууд
    </a>

    <div class="sidebar-section">Бараа</div>
    <a href="/watch/admin/products.php" <?php if($base==='products') echo 'class="active"'; ?>>
      <span class="nav-icon">⌚</span> Бүх цагнууд
    </a>
    <a href="/watch/admin/add-product.php" <?php if($base==='add-product') echo 'class="active"'; ?>>
      <span class="nav-icon">＋</span> Цаг нэмэх
    </a>

    <div class="sidebar-section">Контент</div>
    <a href="/watch/admin/announcement.php" <?php if($base==='announcement') echo 'class="active"'; ?>>
      <span class="nav-icon">◉</span> Мэдэгдэл
    </a>
    <a href="/watch/admin/hero.php" <?php if($base==='hero') echo 'class="active"'; ?>>
      <span class="nav-icon">▶</span> Hero видео
    </a>

    <div class="sidebar-section">Систем</div>
    <a href="/watch/admin/manage_admin.php" <?php if($base==='manage_admin') echo 'class="active"'; ?>>
      <span class="nav-icon">◆</span> Adminууд
    </a>
    <a href="/watch/admin/logout.php" class="logout">
      <span class="nav-icon">←</span> Гарах
    </a>
  </div>

  <div class="sidebar-footer">
    LuxHorloge © <?php echo date('Y'); ?>
  </div>
</nav>

<!-- ── MAIN CONTENT ── -->
<div class="admin-content">

  <!-- Top Bar -->
  <div class="admin-topbar">
    <div class="topbar-left">
      <span>Admin</span>
      <span class="sep">/</span>
      <span class="current-page"><?php echo htmlspecialchars($page_title); ?></span>
    </div>
    <div class="topbar-right">
      <span class="topbar-time" id="adminClock"></span>
      <div class="topbar-admin-badge">
        <span class="topbar-dot"></span>
        <?php echo htmlspecialchars($_SESSION['admin_user'] ?? 'Admin'); ?>
      </div>
    </div>
  </div>

  <!-- Page Body -->
  <div class="admin-body">

    <!-- Page Header -->
    <div class="page-header">
      <div>
        <div class="page-eyebrow"><?php echo htmlspecialchars($page_eyebrow); ?></div>
        <h1 class="page-title"><?php echo htmlspecialchars($page_title); ?></h1>
      </div>
      <?php if ($base === 'products'): ?>
        <a href="/watch/admin/add-product.php" class="a-btn">
          <span>＋</span> Цаг нэмэх
        </a>
      <?php elseif ($base === 'dashboard'): ?>
        <a href="/watch/index.php" target="_blank" class="a-btn a-btn-ghost">
          Сайт харах →
        </a>
      <?php endif; ?>
    </div>

