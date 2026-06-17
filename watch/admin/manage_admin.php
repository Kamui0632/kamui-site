<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}

$success = '';
$error   = '';

// Шинэ admin нэмэх
if (isset($_POST['add_admin'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $email    = trim($_POST['email'] ?? '');

    if (strlen($username) < 3) {
        $error = "Username 3+ тэмдэгт байна.";
    } elseif (strlen($password) < 6) {
        $error = "Нууц үг 6+ тэмдэгт байна.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($mysqli,
            "INSERT INTO users (username, email, password, role) VALUES (?,?,?,'admin')
             ON DUPLICATE KEY UPDATE password=?, role='admin'"
        );
        mysqli_stmt_bind_param($stmt, 'ssss', $username, $email, $hash, $hash);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Admin '{$username}' амжилттай нэмэгдлээ!";
        } else {
            $error = "Алдаа: " . mysqli_error($mysqli);
        }
    }
}

// Нууц үг солих
if (isset($_POST['change_pass'])) {
    $uid      = intval($_POST['user_id']);
    $newpass  = $_POST['new_password'] ?? '';
    if (strlen($newpass) < 6) {
        $error = "Нууц үг 6+ тэмдэгт байна.";
    } else {
        $hash = password_hash($newpass, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($mysqli, "UPDATE users SET password=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, 'si', $hash, $uid);
        mysqli_stmt_execute($stmt) ? $success = "Нууц үг амжилттай солигдлоо!" : $error = mysqli_error($mysqli);
    }
}

// Устгах
if (isset($_GET['delete'])) {
    $uid = intval($_GET['delete']);
    mysqli_query($mysqli, "DELETE FROM users WHERE id={$uid} AND role='admin'");
    header('Location: manage_admin.php');
    exit;
}

// Бүх adminуудыг татах
$admins = mysqli_fetch_all(
    mysqli_query($mysqli, "SELECT id, username, email, created_at FROM users WHERE role='admin' ORDER BY id"),
    MYSQLI_ASSOC
);

include 'admin_header.php';

$input_style = "width:100%;padding:11px 14px;background:#fff;border:1px solid var(--border);color:#111;font-family:'Josefin Sans',sans-serif;font-size:.88rem;outline:none;";
$label_style = "font-size:.65rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:8px;";
?>

<div>

    <?php if ($success): ?>
      <div style="background:#f0faf5;border:1px solid #b7e4cc;color:#1a7a45;padding:14px 18px;margin-bottom:24px;font-size:.85rem;">
        ✓ <?php echo htmlspecialchars($success); ?>
      </div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div style="background:#fff5f5;border:1px solid #fcc;color:var(--accent);padding:14px 18px;margin-bottom:24px;font-size:.85rem;">
        ⚠ <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:40px;">

      <!-- Шинэ admin нэмэх -->
      <div style="background:var(--bg);border:1px solid var(--border);padding:32px;">
        <h3 style="font-family:'Cormorant',serif;font-size:1.4rem;margin-bottom:24px;">Add New Admin</h3>
        <form method="post" style="display:flex;flex-direction:column;gap:16px;">
          <div>
            <label style="<?php echo $label_style; ?>">Username *</label>
            <input type="text" name="username" required placeholder="newadmin"
              style="<?php echo $input_style; ?>"
              onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='var(--border)'">
          </div>
          <div>
            <label style="<?php echo $label_style; ?>">Email</label>
            <input type="email" name="email" placeholder="admin@example.com"
              style="<?php echo $input_style; ?>"
              onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='var(--border)'">
          </div>
          <div>
            <label style="<?php echo $label_style; ?>">Password *</label>
            <input type="password" name="password" required placeholder="••••••"
              style="<?php echo $input_style; ?>"
              onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='var(--border)'">
          </div>
          <button type="submit" name="add_admin" class="btn" style="font-size:.72rem;letter-spacing:2px;">
            ADD ADMIN
          </button>
        </form>
      </div>

      <!-- Нууц үг солих -->
      <div style="background:var(--bg);border:1px solid var(--border);padding:32px;">
        <h3 style="font-family:'Cormorant',serif;font-size:1.4rem;margin-bottom:24px;">Change Password</h3>
        <form method="post" style="display:flex;flex-direction:column;gap:16px;">
          <div>
            <label style="<?php echo $label_style; ?>">Admin сонгох *</label>
            <select name="user_id" required style="<?php echo $input_style; ?>"
              onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='var(--border)'">
              <option value="">— Сонгох —</option>
              <?php foreach ($admins as $a): ?>
              <option value="<?php echo $a['id']; ?>"><?php echo htmlspecialchars($a['username']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label style="<?php echo $label_style; ?>">Шинэ нууц үг *</label>
            <input type="password" name="new_password" required placeholder="••••••"
              style="<?php echo $input_style; ?>"
              onfocus="this.style.borderColor='#111'" onblur="this.style.borderColor='var(--border)'">
          </div>
          <button type="submit" name="change_pass" class="btn" style="font-size:.72rem;letter-spacing:2px;">
            CHANGE PASSWORD
          </button>
        </form>
      </div>

    </div>

    <!-- Admin жагсаалт -->
    <div style="background:var(--bg);border:1px solid var(--border);padding:32px;">
      <h3 style="font-family:'Cormorant',serif;font-size:1.4rem;margin-bottom:24px;">Admin Users</h3>
      <table class="table">
        <thead>
          <tr>
            <th>#</th>
            <th>Username</th>
            <th>Email</th>
            <th>Created</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($admins as $a): ?>
          <tr>
            <td><?php echo $a['id']; ?></td>
            <td style="font-weight:600;"><?php echo htmlspecialchars($a['username']); ?></td>
            <td><?php echo htmlspecialchars($a['email']); ?></td>
            <td style="color:var(--muted);font-size:.82rem;"><?php echo date('Y.m.d', strtotime($a['created_at'])); ?></td>
            <td>
              <a href="manage_admin.php?delete=<?php echo $a['id']; ?>"
                onclick="return confirm('Устгах уу?')"
                style="color:var(--accent);text-decoration:none;font-size:.72rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;">
                DELETE
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

</div>

<?php include 'admin_footer.php'; ?>