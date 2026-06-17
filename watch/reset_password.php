<?php
require_once 'includes/db.php';
if (session_status() == PHP_SESSION_NONE) session_start();
require_once 'includes/lang.php';

$token   = trim($_GET['token'] ?? '');
$error   = '';
$success = '';
$valid   = false;
$email   = '';

if (empty($token)) {
    $error = $t['rp_no_token'];
} else {
    mysqli_query($mysqli, "CREATE TABLE IF NOT EXISTS password_resets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL,
        token VARCHAR(64) NOT NULL,
        expires_at DATETIME NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $stmt = mysqli_prepare($mysqli,
        "SELECT email FROM password_resets WHERE token=? AND expires_at > UTC_TIMESTAMP() LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, 's', $token);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($row) {
        $valid = true;
        $email = $row['email'];
    } else {
        $error = $t['rp_expired'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $valid) {
    $pass  = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';

    if (strlen($pass) < 6) {
        $error = $t['rp_err_len'];
    } elseif ($pass !== $pass2) {
        $error = $t['rp_err_match'];
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $upd  = mysqli_prepare($mysqli, "UPDATE users SET password=? WHERE email=?");
        mysqli_stmt_bind_param($upd, 'ss', $hash, $email);
        mysqli_stmt_execute($upd);
        $del = mysqli_prepare($mysqli, "DELETE FROM password_resets WHERE email=?");
        mysqli_stmt_bind_param($del, 's', $email);
        mysqli_stmt_execute($del);
        $success = $t['rp_success'];
        $valid   = false;
    }
}

include 'includes/header.php';
$is = "width:100%;padding:12px 14px;background:#fff;border:1px solid var(--border);color:#111;font-family:'Josefin Sans',sans-serif;font-size:.9rem;outline:none;";
?>

<section class="container" style="min-height:70vh;display:flex;align-items:center;justify-content:center;padding:100px 0 60px;">
  <div style="width:100%;max-width:420px;">

    <div style="text-align:center;margin-bottom:36px;">
      <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--accent);margin-bottom:12px;">Account</div>
      <h2 style="font-family:'Cormorant',serif;font-size:2.4rem;font-weight:300;"><?php echo $t['rp_title']; ?></h2>
      <div style="width:40px;height:2px;background:var(--accent);margin:12px auto 0;"></div>
    </div>

    <?php if ($success): ?>
      <div style="background:#f0faf5;border:1px solid #b7e4cc;color:#1a7a45;padding:14px 18px;margin-bottom:24px;font-size:.85rem;text-align:center;border-radius:4px;">
        ✓ <?php echo htmlspecialchars($success); ?>
        <br><a href="/watch/login.php" style="color:var(--accent);font-weight:600;"><?php echo $t['rp_login']; ?></a>
      </div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div style="background:#fff5f5;border:1px solid #fcc;color:#c0392b;padding:14px 18px;margin-bottom:24px;font-size:.85rem;border-radius:4px;">
        ⚠ <?php echo htmlspecialchars($error); ?>
        <br><a href="/watch/forgot_password.php" style="color:var(--accent);"><?php echo $t['rp_retry']; ?></a>
      </div>
    <?php endif; ?>

    <?php if ($valid): ?>
    <div style="background:#fff;border:1px solid var(--border);padding:40px 36px;">
      <form method="post" style="display:flex;flex-direction:column;gap:16px;">
        <div>
          <label style="font-size:.65rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:8px;"><?php echo $t['rp_new_pass']; ?></label>
          <input type="password" name="password" required placeholder="••••••" style="<?php echo $is; ?>"
            onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='var(--border)'">
        </div>
        <div>
          <label style="font-size:.65rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:8px;"><?php echo $t['rp_confirm']; ?></label>
          <input type="password" name="password2" required placeholder="••••••" style="<?php echo $is; ?>"
            onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='var(--border)'">
        </div>
        <button type="submit" class="btn" style="width:100%;justify-content:center;padding:14px;font-size:.72rem;letter-spacing:3px;">
          <?php echo $t['rp_submit']; ?>
        </button>
      </form>
    </div>
    <?php endif; ?>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
