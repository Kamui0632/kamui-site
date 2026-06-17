<?php
require_once 'includes/db.php';
if (session_status() == PHP_SESSION_NONE) session_start();
require_once 'includes/lang.php';

if (isset($_SESSION['user_id'])) {
    header('Location: /watch/profile.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $pass     = $_POST['password'] ?? '';
    $pass2    = $_POST['password2'] ?? '';

    if (strlen($username) < 3 || strlen($username) > 20) {
        $error = $t['reg_err_len'];
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = $t['reg_err_email'];
    } elseif (strlen($pass) < 6) {
        $error = $t['reg_err_pass6'];
    } elseif ($pass !== $pass2) {
        $error = $t['reg_err_match'];
    } else {
        $check = mysqli_prepare($mysqli, "SELECT id FROM users WHERE username=? OR email=?");
        mysqli_stmt_bind_param($check, 'ss', $username, $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = $t['reg_err_exists'];
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($mysqli,
                "INSERT INTO users (username, email, password, role) VALUES (?,?,?,'customer')"
            );
            mysqli_stmt_bind_param($stmt, 'sss', $username, $email, $hash);
            if (mysqli_stmt_execute($stmt)) {
                $uid = mysqli_insert_id($mysqli);
                $_SESSION['user_id']   = $uid;
                $_SESSION['user_name'] = $username;
                header('Location: /watch/profile.php');
                exit;
            } else {
                $error = $t['reg_err_fail'];
            }
        }
    }
}

include 'includes/header.php';
$is = "width:100%;padding:12px 14px;background:#fff;border:1px solid var(--border);color:#111;font-family:'Josefin Sans',sans-serif;font-size:.9rem;outline:none;transition:border-color .2s;";
$ls = "font-size:.68rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--text2);display:block;margin-bottom:8px;";
?>

<section class="container" style="min-height:70vh;display:flex;align-items:center;justify-content:center;padding:100px 0 60px;">
  <div style="width:100%;max-width:420px;">

    <div style="text-align:center;margin-bottom:36px;">
      <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--accent);margin-bottom:12px;"><?php echo $t['reg_eyebrow']; ?></div>
      <h2 style="font-family:'Cormorant',serif;font-size:2.4rem;font-weight:300;"><?php echo $t['reg_title']; ?></h2>
      <div style="width:40px;height:2px;background:var(--accent);margin:12px auto 0;"></div>
    </div>

    <?php if ($error): ?>
      <div style="background:#fff5f5;border:1px solid #fcc;color:#c0392b;padding:12px 16px;margin-bottom:20px;font-size:.85rem;">
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <div style="background:#fff;border:1px solid var(--border);padding:40px 36px;">
      <form method="post" style="display:flex;flex-direction:column;gap:20px;">

        <div>
          <label style="<?php echo $ls; ?>"><?php echo $t['reg_user_label']; ?></label>
          <input type="text" name="username" required placeholder="batbayar123"
            value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
            style="<?php echo $is; ?>"
            onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='var(--border)'">
        </div>

        <div>
          <label style="<?php echo $ls; ?>"><?php echo $t['reg_email']; ?></label>
          <input type="email" name="email" required placeholder="example@mail.com"
            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
            style="<?php echo $is; ?>"
            onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='var(--border)'">
        </div>

        <div>
          <label style="<?php echo $ls; ?>"><?php echo $t['reg_pass']; ?></label>
          <input type="password" name="password" required placeholder="••••••"
            style="<?php echo $is; ?>"
            onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='var(--border)'">
        </div>

        <div>
          <label style="<?php echo $ls; ?>"><?php echo $t['reg_pass2']; ?></label>
          <input type="password" name="password2" required placeholder="••••••"
            style="<?php echo $is; ?>"
            onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='var(--border)'">
        </div>

        <button type="submit" class="btn" style="width:100%;justify-content:center;padding:14px;font-size:.72rem;letter-spacing:3px;">
          <?php echo $t['reg_btn']; ?>
        </button>

        <p style="text-align:center;color:var(--muted);font-size:.78rem;">
          <?php echo $t['reg_have']; ?>
          <a href="/watch/login.php" style="color:var(--accent);text-decoration:none;font-weight:600;"><?php echo $t['reg_signin']; ?></a>
        </p>

      </form>
    </div>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
