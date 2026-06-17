<?php
require_once 'includes/db.php';
if (session_status() == PHP_SESSION_NONE) session_start();
require_once 'includes/lang.php';

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = $t['fp_err'];
    } else {
        $stmt = mysqli_prepare($mysqli, "SELECT id FROM users WHERE email=? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $token   = bin2hex(random_bytes(32));
            $expires = gmdate('Y-m-d H:i:s', strtotime('+1 hour'));

            mysqli_query($mysqli, "CREATE TABLE IF NOT EXISTS password_resets (
                id INT AUTO_INCREMENT PRIMARY KEY,
                email VARCHAR(255) NOT NULL,
                token VARCHAR(64) NOT NULL,
                expires_at DATETIME NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $del = mysqli_prepare($mysqli, "DELETE FROM password_resets WHERE email=?");
            mysqli_stmt_bind_param($del, 's', $email);
            mysqli_stmt_execute($del);

            $ins = mysqli_prepare($mysqli,
                "INSERT INTO password_resets (email, token, expires_at) VALUES (?,?,?)"
            );
            mysqli_stmt_bind_param($ins, 'sss', $email, $token, $expires);
            mysqli_stmt_execute($ins);

            $reset_link = "http://" . $_SERVER['HTTP_HOST'] . "/watch/reset_password.php?token=" . $token;

            $subject = "LuxHorloge — " . ($lang === 'en' ? "Password Reset" : "Нууц үг сэргээх");
            $message = "
            <html><body style='font-family:Arial,sans-serif;background:#f8f7f5;padding:40px;'>
              <div style='max-width:500px;margin:auto;background:#fff;padding:40px;border:1px solid #e0ddd8;'>
                <h2 style='font-family:Georgia,serif;letter-spacing:4px;text-transform:uppercase;margin-bottom:20px;'>LUXHORLOGE</h2>
                <p style='margin-bottom:20px;'>" . ($lang === 'en' ? "Click the button below to reset your password:" : "Доорх товчийг дарж нууц үгээ солиорой:") . "</p>
                <a href='{$reset_link}'
                   style='display:inline-block;padding:14px 32px;background:#111;color:#fff;text-decoration:none;font-size:13px;letter-spacing:2px;text-transform:uppercase;'>
                  " . ($lang === 'en' ? "RESET PASSWORD" : "НУУЦ ҮГ СОЛИХ") . "
                </a>
                <p style='color:#888;font-size:13px;margin-top:20px;'>" . ($lang === 'en' ? "This link expires in 1 hour." : "Энэ холбоос 1 цагийн дотор хүчинтэй.") . "</p>
              </div>
            </body></html>";

            require_once 'includes/mailer.php';
            sendMail($email, $subject, $message);
        }

        $success = $t['fp_success'];
    }
}

include 'includes/header.php';
$is = "width:100%;padding:12px 14px;background:#fff;border:1px solid var(--border);color:#111;font-family:'Josefin Sans',sans-serif;font-size:.9rem;outline:none;";
?>

<section class="container" style="min-height:70vh;display:flex;align-items:center;justify-content:center;padding:100px 0 60px;">
  <div style="width:100%;max-width:420px;">

    <div style="text-align:center;margin-bottom:36px;">
      <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--accent);margin-bottom:12px;"><?php echo $t['fp_eyebrow']; ?></div>
      <h2 style="font-family:'Cormorant',serif;font-size:2.4rem;font-weight:300;"><?php echo $t['fp_title']; ?></h2>
      <div style="width:40px;height:2px;background:var(--accent);margin:12px auto 0;"></div>
    </div>

    <?php if ($success): ?>
      <div style="background:#f0faf5;border:1px solid #b7e4cc;color:#1a7a45;padding:14px 18px;margin-bottom:24px;font-size:.85rem;text-align:center;border-radius:4px;">
        ✓ <?php echo htmlspecialchars($success); ?>
      </div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div style="background:#fff5f5;border:1px solid #fcc;color:#c0392b;padding:14px 18px;margin-bottom:24px;font-size:.85rem;border-radius:4px;">
        ⚠ <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <?php if (!$success): ?>
    <div style="background:#fff;border:1px solid var(--border);padding:40px 36px;">
      <p style="color:var(--muted);font-size:.85rem;margin-bottom:24px;line-height:1.6;"><?php echo $t['fp_desc']; ?></p>
      <form method="post" style="display:flex;flex-direction:column;gap:16px;">
        <div>
          <label style="font-size:.65rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:8px;"><?php echo $t['fp_email']; ?></label>
          <input type="email" name="email" required placeholder="example@mail.com"
            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
            style="<?php echo $is; ?>"
            onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='var(--border)'">
        </div>
        <button type="submit" class="btn" style="width:100%;justify-content:center;padding:14px;font-size:.72rem;letter-spacing:3px;">
          <?php echo $t['fp_submit']; ?>
        </button>
        <p style="text-align:center;color:var(--muted);font-size:.78rem;">
          <a href="/watch/login.php" style="color:var(--accent);text-decoration:none;"><?php echo $t['fp_back']; ?></a>
        </p>
      </form>
    </div>
    <?php endif; ?>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
