<?php
require_once 'includes/db.php';
if (session_status() == PHP_SESSION_NONE) session_start();
require_once 'includes/lang.php';

// Add to cart (AJAX)
if (isset($_GET['action']) && $_GET['action'] === 'add' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (!isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] = 0;
    $_SESSION['cart'][$id] += 1;
    $added_label = $t['added'];
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'count' => array_sum($_SESSION['cart']), 'added_label' => $added_label]);
    exit;
}

// Remove (AJAX)
if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if (isset($_SESSION['cart'][$id])) unset($_SESSION['cart'][$id]);
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'count' => array_sum($_SESSION['cart'] ?? [])]);
    exit;
}

// Update quantities (AJAX)
if (isset($_GET['action']) && $_GET['action'] === 'update') {
    parse_str(file_get_contents('php://input'), $post);
    if (!empty($post['qty']) && is_array($post['qty'])) {
        foreach ($post['qty'] as $id => $q) {
            $id = intval($id); $q = intval($q);
            if ($q <= 0) unset($_SESSION['cart'][$id]);
            else $_SESSION['cart'][$id] = $q;
        }
    }
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'count' => array_sum($_SESSION['cart'] ?? [])]);
    exit;
}

// Proceed to checkout
if (isset($_POST['checkout'])) {
    if (!empty($_POST['qty'])) {
        foreach ($_POST['qty'] as $id => $q) {
            $id = intval($id); $q = intval($q);
            if ($q <= 0) unset($_SESSION['cart'][$id]);
            else $_SESSION['cart'][$id] = $q;
        }
    }
    header('Location: /watch/checkout.php');
    exit;
}

include 'includes/header.php';

$items = [];
$total = 0.0;
if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
    $res = mysqli_query($mysqli, "SELECT * FROM products WHERE id IN ({$ids})");
    while ($row = mysqli_fetch_assoc($res)) {
        $row['quantity'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['quantity'] * $row['price'];
        $total += $row['subtotal'];
        $items[] = $row;
    }
}
?>

<section class="container" style="padding-top:32px;padding-bottom:60px;">
  <h2 style="margin-bottom:28px;"><?php echo $t['cart_title']; ?></h2>

  <?php if (empty($items)): ?>
    <div style="text-align:center;padding:80px;color:var(--muted);">
      <div style="font-size:3rem;margin-bottom:16px;opacity:.3;">🛒</div>
      <p style="margin-bottom:20px;"><?php echo $t['cart_empty']; ?></p>
      <a href="/watch/collection.php" class="btn"><?php echo $t['cart_view']; ?></a>
    </div>
  <?php else: ?>

  <form method="post" id="cartForm">
    <table style="width:100%;border-collapse:collapse;">
      <thead>
        <tr style="border-bottom:1px solid var(--border);">
          <th style="padding:12px;text-align:left;font-size:.72rem;letter-spacing:2px;text-transform:uppercase;color:var(--muted);"><?php echo $t['cart_product']; ?></th>
          <th style="padding:12px;text-align:center;font-size:.72rem;letter-spacing:2px;text-transform:uppercase;color:var(--muted);"><?php echo $t['cart_qty']; ?></th>
          <th style="padding:12px;text-align:right;font-size:.72rem;letter-spacing:2px;text-transform:uppercase;color:var(--muted);"><?php echo $t['cart_price']; ?></th>
          <th style="padding:12px;text-align:right;font-size:.72rem;letter-spacing:2px;text-transform:uppercase;color:var(--muted);"><?php echo $t['cart_subtotal']; ?></th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $it): ?>
        <tr style="border-bottom:1px solid var(--border);">
          <td style="padding:16px 12px;">
            <div style="display:flex;gap:14px;align-items:center;">
              <img src="/watch/images/<?php echo htmlspecialchars($it['image']); ?>"
                style="width:72px;height:72px;object-fit:contain;border-radius:6px;background:var(--bg2);border:1px solid var(--border);">
              <div>
                <a href="/watch/product.php?id=<?php echo $it['id']; ?>"
                  style="font-weight:700;color:var(--text);text-decoration:none;">
                  <?php echo htmlspecialchars($it['name']); ?>
                </a>
                <div style="color:var(--muted);font-size:.82rem;margin-top:2px;"><?php echo htmlspecialchars($it['brand']); ?></div>
              </div>
            </div>
          </td>
          <td style="padding:16px 12px;text-align:center;">
            <div style="display:flex;align-items:center;justify-content:center;gap:6px;">
              <button type="button" onclick="changeQty(<?php echo $it['id']; ?>,-1)"
                style="width:28px;height:28px;border:1px solid var(--border);background:var(--bg2);color:var(--text);border-radius:4px;cursor:pointer;font-size:1rem;">−</button>
              <input type="number" name="qty[<?php echo $it['id']; ?>]"
                id="qty_<?php echo $it['id']; ?>" value="<?php echo $it['quantity']; ?>" min="0"
                style="width:52px;padding:6px;text-align:center;border:1px solid var(--border);border-radius:4px;font-family:'Josefin Sans',sans-serif;"
                onchange="updateRow(<?php echo $it['id']; ?>,<?php echo $it['price']; ?>)">
              <button type="button" onclick="changeQty(<?php echo $it['id']; ?>,1)"
                style="width:28px;height:28px;border:1px solid var(--border);background:var(--bg2);color:var(--text);border-radius:4px;cursor:pointer;font-size:1rem;">+</button>
            </div>
          </td>
          <td style="padding:16px 12px;text-align:right;">$<?php echo number_format($it['price'],2); ?></td>
          <td style="padding:16px 12px;text-align:right;color:var(--accent);font-weight:700;" id="sub_<?php echo $it['id']; ?>">
            $<?php echo number_format($it['subtotal'],2); ?>
          </td>
          <td style="padding:16px 12px;text-align:right;">
            <button type="button" onclick="removeItem(<?php echo $it['id']; ?>)"
              style="background:none;border:none;color:#e05555;cursor:pointer;font-size:.82rem;font-family:'Josefin Sans',sans-serif;text-transform:uppercase;letter-spacing:1px;">
              <?php echo $t['cart_remove']; ?>
            </button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="3" style="padding:20px 12px;text-align:right;font-weight:700;font-size:.72rem;letter-spacing:2px;text-transform:uppercase;color:var(--muted);"><?php echo $t['cart_grand_total']; ?></td>
          <td colspan="2" style="padding:20px 12px;text-align:right;color:var(--accent);font-size:1.4rem;font-weight:700;font-family:'Cormorant',serif;" id="grand-total">
            $<?php echo number_format($total,2); ?>
          </td>
        </tr>
      </tfoot>
    </table>

    <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap;">
      <button type="button" id="updateBtn" onclick="syncCart()"
        style="padding:12px 24px;background:var(--bg2);border:1px solid var(--border);color:var(--text);border-radius:4px;cursor:pointer;font-size:.72rem;letter-spacing:2px;text-transform:uppercase;font-family:'Josefin Sans',sans-serif;">
        <?php echo $t['cart_update']; ?>
      </button>
      <button type="submit" name="checkout"
        style="padding:12px 28px;background:var(--accent);color:#fff;font-weight:700;border:none;border-radius:4px;cursor:pointer;font-size:.72rem;letter-spacing:2px;text-transform:uppercase;font-family:'Josefin Sans',sans-serif;">
        <?php echo $t['cart_checkout']; ?>
      </button>
    </div>
  </form>

  <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>

