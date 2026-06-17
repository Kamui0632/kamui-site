<?php
include 'includes/header.php';
$order = isset($_GET['order']) ? intval($_GET['order']) : 0;
?>

<section class="container" style="min-height:70vh;display:flex;align-items:center;justify-content:center;padding:120px 0 80px;">
  <div style="text-align:center;max-width:560px;">

    <div style="width:80px;height:80px;border-radius:50%;background:rgba(46,204,113,.12);border:2px solid rgba(46,204,113,.4);display:flex;align-items:center;justify-content:center;margin:0 auto 28px;font-size:2rem;">
      ✓
    </div>

    <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--accent);margin-bottom:12px;">LuxHorloge</div>
    <h1 style="font-family:'Cormorant',serif;font-size:2.8rem;font-weight:300;margin-bottom:16px;"><?php echo $t['ty_title']; ?></h1>
    <div style="width:40px;height:2px;background:var(--accent);margin:0 auto 24px;"></div>

    <p style="color:var(--text2);font-size:1rem;margin-bottom:12px;">
      <?php echo $t['ty_thanks']; ?>
    </p>

    <?php if ($order > 0): ?>
    <div style="background:var(--bg2);border:1px solid var(--border);padding:20px 32px;margin:24px 0;border-radius:4px;display:inline-block;">
      <div style="font-size:.68rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-bottom:6px;"><?php echo $t['ty_order_id']; ?></div>
      <div style="font-family:'Cormorant',serif;font-size:2rem;font-weight:700;color:var(--accent);">#<?php echo $order; ?></div>
    </div>
    <?php endif; ?>

    <p style="color:var(--muted);font-size:.88rem;margin-bottom:32px;">
      <?php echo $t['ty_note']; ?>
    </p>

    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
      <a href="/watch/index.php" class="btn"><?php echo $t['ty_home']; ?></a>
      <a href="/watch/collection.php"
        style="display:inline-flex;align-items:center;gap:8px;padding:12px 28px;background:var(--bg2);border:1px solid var(--border);color:var(--text);text-decoration:none;font-size:.72rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;transition:background .2s;"
        onmouseover="this.style.background='var(--bg3)'" onmouseout="this.style.background='var(--bg2)'">
        <?php echo $t['ty_continue']; ?>
      </a>
    </div>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
