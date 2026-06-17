<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $brand       = trim($_POST['brand'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $category    = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $stock       = intval($_POST['stock'] ?? 0);
    $image_path  = '';

    if (!empty($_FILES['image']['name'])) {
        $upload_dir = __DIR__ . '/../images/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        $verr = $_FILES['image']['error'];
        if ($verr !== UPLOAD_ERR_OK) {
            $upload_errors = [
                UPLOAD_ERR_INI_SIZE   => 'Файл PHP хязгаараас их байна. XAMPP → php.ini: upload_max_filesize=10M болгоно уу.',
                UPLOAD_ERR_FORM_SIZE  => 'Файл хэт том байна.',
                UPLOAD_ERR_PARTIAL    => 'Файл бүрэн upload болоогүй. Дахин оролдоно уу.',
                UPLOAD_ERR_NO_TMP_DIR => 'Түр хавтас олдсонгүй.',
                UPLOAD_ERR_CANT_WRITE => 'Файл хадгалахад алдаа (зөвшөөрөл байхгүй).',
                UPLOAD_ERR_EXTENSION  => 'PHP extension upload-г зогсоолоо.',
            ];
            $error = $upload_errors[$verr] ?? "Upload алдаа (код: $verr)";
        } else {
            $ext     = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'avif'];
            if (!in_array($ext, $allowed)) {
                $error = "Зөвхөн JPG, PNG, WEBP, AVIF зураг оруулна уу.";
            } elseif ($_FILES['image']['size'] > 10 * 1024 * 1024) {
                $error = "Зургийн хэмжээ 10MB-с хэтрэхгүй байна.";
            } else {
                $filename = uniqid('watch_') . '.' . $ext;
                $dest     = $upload_dir . $filename;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                    $image_path = $filename;
                } else {
                    $error = "Зураг хадгалахад алдаа гарлаа. images/ хавтасны зөвшөөрлийг шалгана уу.";
                }
            }
        }
    }

    if (!$error) {
        if (empty($name) || empty($brand) || $price <= 0 || empty($category)) {
            $error = "Модел, Брэнд, Үнэ, Категори заавал бөглөнө үү.";
        } else {
            $stmt = mysqli_prepare($mysqli,
                "INSERT INTO products (name, brand, price, category, description, stock, image) VALUES (?,?,?,?,?,?,?)"
            );
            mysqli_stmt_bind_param($stmt, 'ssdssis', $name, $brand, $price, $category, $description, $stock, $image_path);
            if (mysqli_stmt_execute($stmt)) {
                $success = "Цаг амжилттай нэмэгдлээ!";
                $_POST = [];
            } else {
                $error = "Алдаа: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        }
    }
}

$cats = mysqli_query($mysqli, "SELECT DISTINCT category FROM products ORDER BY category");
include 'admin_header.php';
?>

<?php if ($success): ?>
<div class="a-alert a-alert-success">
  <span class="a-alert-icon">✓</span>
  <div><?php echo htmlspecialchars($success); ?> <a href="products.php" style="color:var(--accent);font-weight:600;">← Бүх цагнуудруу буцах</a></div>
</div>
<?php endif; ?>
<?php if ($error): ?>
<div class="a-alert a-alert-error">
  <span class="a-alert-icon">⚠</span>
  <div><?php echo htmlspecialchars($error); ?></div>
</div>
<?php endif; ?>

<div class="a-card" style="max-width:760px;">
  <div class="a-card-header">
    <div class="a-card-title">Шинэ цаг нэмэх</div>
  </div>
  <div class="a-card-body">
    <form method="post" enctype="multipart/form-data">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

        <div>
          <label class="a-label">Загварын нэр *</label>
          <input type="text" name="name" class="a-input" required placeholder="Rolex Submariner"
            value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
        </div>

        <div>
          <label class="a-label">Брэнд *</label>
          <input type="text" name="brand" class="a-input" required placeholder="Rolex"
            value="<?php echo htmlspecialchars($_POST['brand'] ?? ''); ?>">
        </div>

        <div>
          <label class="a-label">Үнэ ($) *</label>
          <input type="number" name="price" class="a-input" required placeholder="0.00"
            step="0.01" min="0.01"
            value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>">
        </div>

        <div>
          <label class="a-label">Категори *</label>
          <select name="category" class="a-input" required>
            <option value="">— Сонгоно уу —</option>
            <?php
              $existing = [];
              if ($cats) while ($r = mysqli_fetch_assoc($cats)) $existing[] = $r['category'];
              $defaults = ['luxury','sport','classic','dress','smart','dive'];
              $all = array_unique(array_merge($defaults, $existing));
              foreach ($all as $c):
                $sel = (($_POST['category'] ?? '') === $c) ? 'selected' : '';
            ?>
            <option value="<?php echo $c; ?>" <?php echo $sel; ?>><?php echo ucfirst($c); ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label class="a-label">Stock</label>
          <input type="number" name="stock" class="a-input" placeholder="0" min="0"
            value="<?php echo htmlspecialchars($_POST['stock'] ?? '0'); ?>">
        </div>

        <div style="grid-column:1/-1;">
          <label class="a-label">Тайлбар</label>
          <textarea name="description" class="a-input" placeholder="Цагны тайлбар..."
            style="resize:vertical;min-height:100px;"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
        </div>

        <div style="grid-column:1/-1;">
          <label class="a-label">Цагны зураг (JPG, PNG, WEBP — хамгийн ихдээ 10MB)</label>
          <div class="upload-area" id="uploadArea">
            <input type="file" name="image" id="imageInput" accept=".jpg,.jpeg,.png,.webp,.avif">
            <div class="upload-icon">📷</div>
            <p class="upload-text" id="uploadText">
              <strong>Файл сонгох</strong> эсвэл энд чирж тавьна уу
            </p>
          </div>
          <div class="upload-preview" id="preview-wrap">
            <img id="preview-img" src="" alt="preview">
          </div>
        </div>

      </div>

      <div style="display:flex;gap:12px;margin-top:28px;padding-top:24px;border-top:1px solid var(--border);">
        <button type="submit" class="a-btn">💾 Цаг хадгалах</button>
        <a href="products.php" class="a-btn a-btn-ghost">← Буцах</a>
      </div>
    </form>
  </div>
</div>

<?php include 'admin_footer.php'; ?>