<script>
const prices = {
  <?php foreach ($items as $it): ?><?php echo $it['id']; ?>: <?php echo $it['price']; ?>,<?php endforeach; ?>
};
const updateTxt  = <?php echo json_encode($t['cart_update']); ?>;
const updatingTxt = <?php echo json_encode($t['cart_updating']); ?>;
const updatedTxt = <?php echo json_encode($t['cart_updated']); ?>;

function changeQty(id, delta) {
  const input = document.getElementById('qty_' + id);
  let val = parseInt(input.value) + delta;
  if (val < 0) val = 0;
  input.value = val;
  updateRow(id, prices[id]);
}

function updateRow(id, price) {
  const qty = parseInt(document.getElementById('qty_' + id).value) || 0;
  const sub = document.getElementById('sub_' + id);
  if (sub) sub.textContent = '$' + (qty * price).toFixed(2);
  let total = 0;
  for (const [pid, p] of Object.entries(prices)) {
    const q = parseInt(document.getElementById('qty_' + pid)?.value) || 0;
    total += q * p;
  }
  document.getElementById('grand-total').textContent = '$' + total.toFixed(2);
}

function removeItem(id) {
  fetch(`/watch/cart.php?action=remove&id=${id}`)
    .then(r => r.json())
    .then(data => {
      if (data.success) location.reload();
    });
}

function syncCart() {
  const btn = document.getElementById('updateBtn');
  btn.textContent = updatingTxt;
  btn.disabled = true;

  const qty = {};
  for (const id of Object.keys(prices)) {
    qty['qty[' + id + ']'] = document.getElementById('qty_' + id).value;
  }

  fetch('/watch/cart.php?action=update', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: new URLSearchParams(qty).toString()
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      const cartCount = document.querySelector('.cart-count');
      if (cartCount) cartCount.textContent = data.count;
      btn.textContent = updatedTxt;
      btn.style.color = '#27ae60';
      setTimeout(() => {
        btn.textContent = updateTxt;
        btn.style.color = '';
        btn.disabled = false;
      }, 1500);
    }
  })
  .catch(() => { btn.textContent = updateTxt; btn.disabled = false; });
}
</script>
