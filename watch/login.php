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
    $pass     = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($mysqli,
        "SELECT id, username, password, role FROM users WHERE username=? OR email=? LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, 'ss', $username, $username);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($user && password_verify($pass, $user['password'])) {
        session_regenerate_id(true);
        if ($user['role'] === 'admin') {
            $_SESSION['admin_logged'] = true;
            $_SESSION['admin_user']   = $user['username'];
            header('Location: /watch/admin/dashboard.php');
        } else {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['username'];
            header('Location: /watch/profile.php');
        }
        exit;
    } else {
        $error = $t['login_err'];
    }
}

include 'includes/header.php';
$is = "width:100%;padding:12px 14px;background:#fff;border:1px solid var(--border);color:#111;font-family:'Josefin Sans',sans-serif;font-size:.9rem;outline:none;transition:border-color .2s;";
$ls = "font-size:.68rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--text2);display:block;margin-bottom:8px;";
?>

<section class="container" style="min-height:70vh;display:flex;align-items:center;justify-content:center;padding:100px 0 60px;">
  <div style="width:100%;max-width:420px;">

    <div style="text-align:center;margin-bottom:36px;">
      <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--accent);margin-bottom:12px;"><?php echo $t['login_eyebrow']; ?></div>
      <h2 style="font-family:'Cormorant',serif;font-size:2.4rem;font-weight:300;"><?php echo $t['login_title']; ?></h2>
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
          <label style="<?php echo $ls; ?>"><?php echo $t['login_user_label']; ?></label>
          <input type="text" name="username" required
            placeholder="<?php echo htmlspecialchars($t['login_user_ph']); ?>"
            value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
            style="<?php echo $is; ?>"
            onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='var(--border)'">
        </div>

        <div>
          <label style="<?php echo $ls; ?>"><?php echo $t['login_pass_label']; ?></label>
          <div style="position:relative;">
            <input type="password" name="password" id="passInput" required
              placeholder="••••••"
              style="<?php echo $is; ?>padding-right:44px;"
              onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='var(--border)'">
            <button type="button" onclick="togglePass()"
              style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--muted);cursor:pointer;font-size:.85rem;padding:4px;">👁</button>
          </div>
        </div>

        <button type="submit" class="btn" style="width:100%;justify-content:center;padding:14px;font-size:.72rem;letter-spacing:3px;">
          <?php echo $t['login_btn']; ?>
        </button>

        <p style="text-align:center;color:var(--muted);font-size:.78rem;margin-top:-8px;">
          <a href="/watch/forgot_password.php" style="color:var(--accent);text-decoration:none;"><?php echo $t['login_forgot']; ?></a>
        </p>

        <p style="text-align:center;color:var(--muted);font-size:.78rem;">
          <?php echo $t['login_no_account']; ?>
          <a href="/watch/register.php" style="color:var(--accent);text-decoration:none;font-weight:600;"><?php echo $t['login_create']; ?></a>
        </p>

      </form>
    </div>

  </div>
</section>

<script>
function togglePass() {
  const p = document.getElementById('passInput');
  p.type = p.type === 'password' ? 'text' : 'password';
}
</script>

<?php include 'includes/footer.php'; ?>
