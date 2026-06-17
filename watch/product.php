<?php
require_once 'includes/db.php';
include 'includes/header.php';

$id = intval($_GET['id'] ?? 0);
$product = null;
if ($id > 0) {
    $stmt = mysqli_prepare($mysqli, "SELECT * FROM products WHERE id=? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

if (!$product): ?>
<section class="container" style="padding:120px 0 80px;text-align:center;">
  <p style="color:var(--muted);margin-bottom:24px;"><?php echo $t['pd_not_found']; ?></p>
  <a href="/watch/collection.php" class="btn"><?php echo $t['pd_back']; ?></a>
</section>
<?php include 'includes/footer.php'; exit; endif;

// Related products (same category, different id)
$relRes = mysqli_query($mysqli,
    "SELECT * FROM products WHERE category='" . mysqli_real_escape_string($mysqli, $product['category']) . "'
     AND id != {$id} ORDER BY RAND() LIMIT 4"
);
$related = mysqli_fetch_all($relRes, MYSQLI_ASSOC);

$image = !empty($product['image']) ? $product['image'] : 'placeholder.png';
$inStock = ($product['stock'] ?? 0) > 0;
?>

<section class="container" style="padding-top:32px;padding-bottom:60px;">

  <a href="/watch/collection.php" style="font-size:.75rem;letter-spacing:2px;text-transform:uppercase;color:var(--muted);text-decoration:none;display:inline-flex;align-items:center;gap:6px;margin-bottom:28px;">
    ← <?php echo $t['pd_back']; ?>
  </a>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:start;">

    <!-- Image -->
    <div>
      <div style="background:var(--bg2);border:1px solid var(--border);border-radius:4px;overflow:hidden;aspect-ratio:1;display:flex;align-items:center;justify-content:center;">
        <img src="/watch/images/<?php echo htmlspecialchars($image); ?>"
             alt="<?php echo htmlspecialchars($product['name']); ?>"
             style="width:100%;height:100%;object-fit:contain;padding:32px;">
      </div>
    </div>

    <!-- Info -->
    <div>
      <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--accent);margin-bottom:10px;">
        <?php echo htmlspecialchars($product['brand']); ?>
      </div>
      <h1 style="font-family:'Cormorant',serif;font-size:2.6rem;font-weight:300;line-height:1.1;margin-bottom:16px;">
        <?php echo htmlspecialchars($product['name']); ?>
      </h1>
      <div style="width:40px;height:2px;background:var(--accent);margin-bottom:20px;"></div>

      <div style="font-size:2rem;font-weight:700;color:var(--accent);font-family:'Cormorant',serif;margin-bottom:20px;">
        $<?php echo number_format($product['price'], 2); ?>
      </div>

      <!-- Stock badge -->
      <div style="margin-bottom:24px;">
        <?php if ($inStock): ?>
          <span style="font-size:.72rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;background:rgba(46,204,113,.12);color:#27ae60;border:1px solid rgba(46,204,113,.3);padding:6px 14px;border-radius:20px;">
            ✓ <?php echo $t['pd_in_stock']; ?> (<?php echo (int)$product['stock']; ?>)
          </span>
        <?php else: ?>
          <span style="font-size:.72rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;background:rgba(224,85,85,.12);color:#e05555;border:1px solid rgba(224,85,85,.3);padding:6px 14px;border-radius:20px;">
            <?php echo $t['pd_out_of_stock']; ?>
          </span>
        <?php endif; ?>
      </div>

      <!-- Details -->
      <div style="border:1px solid var(--border);border-radius:4px;padding:20px;margin-bottom:28px;display:flex;flex-direction:column;gap:12px;">
        <div style="display:flex;justify-content:space-between;">
          <span style="color:var(--muted);font-size:.85rem;"><?php echo $t['pd_brand']; ?></span>
          <span style="font-weight:600;"><?php echo htmlspecialchars($product['brand']); ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;border-top:1px solid var(--border);padding-top:12px;">
          <span style="color:var(--muted);font-size:.85rem;"><?php echo $t['pd_category']; ?></span>
          <span style="font-weight:600;text-transform:capitalize;"><?php echo htmlspecialchars($product['category'] ?? ''); ?></span>
        </div>
      </div>

      <?php if ($inStock): ?>
      <!-- Quantity + Add to Cart -->
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
        <div style="display:flex;align-items:center;border:1px solid var(--border);border-radius:4px;overflow:hidden;">
          <button type="button" onclick="changeQty(-1)"
            style="width:40px;height:44px;background:var(--bg2);border:none;cursor:pointer;font-size:1.1rem;color:var(--text);">−</button>
          <input id="qty" type="number" value="1" min="1" max="<?php echo (int)$product['stock']; ?>"
            style="width:56px;height:44px;border:none;border-left:1px solid var(--border);border-right:1px solid var(--border);text-align:center;font-size:.95rem;font-family:'Josefin Sans',sans-serif;background:#fff;">
          <button type="button" onclick="changeQty(1)"
            style="width:40px;height:44px;background:var(--bg2);border:none;cursor:pointer;font-size:1.1rem;color:var(--text);">+</button>
        </div>
        <button id="addCartBtn" class="btn add-to-cart" data-id="<?php echo $product['id']; ?>"
          style="flex:1;justify-content:center;padding:12px 0;">
          <?php echo $t['pd_add']; ?>
        </button>
      </div>

      <a href="/watch/cart.php" id="buyNowBtn"
        onclick="addAndGo(event)"
        style="display:flex;align-items:center;justify-content:center;padding:12px;background:var(--text);color:#fff;text-decoration:none;font-size:.72rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;border-radius:4px;transition:opacity .2s;"
        onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'">
        <?php echo $t['pd_buy_now']; ?> →
      </a>
      <?php endif; ?>

      <!-- Description -->
      <?php if (!empty($product['description'])): ?>
      <div style="margin-top:32px;">
        <h3 style="font-size:.7rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--muted);margin-bottom:12px;">
          <?php echo $t['pd_description']; ?>
        </h3>
        <p style="color:var(--text2);font-size:.9rem;line-height:1.8;">
          <?php echo htmlspecialchars($product['description']); ?>
        </p>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Related -->
  <?php if (!empty($related)): ?>
  <div style="margin-top:72px;">
    <div class="section-header scroll-reveal" style="margin-bottom:32px;">
      <h2><?php echo $t['pd_related']; ?></h2>
    </div>
    <div class="grid">
      <?php foreach($related as $r):
        $rimg = !empty($r['image']) ? $r['image'] : 'placeholder.png'; ?>
      <div class="card scroll-reveal">
        <a href="/watch/product.php?id=<?php echo $r['id']; ?>">
          <div class="img-wrap">
            <img src="/watch/images/<?php echo htmlspecialchars($rimg); ?>"
                 alt="<?php echo htmlspecialchars($r['name']); ?>">
          </div>
        </a>
        <div class="meta">
          <div class="brand-name"><?php echo htmlspecialchars($r['brand']); ?></div>
          <div class="title"><?php echo htmlspecialchars($r['name']); ?></div>
          <div class="meta-bottom" style="margin-top:12px;">
            <div class="price">$<?php echo number_format($r['price'],2); ?></div>
            <button class="btn add-to-cart" data-id="<?php echo $r['id']; ?>">
              <?php echo $t['col_add']; ?>
            </button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

</section>

<?php include 'includes/footer.php'; ?>

<script>
function changeQty(delta) {
  const inp = document.getElementById('qty');
  let v = parseInt(inp.value) + delta;
  const max = parseInt(inp.max);
  if (v < 1) v = 1;
  if (v > max) v = max;
  inp.value = v;
}

function addAndGo(e) {
  e.preventDefault();
  const id  = <?php echo $product['id']; ?>;
  const qty = parseInt(document.getElementById('qty')?.value) || 1;
  let done  = 0;
  const go  = () => { if (++done === qty) window.location.href = '/watch/cart.php'; };
  for (let i = 0; i < qty; i++) {
    fetch(`/watch/cart.php?action=add&id=${id}`).then(go).catch(go);
  }
}

// Override add-to-cart for quantity input
document.getElementById('addCartBtn')?.addEventListener('click', function(e) {
  e.preventDefault();
  e.stopPropagation();
  const id  = this.dataset.id;
  const qty = parseInt(document.getElementById('qty')?.value) || 1;
  const orig = this.textContent;
  let done = 0;
  const finish = (data) => {
    if (++done === qty) {
      this.textContent = data?.added_label || 'Added ✓';
      this.style.background = '#2ecc71';
      this.style.borderColor = '#2ecc71';
      const count = document.querySelector('.cart-count');
      if (count && data?.count !== undefined) count.textContent = data.count;
      setTimeout(() => {
        this.textContent = orig;
        this.style.background = '';
        this.style.borderColor = '';
      }, 1500);
    }
  };
  for (let i = 0; i < qty; i++) {
    fetch(`/watch/cart.php?action=add&id=${id}`)
      .then(r => r.json())
      .then(finish)
      .catch(() => finish({}));
  }
});
</script>
