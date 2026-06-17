<?php
// Видео файл upload-ын хэмжээ нэмэгдүүлэх
@ini_set('upload_max_filesize', '200M');
@ini_set('post_max_size', '210M');
@ini_set('memory_limit', '256M');
@ini_set('max_execution_time', '300');

session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}

// Хүснэгт үүсгэх
mysqli_query($mysqli, "CREATE TABLE IF NOT EXISTS hero_slides (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  slide_num   INT NOT NULL DEFAULT 1,
  video_file  VARCHAR(255) NOT NULL DEFAULT '',
  poster_file VARCHAR(255) NOT NULL DEFAULT '',
  is_active   TINYINT(1) NOT NULL DEFAULT 0,
  updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$chk = mysqli_fetch_row(mysqli_query($mysqli, "SELECT COUNT(*) FROM hero_slides"));
if ($chk[0] == 0) {
    for ($i = 1; $i <= 3; $i++) {
        mysqli_query($mysqli, "INSERT INTO hero_slides (slide_num,video_file,poster_file,is_active) VALUES ($i,'','',0)");
    }
}

$success = '';
$error   = '';
$upload_dir = __DIR__ . '/../images/';
// Хавтас байхгүй бол автоматаар үүсгэх
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// ── File upload алдааны мессеж ──
function upload_error_msg($code) {
    $msgs = [
        UPLOAD_ERR_INI_SIZE   => 'Файл php.ini-ийн upload_max_filesize хязгаараас их байна. XAMPP → php.ini дээр upload_max_filesize=200M болгоно уу.',
        UPLOAD_ERR_FORM_SIZE  => 'Файл хэт том байна.',
        UPLOAD_ERR_PARTIAL    => 'Файл бүрэн upload болоогүй. Дахин оролдоно уу.',
        UPLOAD_ERR_NO_FILE    => '',
        UPLOAD_ERR_NO_TMP_DIR => 'Түр хавтас олдсонгүй.',
        UPLOAD_ERR_CANT_WRITE => 'Файл хадгалахад алдаа гарлаа (зөвшөөрөл).',
        UPLOAD_ERR_EXTENSION  => 'PHP extension файл upload-г зогсоолоо.',
    ];
    return $msgs[$code] ?? "Upload алдаа (код: $code)";
}

// ── Видео устгах ──
if (isset($_POST['remove_video'])) {
    $sn = intval($_POST['slide_num'] ?? 1);
    $stmt = mysqli_prepare($mysqli, "UPDATE hero_slides SET video_file='' WHERE slide_num=?");
    mysqli_stmt_bind_param($stmt, 'i', $sn);
    mysqli_stmt_execute($stmt);
    $success = $sn . '-р слайдын видео устгагдлаа.';
}

// ── Постер устгах ──
if (isset($_POST['remove_poster'])) {
    $sn = intval($_POST['slide_num'] ?? 1);
    $stmt = mysqli_prepare($mysqli, "UPDATE hero_slides SET poster_file='' WHERE slide_num=?");
    mysqli_stmt_bind_param($stmt, 'i', $sn);
    mysqli_stmt_execute($stmt);
    $success = $sn . '-р слайдын постер устгагдлаа.';
}

// ── Хадгалах ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $slide_num = intval($_POST['slide_num'] ?? 1);
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    // Одоогийн мэдээлэл татах
    $stmt = mysqli_prepare($mysqli, "SELECT * FROM hero_slides WHERE slide_num=? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 'i', $slide_num);
    mysqli_stmt_execute($stmt);
    $cur = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    $video_file  = $cur['video_file']  ?? '';
    $poster_file = $cur['poster_file'] ?? '';

    // ── Видео upload ──
    if (isset($_FILES['video']) && $_FILES['video']['error'] !== UPLOAD_ERR_NO_FILE) {
        $verr = $_FILES['video']['error'];
        if ($verr !== UPLOAD_ERR_OK) {
            $error = upload_error_msg($verr);
        } else {
            $ext = strtolower(pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['mp4', 'webm', 'ogg', 'mov'])) {
                $error = 'Зөвхөн MP4, WEBM, OGG, MOV видео оруулна уу.';
            } else {
                $new_name = 'hero_video_' . $slide_num . '_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['video']['tmp_name'], $upload_dir . $new_name)) {
                    $video_file = $new_name;
                } else {
                    $error = 'Видео хадгалахад алдаа гарлаа. images/ хавтасны зөвшөөрлийг шалгана уу.';
                }
            }
        }
    }

    // ── Постер upload ──
    if (!$error && isset($_FILES['poster']) && $_FILES['poster']['error'] !== UPLOAD_ERR_NO_FILE) {
        $perr = $_FILES['poster']['error'];
        if ($perr !== UPLOAD_ERR_OK) {
            $error = upload_error_msg($perr);
        } else {
            $ext2 = strtolower(pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext2, ['jpg', 'jpeg', 'png', 'webp', 'avif'])) {
                $error = 'Зөвхөн JPG, PNG, WEBP зураг оруулна уу.';
            } else {
                $new_name2 = 'hero_poster_' . $slide_num . '_' . time() . '.' . $ext2;
                if (move_uploaded_file($_FILES['poster']['tmp_name'], $upload_dir . $new_name2)) {
                    $poster_file = $new_name2;
                } else {
                    $error = 'Постер хадгалахад алдаа гарлаа.';
                }
            }
        }
    }

    if (!$error) {
        $stmt2 = mysqli_prepare($mysqli,
            "UPDATE hero_slides SET video_file=?, poster_file=?, is_active=? WHERE slide_num=?"
        );
        mysqli_stmt_bind_param($stmt2, 'ssii', $video_file, $poster_file, $is_active, $slide_num);
        if (mysqli_stmt_execute($stmt2)) {
            $success = $slide_num . '-р слайд амжилттай хадгалагдлаа!';
        } else {
            $error = 'DB алдаа: ' . mysqli_error($mysqli);
        }
    }
}

