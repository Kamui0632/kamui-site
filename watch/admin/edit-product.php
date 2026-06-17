<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$res = mysqli_query($mysqli, "SELECT * FROM products WHERE id = {$id} LIMIT 1");
$product = mysqli_fetch_assoc($res);
if (!$product) { header('Location: products.php'); exit; }

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $brand       = trim($_POST['brand'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $category    = trim($_POST['category'] ?? '');
    $stock       = intval($_POST['stock'] ?? 0);
    $imageName   = $product['image'];

    $upload_dir = __DIR__ . '/../images/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext     = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'avif'];
            if (!in_array($ext, $allowed)) {
                $error = "Зөвхөн JPG, PNG, WEBP зураг оруулна уу.";
            } elseif ($_FILES['image']['size'] > 10 * 1024 * 1024) {
                $error = "Зургийн хэмжээ 10MB-с хэтрэхгүй байна.";
            } else {
                $newName = uniqid('watch_') . '.' . $ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $newName)) {
                    $imageName = $newName;
                } else {
                    $error = "Зураг хадгалахад алдаа гарлаа. images/ хавтасны зөвшөөрлийг шалгана уу.";
                }
            }
        } else {
            $verr = $_FILES['image']['error'];
            $upload_errors = [
                UPLOAD_ERR_INI_SIZE   => 'Файл PHP хязгаараас их байна.',
                UPLOAD_ERR_PARTIAL    => 'Файл бүрэн upload болоогүй.',
                UPLOAD_ERR_CANT_WRITE => 'Файл хадгалахад алдаа (зөвшөөрөл байхгүй).',
            ];
            $error = $upload_errors[$verr] ?? "Upload алдаа (код: $verr)";
        }
    }

    if (!$error) {
        $stmt = mysqli_prepare($mysqli,
            "UPDATE products SET name=?, brand=?, price=?, description=?, image=?, category=?, stock=? WHERE id=?"
        );
        mysqli_stmt_bind_param($stmt, 'ssdssisi', $name, $brand, $price, $description, $imageName, $category, $stock, $id);
        if (mysqli_stmt_execute($stmt)) {
            header('Location: products.php');
            exit;
        } else {
            $error = "DB алдаа: " . mysqli_error($mysqli);
        }
    }
}

include 'admin_header.php';
?>

<?php if ($error): ?>
<div class="a-alert a-alert-error"><span class="a-alert-icon">⚠</span><div><?php echo htmlspecialchars($error); ?></div></div>
<?php endif; ?>

<div class="a-card" style="max-width:760px;">
  <div class="a-card-header">
    <div class="a-card-title">Цаг засах — #<?php echo $id; ?></div>
    <a href="products.php" class="a-btn a-btn-ghost a-btn-sm">← Буцах</a>
  </div>
  <div class="a-card-body">
    <form method="post" enctype="multipart/form-data">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <div>
          <label class="a-label">Загварын нэр *</label>
          <input type="text" name="name" class="a-input" required
            value="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
        <div>
          <label class="a-label">Брэнд *</label>
          <input type="text" name="brand" class="a-input" required
            value="<?php echo htmlspecialchars($product['brand']); ?>">
        </div>
        <div>
          <label class="a-label">Үнэ ($) *</label>
          <input type="number" step="0.01" name="price" class="a-input" required
            value="<?php echo htmlspecialchars($product['price']); ?>">
        </div>
        <div>
          <label class="a-label">Категори *</label>
          <input type="text" name="category" class="a-input" required
            value="<?php echo htmlspecialchars($product['category']); ?>">
        </div>
        <div>
          <label class="a-label">Stock</label>
          <input type="number" name="stock" class="a-input" min="0"
            value="<?php echo intval($product['stock'] ?? 0); ?>">
        </div>
        <div style="grid-column:1/-1;">
          <label class="a-label">Тайлбар</label>
          <textarea name="description" class="a-input" style="resize:vertical;min-height:90px;"><?php
            echo htmlspecialchars($product['description'] ?? '');
          ?></textarea>
        </div>
        <div style="grid-column:1/-1;">
          <label class="a-label">Зураг солих (JPG, PNG, WEBP — хамгийн ихдээ 10MB)</label>
          <?php if (!empty($product['image'])): ?>
          <div style="display:flex;align-items:center;gap:16px;margin-bottom:12px;">
            <img src="/watch/images/<?php echo htmlspecialchars($product['image']); ?>"
              style="width:80px;height:80px;object-fit:cover;border:1px solid var(--border);"
              onerror="this.style.opacity=0.2;">
            <div style="font-size:.78rem;color:var(--muted);">Одоогийн зураг</div>
          </div>
          <?php endif; ?>
          <div class="upload-area">
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.avif" id="imageInput">
            <div class="upload-icon">📷</div>
            <p class="upload-text" id="uploadText">
              <strong>Шинэ зураг сонгох</strong> эсвэл хоосон орхивол өөрчлөгдөхгүй
            </p>
          </div>
          <div class="upload-preview" id="preview-wrap">
            <img id="preview-img" src="" alt="preview">
          </div>
        </div>
      </div>
      <div style="display:flex;gap:12px;margin-top:28px;padding-top:24px;border-top:1px solid var(--border);">
        <button type="submit" class="a-btn">💾 Хадгалах</button>
        <a href="products.php" class="a-btn a-btn-ghost">← Цуцлах</a>
      </div>
    </form>
  </div>
</div>

<?php include 'admin_footer.php'; ?>
