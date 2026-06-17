<?php
require_once 'includes/db.php';
if (session_status() == PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /watch/login.php');
    exit;
}

$uid      = $_SESSION['user_id'];
$username = $_SESSION['user_name'];

$uStmt = mysqli_prepare($mysqli, "SELECT * FROM users WHERE id=?");
mysqli_stmt_bind_param($uStmt, 'i', $uid);
mysqli_stmt_execute($uStmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($uStmt));

$oStmt = mysqli_prepare($mysqli,
    "SELECT * FROM orders WHERE email=? ORDER BY order_date DESC"
);
mysqli_stmt_bind_param($oStmt, 's', $user['email']);
mysqli_stmt_execute($oStmt);
$orders = mysqli_stmt_get_result($oStmt);

include 'includes/header.php';

$totalOrders = mysqli_num_rows($orders);
mysqli_data_seek($orders, 0);
$totalSpent = 0;
while ($o = mysqli_fetch_assoc($orders)) $totalSpent += $o['total_price'];
mysqli_data_seek($orders, 0);
?>

<section class="container" style="padding:48px 0 80px;">

  <!-- Profile header -->
  <div style="display:flex;align-items:center;gap:28px;margin-bottom:40px;flex-wrap:wrap;background:var(--bg2);border:1px solid var(--border);border-radius:12px;padding:28px;">
    <div style="width:72px;height:72px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;font-family:'Cormorant',serif;font-size:1.8rem;font-weight:700;color:#fff;flex-shrink:0;">
      <?php echo strtoupper(substr($username, 0, 1)); ?>
    </div>
    <div style="flex:1;">
      <h2 style="font-family:'Cormorant',serif;margin-bottom:4px;"><?php echo htmlspecialchars($username); ?></h2>
      <p style="color:var(--muted);font-size:.9rem;"><?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
    </div>
    <a href="/watch/logout.php"
      style="color:#e05555;text-decoration:none;font-size:.72rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;border:1px solid rgba(224,85,85,.3);padding:10px 18px;border-radius:6px;transition:background .2s;"
      onmouseover="this.style.background='rgba(224,85,85,.08)'" onmouseout="this.style.background='transparent'">
      <?php echo $t['profile_signout']; ?>
    </a>
  </div>

  <!-- Stats -->
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:40px;">
    <div style="background:var(--bg2);border:1px solid var(--border);border-radius:12px;padding:20px;text-align:center;">
      <div style="font-size:2rem;font-weight:700;color:var(--accent);font-family:'Cormorant',serif;"><?php echo $totalOrders; ?></div>
      <div style="color:var(--muted);font-size:.78rem;margin-top:4px;text-transform:uppercase;letter-spacing:1px;"><?php echo $t['profile_orders']; ?></div>
    </div>
    <div style="background:var(--bg2);border:1px solid var(--border);border-radius:12px;padding:20px;text-align:center;">
      <div style="font-size:2rem;font-weight:700;color:var(--accent);font-family:'Cormorant',serif;">$<?php echo number_format($totalSpent, 0); ?></div>
      <div style="color:var(--muted);font-size:.78rem;margin-top:4px;text-transform:uppercase;letter-spacing:1px;"><?php echo $t['profile_spent']; ?></div>
    </div>
    <div style="background:var(--bg2);border:1px solid var(--border);border-radius:12px;padding:20px;text-align:center;">
      <div style="font-size:2rem;font-weight:700;color:var(--accent);font-family:'Cormorant',serif;"><?php echo date('Y'); ?></div>
      <div style="color:var(--muted);font-size:.78rem;margin-top:4px;text-transform:uppercase;letter-spacing:1px;"><?php echo $t['profile_since']; ?></div>
    </div>
  </div>

  <!-- Order history -->
  <h2 style="font-family:'Cormorant',serif;margin-bottom:8px;"><?php echo $t['profile_history']; ?></h2>
  <div style="width:40px;height:2px;background:var(--accent);margin-bottom:24px;"></div>

  <?php if ($totalOrders === 0): ?>
    <div style="text-align:center;padding:60px;color:var(--muted);">
      <div style="font-size:3rem;margin-bottom:16px;opacity:.3;">📦</div>
      <p style="margin-bottom:20px;"><?php echo $t['profile_no_orders']; ?></p>
      <a href="/watch/collection.php" class="btn"><?php echo $t['profile_browse']; ?></a>
    </div>
  <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:16px;">
      <?php while ($order = mysqli_fetch_assoc($orders)):
        $iStmt = mysqli_prepare($mysqli,
            "SELECT oi.*, p.name, p.image, p.brand FROM order_items oi
             JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ?"
        );
        mysqli_stmt_bind_param($iStmt, 'i', $order['id']);
        mysqli_stmt_execute($iStmt);
        $orderItems = mysqli_stmt_get_result($iStmt);
        $itemList   = [];
        while ($it = mysqli_fetch_assoc($orderItems)) $itemList[] = $it;

        $status = $order['status'] ?? 'pending';
        $sColor = $status === 'pending'   ? '#b8960c' :
                 ($status === 'completed' ? '#27ae60' : '#e05555');
        $sLabel = $status === 'pending'   ? $t['profile_pending'] :
                 ($status === 'completed' ? $t['profile_completed'] : $t['profile_cancelled']);
      ?>
      <div style="background:var(--bg2);border:1px solid var(--border);border-radius:12px;padding:24px;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:18px;">
          <div>
            <div style="font-size:.72rem;color:var(--muted);letter-spacing:1px;text-transform:uppercase;margin-bottom:4px;"><?php echo $t['profile_order_num']; ?><?php echo $order['id']; ?></div>
            <div style="font-size:.85rem;color:var(--muted);"><?php echo date('Y.m.d H:i', strtotime($order['order_date'])); ?></div>
          </div>
          <div style="text-align:right;">
            <div style="font-size:1.2rem;font-weight:700;color:var(--accent);font-family:'Cormorant',serif;">
              $<?php echo number_format($order['total_price'], 2); ?>
            </div>
            <span style="font-size:.72rem;padding:4px 10px;border-radius:20px;background:<?php echo $sColor; ?>22;color:<?php echo $sColor; ?>;border:1px solid <?php echo $sColor; ?>44;">
              <?php echo $sLabel; ?>
            </span>
          </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:10px;">
          <?php foreach ($itemList as $it): ?>
          <div style="display:flex;align-items:center;gap:14px;padding:10px;background:#fff;border-radius:8px;border:1px solid var(--border);">
            <img src="/watch/images/<?php echo htmlspecialchars($it['image']); ?>"
              style="width:48px;height:48px;object-fit:contain;border-radius:6px;">
            <div style="flex:1;">
              <div style="font-weight:600;font-size:.88rem;"><?php echo htmlspecialchars($it['name']); ?></div>
              <div style="color:var(--muted);font-size:.78rem;"><?php echo htmlspecialchars($it['brand']); ?></div>
            </div>
            <div style="text-align:right;">
              <div style="color:var(--muted);font-size:.8rem;">× <?php echo $it['quantity']; ?></div>
              <div style="color:var(--accent);font-weight:600;font-size:.88rem;">$<?php echo number_format($it['price'] * $it['quantity'], 2); ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <div style="margin-top:12px;padding-top:12px;border-top:1px solid var(--border);display:flex;gap:8px;align-items:flex-start;">
          <span style="color:var(--muted);font-size:.78rem;white-space:nowrap;">📍 <?php echo $t['profile_address']; ?></span>
          <span style="color:var(--text2);font-size:.8rem;"><?php echo htmlspecialchars($order['address']); ?></span>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>

</section>

<?php include 'includes/footer.php'; ?>
