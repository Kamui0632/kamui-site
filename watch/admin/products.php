<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['delete'])) {
    $delId = intval($_GET['delete']);
    mysqli_query($mysqli, "DELETE FROM products WHERE id = {$delId}");
    header('Location: products.php');
    exit;
}

$res      = mysqli_query($mysqli, "SELECT * FROM products ORDER BY id DESC");
$products = mysqli_fetch_all($res, MYSQLI_ASSOC);

include 'admin_header.php';
?>

<div class="a-card">
  <div class="a-card-header">
    <div class="a-card-title">Бүх цагнууд (<?php echo count($products); ?>)</div>
    <a href="add-product.php" class="a-btn a-btn-sm">＋ Цаг нэмэх</a>
  </div>
  <div style="overflow-x:auto;">
    <table class="a-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Зураг</th>
          <th>Нэр</th>
          <th>Брэнд</th>
          <th>Категори</th>
          <th>Stock</th>
          <th>Үнэ</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
          <td style="color:var(--muted);font-size:.75rem;"><?php echo $p['id']; ?></td>
          <td>
            <?php if (!empty($p['image'])): ?>
              <img src="/watch/images/<?php echo htmlspecialchars($p['image']); ?>"
                style="width:44px;height:44px;object-fit:cover;border:1px solid var(--border);"
                onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
              <div class="product-no-img" style="display:none;">⌚</div>
            <?php else: ?>
              <div class="product-no-img">⌚</div>
            <?php endif; ?>
          </td>
          <td style="font-weight:600;color:var(--text);"><?php echo htmlspecialchars($p['name']); ?></td>
          <td><?php echo htmlspecialchars($p['brand']); ?></td>
          <td>
            <span style="padding:2px 8px;background:var(--bg2);border:1px solid var(--border);font-size:.68rem;letter-spacing:1px;text-transform:uppercase;">
              <?php echo htmlspecialchars($p['category']); ?>
            </span>
          </td>
          <td><?php echo intval($p['stock'] ?? 0); ?></td>
          <td style="font-family:'Cormorant',serif;font-size:1rem;font-weight:600;">
            $<?php echo number_format($p['price'], 2); ?>
          </td>
          <td>
            <div style="display:flex;gap:6px;align-items:center;">
              <a href="edit-product.php?id=<?php echo $p['id']; ?>" class="a-btn a-btn-ghost a-btn-sm">Засах</a>
              <a href="products.php?delete=<?php echo $p['id']; ?>"
                class="a-btn a-btn-danger a-btn-sm"
                onclick="return confirm('<?php echo htmlspecialchars($p['name']); ?>-г устгах уу?')">Устгах</a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($products)): ?>
        <tr>
          <td colspan="8" style="text-align:center;padding:48px;color:var(--muted);">
            Цаг байхгүй байна. <a href="add-product.php" style="color:var(--accent);">Нэмэх →</a>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'admin_footer.php'; ?>
