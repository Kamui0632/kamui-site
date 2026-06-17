<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}

// Хүснэгт байхгүй бол үүсгэх
mysqli_query($mysqli, "CREATE TABLE IF NOT EXISTS announcements (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  title      VARCHAR(255) NOT NULL DEFAULT '',
  body       TEXT         NOT NULL,
  link_text  VARCHAR(100) NOT NULL DEFAULT '',
  link_url   VARCHAR(255) NOT NULL DEFAULT '',
  is_active  TINYINT(1)   NOT NULL DEFAULT 1,
  updated_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Анхны мэдэгдэл байхгүй бол үүсгэх
$check = mysqli_fetch_row(mysqli_query($mysqli, "SELECT COUNT(*) FROM announcements"));
if ($check[0] == 0) {
    mysqli_query($mysqli, "INSERT INTO announcements (title, body, link_text, link_url, is_active) VALUES (
        'LuxHorloge-д тавтай морилно уу',
        'Дэлхийн хамгийн шилдэг тансаг цагнуудын цуглуулгыг бид танд санал болгож байна.',
        'Цуглуулга үзэх',
        '/watch/collection.php',
        1
    )");
}

$success = '';
$error   = '';

// Хадгалах
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $title     = trim($_POST['title'] ?? '');
    $body      = trim($_POST['body'] ?? '');
    $link_text = trim($_POST['link_text'] ?? '');
    $link_url  = trim($_POST['link_url'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    $stmt = mysqli_prepare($mysqli,
        "UPDATE announcements SET title=?, body=?, link_text=?, link_url=?, is_active=? WHERE id=1"
    );
    mysqli_stmt_bind_param($stmt, 'ssssi', $title, $body, $link_text, $link_url, $is_active);
    if (mysqli_stmt_execute($stmt)) {
        $success = 'Мэдэгдэл амжилттай хадгалагдлаа!';
    } else {
        $error = 'Хадгалахад алдаа гарлаа: ' . mysqli_error($mysqli);
    }
}

// Одоогийн утгыг татах
$ann = mysqli_fetch_assoc(mysqli_query($mysqli, "SELECT * FROM announcements WHERE id=1 LIMIT 1"));

include 'admin_header.php';
?>

<div>

    <div style="margin-bottom:32px;">
      <p style="font-size:.72rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--muted);margin-bottom:8px;">Нүүр хуудас</p>
      <h1 style="font-family:'Cormorant',serif;font-size:2rem;font-weight:700;">Мэдэгдлийн блок засах</h1>
    </div>

    <?php if ($success): ?>
      <div style="background:rgba(46,204,113,.1);border:1px solid rgba(46,204,113,.4);color:#27ae60;padding:14px 18px;border-radius:6px;margin-bottom:24px;font-size:.9rem;">
        ✓ <?php echo htmlspecialchars($success); ?>
      </div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div style="background:rgba(224,85,85,.1);border:1px solid rgba(224,85,85,.3);color:#e05555;padding:14px 18px;border-radius:6px;margin-bottom:24px;font-size:.9rem;">
        ⚠ <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <!-- Урьдчилан харах -->
    <div style="margin-bottom:32px;">
      <p style="font-size:.65rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-bottom:12px;">Урьдчилан харах</p>
      <div id="preview-box" style="background:#f4f4f2;border:2px dashed var(--border);border-radius:8px;padding:40px;text-align:center;">
        <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:#999;margin-bottom:12px;">LuxHorloge</div>
        <h2 id="prev-title" style="font-family:'Cormorant',serif;font-size:2rem;font-weight:300;color:#111;margin-bottom:12px;"><?php echo htmlspecialchars($ann['title'] ?? ''); ?></h2>
        <p id="prev-body" style="color:#666;font-size:.9rem;line-height:1.7;max-width:600px;margin:0 auto 20px;"><?php echo htmlspecialchars($ann['body'] ?? ''); ?></p>
        <span id="prev-link" style="display:inline-block;padding:10px 24px;background:#111;color:#fff;font-size:.72rem;letter-spacing:2px;text-transform:uppercase;border-radius:4px;"><?php echo htmlspecialchars($ann['link_text'] ?? ''); ?></span>
      </div>
    </div>

    <!-- Засах форм -->
    <div style="background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:32px;">
      <form method="post" style="display:flex;flex-direction:column;gap:22px;">

        <!-- Идэвхтэй эсэх -->
        <div style="display:flex;align-items:center;gap:12px;padding:16px;background:var(--bg2);border:1px solid var(--border);border-radius:6px;">
          <label class="toggle-switch" style="position:relative;display:inline-block;width:48px;height:26px;">
            <input type="checkbox" name="is_active" id="is_active" <?php if($ann['is_active']) echo 'checked'; ?>
              style="opacity:0;width:0;height:0;">
            <span style="position:absolute;cursor:pointer;top:0;left:0;right:0;bottom:0;background:<?php echo $ann['is_active'] ? '#2ecc71' : '#ccc'; ?>;border-radius:26px;transition:.3s;"
              id="toggle-bg">
              <span style="position:absolute;content:'';height:18px;width:18px;left:<?php echo $ann['is_active'] ? '26px' : '4px'; ?>;bottom:4px;background:#fff;border-radius:50%;transition:.3s;"
                id="toggle-knob"></span>
            </span>
          </label>
          <div>
            <div style="font-size:.78rem;font-weight:600;">Мэдэгдэл идэвхтэй</div>
            <div style="font-size:.72rem;color:var(--muted);">Унтраасан тохиолдолд нүүр хуудсанд харагдахгүй</div>
          </div>
        </div>

        <!-- Гарчиг -->
        <div>
          <label style="font-size:.65rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:8px;">Гарчиг</label>
          <input type="text" name="title" id="inp-title"
            value="<?php echo htmlspecialchars($ann['title'] ?? ''); ?>"
            placeholder="Мэдэгдлийн гарчиг..."
            oninput="document.getElementById('prev-title').textContent=this.value"
            style="width:100%;padding:11px 14px;background:#fff;border:1px solid var(--border);color:#111;font-family:'Josefin Sans',sans-serif;font-size:.9rem;outline:none;border-radius:4px;">
        </div>

        <!-- Тайлбар -->
        <div>
          <label style="font-size:.65rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:8px;">Тайлбар текст</label>
          <textarea name="body" id="inp-body" rows="4"
            placeholder="Мэдэгдлийн тайлбар текст..."
            oninput="document.getElementById('prev-body').textContent=this.value"
            style="width:100%;padding:11px 14px;background:#fff;border:1px solid var(--border);color:#111;font-family:'Josefin Sans',sans-serif;font-size:.9rem;outline:none;resize:vertical;border-radius:4px;"><?php echo htmlspecialchars($ann['body'] ?? ''); ?></textarea>
        </div>

        <!-- Товчны текст + холбоос -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
          <div>
            <label style="font-size:.65rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:8px;">Товчны текст</label>
            <input type="text" name="link_text" id="inp-link-text"
              value="<?php echo htmlspecialchars($ann['link_text'] ?? ''); ?>"
              placeholder="Цуглуулга үзэх"
              oninput="document.getElementById('prev-link').textContent=this.value"
              style="width:100%;padding:11px 14px;background:#fff;border:1px solid var(--border);color:#111;font-family:'Josefin Sans',sans-serif;font-size:.9rem;outline:none;border-radius:4px;">
          </div>
          <div>
            <label style="font-size:.65rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:8px;">Холбоосын хаяг (URL)</label>
            <input type="text" name="link_url"
              value="<?php echo htmlspecialchars($ann['link_url'] ?? ''); ?>"
              placeholder="/watch/collection.php"
              style="width:100%;padding:11px 14px;background:#fff;border:1px solid var(--border);color:#111;font-family:'Josefin Sans',sans-serif;font-size:.9rem;outline:none;border-radius:4px;">
          </div>
        </div>

        <div style="display:flex;gap:12px;align-items:center;padding-top:8px;">
          <button type="submit" name="save"
            style="padding:13px 32px;background:#111;color:#fff;font-weight:700;border:none;border-radius:4px;cursor:pointer;font-size:.72rem;letter-spacing:3px;text-transform:uppercase;font-family:'Josefin Sans',sans-serif;">
            💾 Хадгалах
          </button>
          <a href="/watch/index.php" target="_blank"
            style="padding:13px 24px;background:var(--bg2);border:1px solid var(--border);color:var(--text);border-radius:4px;font-size:.72rem;letter-spacing:2px;text-transform:uppercase;text-decoration:none;font-family:'Josefin Sans',sans-serif;">
            👁 Нүүр харах →
          </a>
          <?php if ($ann): ?>
            <span style="font-size:.75rem;color:var(--muted);">
              Сүүлд зассан: <?php echo date('Y.m.d H:i', strtotime($ann['updated_at'])); ?>
            </span>
          <?php endif; ?>
        </div>

      </form>
    </div>

  </div>
</div>

<script>
// Toggle switch live update
document.getElementById('is_active').addEventListener('change', function() {
  const bg    = document.getElementById('toggle-bg');
  const knob  = document.getElementById('toggle-knob');
  const prev  = document.getElementById('preview-box');
  if (this.checked) {
    bg.style.background = '#2ecc71';
    knob.style.left = '26px';
    prev.style.opacity = '1';
  } else {
    bg.style.background = '#ccc';
    knob.style.left = '4px';
    prev.style.opacity = '0.4';
  }
});
<?php if (!$ann['is_active']): ?>
document.getElementById('preview-box').style.opacity = '0.4';
<?php endif; ?>
</script>

<?php include 'admin_footer.php'; ?>
