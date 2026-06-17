<?php
require_once 'includes/db.php';
include 'includes/header.php';

// Accept both ?category= (from hero links) and ?type= (from filter form)
$brand  = isset($_GET['brand'])    ? mysqli_real_escape_string($mysqli, trim($_GET['brand']))    : '';
$type   = isset($_GET['type'])     ? mysqli_real_escape_string($mysqli, trim($_GET['type']))     :
         (isset($_GET['category']) ? mysqli_real_escape_string($mysqli, trim($_GET['category'])) : '');
$price  = isset($_GET['price'])    ? mysqli_real_escape_string($mysqli, trim($_GET['price']))    : '';
$search = isset($_GET['q'])        ? mysqli_real_escape_string($mysqli, trim($_GET['q']))        : '';

$where = [];
if ($brand)  $where[] = "brand = '{$brand}'";
if ($type)   $where[] = "category = '{$type}'";
if ($search) $where[] = "(name LIKE '%{$search}%' OR description LIKE '%{$search}%')";
if ($price) {
    if ($price === 'under500')  $where[] = "price < 500";
    if ($price === '500to2000') $where[] = "price BETWEEN 500 AND 2000";
    if ($price === '2000plus')  $where[] = "price > 2000";
}

$sql = "SELECT * FROM products";
if ($where) $sql .= " WHERE " . implode(' AND ', $where);
$sql .= " ORDER BY id DESC";

$res      = mysqli_query($mysqli, $sql);
$products = mysqli_fetch_all($res, MYSQLI_ASSOC);

$catRes     = mysqli_query($mysqli, "SELECT * FROM categories");
$categories = mysqli_fetch_all($catRes, MYSQLI_ASSOC);
$brandsRes  = mysqli_query($mysqli, "SELECT DISTINCT brand FROM products WHERE brand IS NOT NULL ORDER BY brand");
$brands     = mysqli_fetch_all($brandsRes, MYSQLI_ASSOC);
?>

<section class="container" style="padding-top:32px;padding-bottom:60px;">

  <div class="section-header scroll-reveal" style="margin-bottom:28px;">
    <div>
      <div class="section-eyebrow"><?php echo $t['featured_eyebrow']; ?></div>
      <h2><?php echo $t['col_title']; ?></h2>
    </div>
  </div>

  <form id="filter-form" class="filters" method="get" style="margin-bottom:32px;">
    <input id="search-input" type="search" name="q"
      placeholder="<?php echo htmlspecialchars($t['col_search_ph']); ?>"
      value="<?php echo htmlspecialchars($search); ?>">

    <select name="brand">
      <option value=""><?php echo $t['col_all_brands']; ?></option>
      <?php foreach ($brands as $b): ?>
        <option value="<?php echo htmlspecialchars($b['brand']); ?>"
          <?php if ($brand == $b['brand']) echo 'selected'; ?>>
          <?php echo htmlspecialchars($b['brand']); ?>
        </option>
      <?php endforeach; ?>
    </select>

    <select name="type">
      <option value=""><?php echo $t['col_all_types']; ?></option>
      <?php foreach ($categories as $c): ?>
        <option value="<?php echo htmlspecialchars($c['name']); ?>"
          <?php if ($type == $c['name']) echo 'selected'; ?>>
          <?php echo htmlspecialchars($c['name']); ?>
        </option>
      <?php endforeach; ?>
    </select>

    <select name="price">
      <option value=""><?php echo $t['col_any_price']; ?></option>
      <option value="under500"  <?php if ($price==='under500')  echo 'selected'; ?>><?php echo $t['col_under500']; ?></option>
      <option value="500to2000" <?php if ($price==='500to2000') echo 'selected'; ?>><?php echo $t['col_500to2k']; ?></option>
      <option value="2000plus"  <?php if ($price==='2000plus')  echo 'selected'; ?>><?php echo $t['col_2kplus']; ?></option>
    </select>

    <button class="btn" type="submit"><?php echo $t['col_apply']; ?></button>
  </form>

  <div class="grid">
    <?php if (empty($products)): ?>
      <div style="color:var(--muted);padding:40px 0;"><?php echo $t['col_none']; ?></div>
    <?php endif; ?>

    <?php foreach ($products as $p):
      $img = !empty($p['image']) ? $p['image'] : 'placeholder.png'; ?>
    <div class="card scroll-reveal">
      <a href="/watch/product.php?id=<?php echo $p['id']; ?>">
        <div class="img-wrap">
          <img src="/watch/images/<?php echo htmlspecialchars($img); ?>"
               alt="<?php echo htmlspecialchars($p['name']); ?>">
        </div>
      </a>
      <div class="meta">
        <div>
          <div class="brand-name"><?php echo htmlspecialchars($p['brand']); ?></div>
          <div class="title"><?php echo htmlspecialchars($p['name']); ?></div>
          <div style="color:var(--muted);font-size:.82rem;margin-top:4px;text-transform:capitalize;">
            <?php echo htmlspecialchars($p['category'] ?? ''); ?>
          </div>
        </div>
        <div class="meta-bottom" style="margin-top:14px;">
          <div class="price">$<?php echo number_format($p['price'],2); ?></div>
          <button class="btn add-to-cart" data-id="<?php echo $p['id']; ?>">
            <?php echo $t['col_add']; ?>
          </button>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

</section>

<?php include 'includes/footer.php'; ?>
