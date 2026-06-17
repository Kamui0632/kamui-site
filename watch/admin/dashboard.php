<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}

$totalProducts  = mysqli_fetch_row(mysqli_query($mysqli, "SELECT COUNT(*) FROM products"))[0];
$totalOrders    = mysqli_fetch_row(mysqli_query($mysqli, "SELECT COUNT(*) FROM orders"))[0];
$totalCustomers = mysqli_fetch_row(mysqli_query($mysqli, "SELECT COUNT(DISTINCT email) FROM orders"))[0];
$salesSum       = mysqli_fetch_row(mysqli_query($mysqli, "SELECT IFNULL(SUM(total_price),0) FROM orders"))[0];

// Сүүлийн 6 сарын борлуулалт
$months = []; $amounts = [];
for ($i = 5; $i >= 0; $i--) {
    $m        = date('Y-m', strtotime("-{$i} months"));
    $months[] = date('M', strtotime($m . '-01'));
    $res      = mysqli_query($mysqli, "SELECT IFNULL(SUM(total_price),0) as s FROM orders WHERE DATE_FORMAT(order_date,'%Y-%m')='{$m}'");
    $amounts[] = floatval(mysqli_fetch_assoc($res)['s']);
}

// Сүүлийн 5 захиалга
$recentOrders = mysqli_fetch_all(
    mysqli_query($mysqli, "SELECT * FROM orders ORDER BY order_date DESC LIMIT 5"),
    MYSQLI_ASSOC
);

include 'admin_header.php';

$statusLabels = ['pending' => 'Хүлээгдэж буй', 'completed' => 'Биелсэн', 'cancelled' => 'Цуцлагдсан'];
$statusColors = ['pending' => 'badge-pending', 'completed' => 'badge-complete', 'cancelled' => 'badge-cancel'];
?>

<!-- STAT CARDS -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-label">Нийт цаг</div>
    <div class="stat-value"><?php echo number_format($totalProducts); ?></div>
    <a href="products.php" class="stat-link">Бүгдийг харах →</a>
  </div>
  <div class="stat-card">
    <div class="stat-label">Захиалгууд</div>
    <div class="stat-value"><?php echo number_format($totalOrders); ?></div>
    <a href="orders.php" class="stat-link">Бүгдийг харах →</a>
  </div>
  <div class="stat-card">
    <div class="stat-label">Худалдан авагчид</div>
    <div class="stat-value"><?php echo number_format($totalCustomers); ?></div>
    <div style="font-size:.72rem;color:var(--muted);margin-top:4px;">Бүртгэлтэй</div>
  </div>
  <div class="stat-card dark-card">
    <div class="stat-label">Нийт борлуулалт</div>
    <div class="stat-value">$<?php echo number_format($salesSum, 0); ?></div>
    <div class="stat-note">Нийт орлого</div>
  </div>
</div>

<!-- CHART + RECENT ORDERS -->
<div class="dashboard-grid">
  <div class="a-card">
    <div class="a-card-header">
      <div>
        <div class="page-eyebrow" style="margin-bottom:4px;">Орлого</div>
        <div class="a-card-title">Борлуулалтын тойм</div>
      </div>
      <div style="font-size:.72rem;color:var(--muted);">Сүүлийн 6 сар</div>
    </div>
    <div class="a-card-body">
      <canvas id="salesChart" height="160"></canvas>
    </div>
  </div>

  <div class="a-card">
    <div class="a-card-header">
      <div>
        <div class="page-eyebrow" style="margin-bottom:4px;">Сүүлийн</div>
        <div class="a-card-title">Захиалгууд</div>
      </div>
      <a href="orders.php" class="a-btn a-btn-ghost a-btn-sm">Бүгд</a>
    </div>
    <div class="a-card-body" style="padding:0 24px;">
      <?php if (empty($recentOrders)): ?>
        <p style="color:var(--muted);font-size:.85rem;padding:20px 0;">Захиалга байхгүй байна.</p>
      <?php else: ?>
        <?php foreach ($recentOrders as $o):
          $st = $o['status'] ?? 'pending';
          $sc = $statusColors[$st] ?? 'badge-pending';
          $sl = $statusLabels[$st] ?? $st;
        ?>
        <div class="order-row">
          <div>
            <div class="order-name"><?php echo htmlspecialchars($o['customer_name']); ?></div>
            <div class="order-date"><?php echo date('Y.m.d', strtotime($o['order_date'])); ?></div>
          </div>
          <div style="text-align:right;">
            <div class="order-amount">$<?php echo number_format($o['total_price'], 0); ?></div>
            <span class="badge <?php echo $sc; ?>"><?php echo $sl; ?></span>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: <?php echo json_encode($months); ?>,
    datasets: [{
      label: 'Борлуулалт ($)',
      data: <?php echo json_encode($amounts); ?>,
      fill: true, tension: 0.4,
      borderColor: '#111',
      backgroundColor: 'rgba(17,17,17,0.05)',
      pointBackgroundColor: '#111',
      pointRadius: 4, borderWidth: 2
    }]
  },
  options: {
    responsive: true,
    scales: {
      y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { font: { size: 11, family: 'Josefin Sans' } } },
      x: { grid: { display: false }, ticks: { font: { size: 11, family: 'Josefin Sans' } } }
    },
    plugins: {
      legend: { display: false },
      tooltip: { callbacks: { label: ctx => '$' + ctx.parsed.y.toLocaleString() } }
    }
  }
});
</script>

<?php include 'admin_footer.php'; ?>
