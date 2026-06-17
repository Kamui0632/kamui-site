<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}

// Статус шинэчлэх
if (isset($_POST['update_status'])) {
    $oid    = intval($_POST['order_id']);
    $status = in_array($_POST['status'], ['pending','completed','cancelled']) ? $_POST['status'] : 'pending';
    mysqli_query($mysqli, "UPDATE orders SET status='" . $status . "' WHERE id=" . $oid);
    header('Location: orders.php');
    exit;
}

$res    = mysqli_query($mysqli, "SELECT * FROM orders ORDER BY order_date DESC");
$orders = mysqli_fetch_all($res, MYSQLI_ASSOC);

include 'admin_header.php';

$statusLabels = ['pending' => 'Хүлээгдэж буй', 'completed' => 'Биелсэн', 'cancelled' => 'Цуцлагдсан'];
$statusBadges = ['pending' => 'badge-pending', 'completed' => 'badge-complete', 'cancelled' => 'badge-cancel'];
?>

<div class="a-card">
  <div class="a-card-header">
    <div class="a-card-title">Бүх захиалгууд (<?php echo count($orders); ?>)</div>
  </div>
  <div style="overflow-x:auto;">
    <table class="a-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Захиалагч</th>
          <th>Имэйл</th>
          <th>Бараа</th>
          <th>Нийт</th>
          <th>Огноо</th>
          <th>Статус</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $o):
          $st = $o['status'] ?? 'pending';
          $sb = $statusBadges[$st] ?? 'badge-pending';
          $sl = $statusLabels[$st] ?? $st;
        ?>
        <tr>
          <td style="color:var(--muted);font-size:.75rem;">#<?php echo $o['id']; ?></td>
          <td style="font-weight:600;color:var(--text);"><?php echo htmlspecialchars($o['customer_name']); ?></td>
          <td style="font-size:.8rem;"><?php echo htmlspecialchars($o['email']); ?></td>
          <td style="font-size:.8rem;max-width:200px;">
            <?php
            $rit = mysqli_query($mysqli, "SELECT oi.quantity, p.name FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE oi.order_id=".$o['id']);
            while ($row = mysqli_fetch_assoc($rit)) {
                echo '<div style="margin-bottom:2px;">' . htmlspecialchars($row['name']) . ' <span style="color:var(--muted);">×' . $row['quantity'] . '</span></div>';
            }
            ?>
          </td>
          <td style="font-family:'Cormorant',serif;font-size:1rem;font-weight:700;">
            $<?php echo number_format($o['total_price'], 2); ?>
          </td>
          <td style="font-size:.78rem;color:var(--muted);"><?php echo date('Y.m.d', strtotime($o['order_date'])); ?></td>
          <td><span class="badge <?php echo $sb; ?>"><?php echo $sl; ?></span></td>
          <td>
            <form method="post" style="display:flex;gap:4px;align-items:center;">
              <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
              <select name="status" class="a-input" style="padding:6px 10px;font-size:.72rem;width:auto;">
                <?php foreach ($statusLabels as $val => $label): ?>
                  <option value="<?php echo $val; ?>" <?php if($st===$val) echo 'selected'; ?>><?php echo $label; ?></option>
                <?php endforeach; ?>
              </select>
              <button type="submit" name="update_status" class="a-btn a-btn-sm" style="white-space:nowrap;">✓</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($orders)): ?>
        <tr><td colspan="8" style="text-align:center;padding:48px;color:var(--muted);">Захиалга байхгүй байна.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'admin_footer.php'; ?>
