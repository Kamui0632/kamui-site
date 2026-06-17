<?php
require_once 'includes/db.php';
if (session_status() == PHP_SESSION_NONE) session_start();

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'includes/lang.php';
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        $error = $t['ct_err_fields'];
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = $t['ct_err_email'];
    } else {
        $stmt = mysqli_prepare($mysqli,
            "INSERT INTO contact_messages (name, email, message) VALUES (?,?,?)"
        );
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $message);
            mysqli_stmt_execute($stmt);
        }
        $success = $t['ct_success'];
    }
}

include 'includes/header.php';
?>

<section class="container" style="min-height:70vh;display:flex;align-items:center;justify-content:center;padding:120px 0 80px;">
  <div style="width:100%;max-width:560px;">

    <div style="text-align:center;margin-bottom:40px;">
      <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--accent);margin-bottom:12px;">LuxHorloge</div>
      <h1 style="font-family:'Cormorant',serif;font-size:2.8rem;font-weight:300;margin-bottom:16px;"><?php echo $t['ct_title']; ?></h1>
      <div style="width:40px;height:2px;background:var(--accent);margin:0 auto 20px;"></div>
      <p style="color:var(--text2);font-size:.9rem;line-height:1.7;"><?php echo $t['ct_desc']; ?></p>
    </div>

    <?php if ($success): ?>
      <div style="background:#f0faf5;border:1px solid #b7e4cc;color:#1a7a45;padding:14px 18px;margin-bottom:24px;font-size:.88rem;text-align:center;border-radius:4px;">
        ✓ <?php echo htmlspecialchars($success); ?>
      </div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div style="background:#fff5f5;border:1px solid #fcc;color:#c0392b;padding:14px 18px;margin-bottom:24px;font-size:.88rem;border-radius:4px;">
        ⚠ <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <div style="background:var(--bg2);border:1px solid var(--border);padding:40px 36px;">
      <form method="post" style="display:flex;flex-direction:column;gap:20px;">

        <div>
          <label style="font-size:.68rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--text2);display:block;margin-bottom:8px;"><?php echo $t['ct_name']; ?></label>
          <input type="text" name="name" required
            value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
            style="width:100%;padding:12px 14px;background:#fff;border:1px solid var(--border);color:#111;font-family:'Josefin Sans',sans-serif;font-size:.9rem;outline:none;transition:border-color .2s;"
            onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='var(--border)'">
        </div>

        <div>
          <label style="font-size:.68rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--text2);display:block;margin-bottom:8px;"><?php echo $t['ct_email']; ?></label>
          <input type="email" name="email" required
            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
            style="width:100%;padding:12px 14px;background:#fff;border:1px solid var(--border);color:#111;font-family:'Josefin Sans',sans-serif;font-size:.9rem;outline:none;transition:border-color .2s;"
            onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='var(--border)'">
        </div>

        <div>
          <label style="font-size:.68rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--text2);display:block;margin-bottom:8px;"><?php echo $t['ct_message']; ?></label>
          <textarea name="message" required rows="5"
            style="width:100%;padding:12px 14px;background:#fff;border:1px solid var(--border);color:#111;font-family:'Josefin Sans',sans-serif;font-size:.9rem;outline:none;resize:vertical;transition:border-color .2s;"
            onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='var(--border)'"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
        </div>

        <button type="submit" class="btn" style="width:100%;justify-content:center;padding:14px;font-size:.72rem;letter-spacing:3px;">
          <?php echo $t['ct_submit']; ?> →
        </button>

      </form>
    </div>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