// Бүх слайд татах
$slides = mysqli_fetch_all(mysqli_query($mysqli, "SELECT * FROM hero_slides ORDER BY slide_num"), MYSQLI_ASSOC);
$sel = intval($_GET['slide'] ?? ($_POST['slide_num'] ?? 1));
$current = null;
foreach ($slides as $s) {
    if ($s['slide_num'] == $sel) { $current = $s; break; }
}
if (!$current) $current = $slides[0] ?? ['slide_num'=>1,'video_file'=>'','poster_file'=>'','is_active'=>0];

// PHP upload хязгаар шалгах
$php_max = ini_get('upload_max_filesize');

include 'admin_header.php';
?>

<div>
  <div style="margin-bottom:28px;">
    <p style="font-size:.72rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--muted);margin-bottom:8px;">Нүүр хуудас</p>
      <h1 style="font-family:'Cormorant',serif;font-size:2rem;font-weight:700;">Hero слайдын видео</h1>
    </div>

    <!-- PHP upload хязгаар мэдэгдэл -->
    <?php
    $max_bytes = return_bytes($php_max);
    if ($max_bytes < 50 * 1024 * 1024):
    ?>
    <div style="background:rgba(230,126,34,.1);border:1px solid rgba(230,126,34,.4);color:#c0713d;padding:14px 18px;border-radius:6px;margin-bottom:20px;font-size:.85rem;line-height:1.7;">
      ⚠ <strong>PHP upload хязгаар бага байна:</strong> Одоогийн хязгаар <strong><?php echo $php_max; ?></strong><br>
      XAMPP дээр <strong>php.ini</strong> файлыг нээж дараах утгуудыг өөрчилнө үү:<br>
      <code style="background:#fff3;padding:2px 6px;border-radius:3px;">upload_max_filesize = 200M</code> &nbsp;
      <code style="background:#fff3;padding:2px 6px;border-radius:3px;">post_max_size = 210M</code><br>
      Дараа нь Apache-г restart хийнэ.
    </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div style="background:rgba(46,204,113,.1);border:1px solid rgba(46,204,113,.4);color:#27ae60;padding:14px 18px;border-radius:6px;margin-bottom:20px;">✓ <?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div style="background:rgba(224,85,85,.1);border:1px solid rgba(224,85,85,.3);color:#e05555;padding:14px 18px;border-radius:6px;margin-bottom:20px;line-height:1.6;">⚠ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Слайд сонгогч -->
    <div style="display:flex;gap:10px;margin-bottom:24px;">
      <?php foreach ($slides as $s): ?>
      <a href="hero.php?slide=<?php echo $s['slide_num']; ?>"
        style="padding:10px 22px;border:1px solid var(--border);border-radius:4px;font-size:.72rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;text-decoration:none;
          background:<?php echo $s['slide_num']==$sel ? 'var(--text)' : 'var(--bg)'; ?>;
          color:<?php echo $s['slide_num']==$sel ? '#fff' : 'var(--text)'; ?>;">
        <?php echo $s['slide_num']; ?>-р слайд
        <?php if ($s['is_active'] && !empty($s['video_file'])): ?>
          <span style="color:<?php echo $s['slide_num']==$sel ? '#aef' : '#2ecc71'; ?>;">▶</span>
        <?php endif; ?>
      </a>
      <?php endforeach; ?>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start;">

      <!-- Форм -->
      <div style="background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:28px;">
        <form method="post" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:20px;">
          <input type="hidden" name="slide_num" value="<?php echo $current['slide_num']; ?>">

          <!-- Идэвхтэй -->
          <div style="display:flex;align-items:center;gap:10px;padding:14px;background:var(--bg2);border:1px solid var(--border);border-radius:6px;">
            <input type="checkbox" name="is_active" id="is_active"
              <?php if($current['is_active']) echo 'checked'; ?>
              style="width:18px;height:18px;accent-color:#2ecc71;cursor:pointer;">
            <label for="is_active" style="cursor:pointer;">
              <div style="font-size:.82rem;font-weight:600;">Видео идэвхтэй</div>
              <div style="font-size:.72rem;color:var(--muted);">Зөвшөөрвөл зураг биш видео харагдана</div>
            </label>
          </div>

          <!-- Видео upload -->
          <div>
            <label style="font-size:.65rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:8px;">
              🎬 Видео файл (MP4, WEBM — хамгийн ихдээ 200MB)
            </label>
            <?php if (!empty($current['video_file'])): ?>
              <div style="padding:10px 14px;background:#f0faf5;border:1px solid #b7e4cc;border-radius:4px;margin-bottom:8px;font-size:.82rem;display:flex;justify-content:space-between;align-items:center;gap:8px;">
                <span style="word-break:break-all;">✓ <?php echo htmlspecialchars($current['video_file']); ?></span>
                <form method="post" style="margin:0;">
                  <input type="hidden" name="slide_num" value="<?php echo $current['slide_num']; ?>">
                  <button type="submit" name="remove_video" value="1"
                    style="background:#e05555;color:#fff;border:none;padding:4px 10px;border-radius:3px;cursor:pointer;font-size:.72rem;white-space:nowrap;">
                    ✕ Устгах
                  </button>
                </form>
              </div>
            <?php endif; ?>
            <input type="file" name="video" accept="video/mp4,video/webm,video/ogg,video/quicktime"
              style="width:100%;padding:10px;background:#fff;border:1px solid var(--border);border-radius:4px;font-size:.85rem;">
            <div style="font-size:.72rem;color:var(--muted);margin-top:6px;">
              Одоогийн PHP хязгаар: <strong><?php echo $php_max; ?></strong>
            </div>
          </div>

          <!-- Постер upload -->
          <div>
            <label style="font-size:.65rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:8px;">
              🖼 Постер зураг (JPG, PNG, WEBP — видео ачаалах үед харагдана)
            </label>
            <?php if (!empty($current['poster_file'])): ?>
              <div style="padding:10px 14px;background:#f0faf5;border:1px solid #b7e4cc;border-radius:4px;margin-bottom:8px;font-size:.82rem;display:flex;justify-content:space-between;align-items:center;gap:8px;">
                <span style="word-break:break-all;">✓ <?php echo htmlspecialchars($current['poster_file']); ?></span>
                <form method="post" style="margin:0;">
                  <input type="hidden" name="slide_num" value="<?php echo $current['slide_num']; ?>">
                  <button type="submit" name="remove_poster" value="1"
                    style="background:#e05555;color:#fff;border:none;padding:4px 10px;border-radius:3px;cursor:pointer;font-size:.72rem;white-space:nowrap;">
                    ✕ Устгах
                  </button>
                </form>
              </div>
            <?php endif; ?>
            <input type="file" name="poster" accept="image/jpeg,image/png,image/webp,image/avif"
              style="width:100%;padding:10px;background:#fff;border:1px solid var(--border);border-radius:4px;font-size:.85rem;">
          </div>

          <button type="submit" name="save"
            style="padding:13px 28px;background:#111;color:#fff;font-weight:700;border:none;border-radius:4px;cursor:pointer;font-size:.72rem;letter-spacing:3px;text-transform:uppercase;font-family:'Josefin Sans',sans-serif;">
            💾 Хадгалах
          </button>
        </form>
      </div>

      <!-- Урьдчилан харах + Заавар -->
      <div style="display:flex;flex-direction:column;gap:16px;">
        <p style="font-size:.65rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);">Урьдчилан харах</p>
        <div style="border-radius:8px;overflow:hidden;border:1px solid var(--border);aspect-ratio:16/9;background:#111;position:relative;">
          <?php if (!empty($current['video_file']) && $current['is_active']): ?>
            <video autoplay muted loop playsinline
              poster="<?php echo !empty($current['poster_file']) ? '/watch/images/'.htmlspecialchars($current['poster_file']) : ''; ?>"
              style="width:100%;height:100%;object-fit:cover;">
              <source src="/watch/images/<?php echo htmlspecialchars($current['video_file']); ?>">
            </video>
            <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,.5),transparent);display:flex;align-items:center;padding:20px;">
              <div style="color:#fff;">
                <div style="font-size:.6rem;letter-spacing:2px;text-transform:uppercase;opacity:.5;margin-bottom:6px;"><?php echo $sel; ?>-р слайд</div>
                <div style="font-size:1.2rem;font-family:'Cormorant',serif;font-weight:300;">Видео арын дэвсгэр</div>
              </div>
            </div>
          <?php elseif (!empty($current['poster_file'])): ?>
            <img src="/watch/images/<?php echo htmlspecialchars($current['poster_file']); ?>"
              style="width:100%;height:100%;object-fit:cover;opacity:0.6;">
            <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;">
              <span style="color:#fff;font-size:.75rem;letter-spacing:2px;text-transform:uppercase;opacity:.8;background:rgba(0,0,0,.4);padding:8px 14px;border-radius:4px;">Постер зураг</span>
            </div>
          <?php else: ?>
            <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;color:rgba(255,255,255,.3);gap:10px;">
              <span style="font-size:2.5rem;">🎬</span>
              <span style="font-size:.75rem;letter-spacing:2px;text-transform:uppercase;">Видео оруулаагүй</span>
              <span style="font-size:.7rem;opacity:.5;">hero<?php echo $sel; ?>.jpg харагдана</span>
            </div>
          <?php endif; ?>
        </div>

        <!-- Заавар -->
        <div style="padding:18px;background:var(--bg);border:1px solid var(--border);border-radius:6px;font-size:.78rem;color:var(--muted);line-height:1.9;">
          <strong style="color:var(--text);display:block;margin-bottom:10px;">📋 Заавар</strong>
          <div>🎬 MP4 формат хамгийн сайн ажилладаг</div>
          <div>🔇 Видео <strong>дуугүй</strong> (muted), автоматаар тоглодог</div>
          <div>🖼 Постер зураг — видео ачаалах үеийн зураг</div>
          <div>✅ <strong>Идэвхтэй</strong> checkbox тэмдэглэхгүй бол харагдахгүй</div>
          <div style="margin-top:10px;padding:10px;background:rgba(230,126,34,.08);border:1px solid rgba(230,126,34,.2);border-radius:4px;color:#c0713d;">
            ⚠ Файл хэт том бол <strong>XAMPP → php.ini</strong>:<br>
            upload_max_filesize = 200M<br>
            post_max_size = 210M
          </div>
        </div>
      </div>

  </div>
</div>

<?php
function return_bytes($val) {
    $val  = trim($val);
    $last = strtolower($val[strlen($val)-1]);
    $val  = (int)$val;
    switch($last) {
        case 'g': $val *= 1024;
        case 'm': $val *= 1024;
        case 'k': $val *= 1024;
    }
    return $val;
}
?>

<?php include 'admin_footer.php'; ?>
