<?php
require_once 'includes/db.php';
if (session_status() == PHP_SESSION_NONE) session_start();
require_once 'includes/lang.php';

$error = '';
$items = [];
$total = 0.0;

if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
    $res = mysqli_query($mysqli, "SELECT * FROM products WHERE id IN ({$ids})");
    while ($row = mysqli_fetch_assoc($res)) {
        $row['quantity'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['quantity'] * $row['price'];
        $total += $row['subtotal'];
        $items[] = $row;
    }
}

// ── POST боловсруулалт header()-ийн ӨМНӨ байх ёстой ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (empty($items)) {
        $error = $t['checkout_err_empty'];
    } elseif (empty($name) || empty($email) || empty($address)) {
        $error = $t['checkout_err_fields'];
    } else {
        $stmt = mysqli_prepare($mysqli,
            "INSERT INTO orders (customer_name, email, address, total_price, order_date) VALUES (?,?,?,?,NOW())"
        );
        mysqli_stmt_bind_param($stmt, 'sssd', $name, $email, $address, $total);

        if (!mysqli_stmt_execute($stmt)) {
            $error = "DB error: " . mysqli_stmt_error($stmt);
        } else {
            $order_id = mysqli_insert_id($mysqli);

            $stmt2 = mysqli_prepare($mysqli,
                "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)"
            );
            foreach ($items as $it) {
                $qty   = intval($it['quantity']);
                $pid   = intval($it['id']);
                $price = floatval($it['price']);
                mysqli_stmt_bind_param($stmt2, 'iiid', $order_id, $pid, $qty, $price);
                mysqli_stmt_execute($stmt2);
            }

            unset($_SESSION['cart']);
            header("Location: /watch/thankyou.php?order={$order_id}");
            exit;
        }
    }
}

include 'includes/header.php';

$qr_account = "1165186622";
$qr_name    = "Hadbaatar";
$qr_bank    = "Golomt Bank";
$qr_text    = urlencode("Account: {$qr_account} | Bank: {$qr_bank} | Total: $" . number_format($total, 2));
$qr_url     = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={$qr_text}";
?>

<section class="container" style="padding-top:32px;padding-bottom:60px;">
  <h2 style="margin-bottom:28px;"><?php echo $t['checkout_title']; ?></h2>

  <?php if ($error): ?>
    <div style="background:rgba(224,85,85,.08);border:1px solid rgba(224,85,85,.3);color:#e05555;padding:12px 16px;border-radius:6px;margin-bottom:20px;">
      ⚠ <?php echo htmlspecialchars($error); ?>
    </div>
  <?php endif; ?>

  <?php if (empty($items)): ?>
    <div style="text-align:center;padding:60px;color:var(--muted);">
      <?php echo $t['checkout_empty']; ?>
      <br><br><a href="/watch/collection.php" class="btn"><?php echo $t['cart_view']; ?></a>
    </div>
  <?php else: ?>

  <div style="display:grid;grid-template-columns:1fr 400px;gap:32px;align-items:start;">

    <!-- Form -->
    <div style="background:var(--bg2);border:1px solid var(--border);border-radius:8px;padding:32px;">
      <h3 style="margin-bottom:24px;font-size:.8rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--muted);">
        <?php echo $t['checkout_delivery']; ?>
      </h3>
      <form method="post" style="display:flex;flex-direction:column;gap:18px;">

        <div>
          <label style="font-size:.7rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:8px;"><?php echo $t['checkout_name']; ?> *</label>
          <input type="text" name="name" required
            value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
            style="width:100%;padding:11px 14px;background:#fff;border:1px solid var(--border);color:#111;font-family:'Josefin Sans',sans-serif;font-size:.9rem;outline:none;border-radius:4px;">
        </div>

        <div>
          <label style="font-size:.7rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:8px;"><?php echo $t['checkout_email']; ?> *</label>
          <input type="email" name="email" required
            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
            style="width:100%;padding:11px 14px;background:#fff;border:1px solid var(--border);color:#111;font-family:'Josefin Sans',sans-serif;font-size:.9rem;outline:none;border-radius:4px;">
        </div>

        <div>
          <label style="font-size:.7rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:8px;"><?php echo $t['checkout_address']; ?> *</label>
          <textarea name="address" required rows="3"
            style="width:100%;padding:11px 14px;background:#fff;border:1px solid var(--border);color:#111;font-family:'Josefin Sans',sans-serif;font-size:.9rem;outline:none;resize:vertical;border-radius:4px;"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
        </div>

        <!-- Order summary inside form -->
        <div style="border-top:1px solid var(--border);padding-top:20px;margin-top:4px;">
          <h4 style="font-size:.7rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-bottom:14px;"><?php echo $t['checkout_order_sum']; ?></h4>
          <?php foreach ($items as $it): ?>
          <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
            <span style="color:var(--text2);font-size:.88rem;"><?php echo htmlspecialchars($it['name']); ?> × <?php echo $it['quantity']; ?></span>
            <span style="color:var(--accent);font-weight:600;">$<?php echo number_format($it['subtotal'],2); ?></span>
          </div>
          <?php endforeach; ?>
          <div style="display:flex;justify-content:space-between;padding:16px 0 0;font-size:1.1rem;font-weight:700;">
            <span><?php echo $t['checkout_total']; ?></span>
            <span style="color:var(--accent);">$<?php echo number_format($total,2); ?></span>
          </div>
        </div>

        <button type="submit" class="btn"
          style="width:100%;justify-content:center;padding:14px;font-size:.72rem;letter-spacing:3px;margin-top:4px;">
          <?php echo $t['checkout_place_order']; ?> →
        </button>
      </form>
    </div>

    <!-- QR Payment -->
    <div style="background:var(--bg2);border:1px solid var(--border);border-radius:8px;padding:28px;text-align:center;">
      <h3 style="margin-bottom:6px;font-size:.8rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--muted);">
        <?php echo $t['checkout_qr_title']; ?>
      </h3>
      <p style="color:var(--muted);font-size:.85rem;margin-bottom:20px;"><?php echo $t['checkout_qr_desc']; ?></p>

      <img src="<?php echo $qr_url; ?>" alt="QR"
        style="width:180px;height:180px;border-radius:8px;background:#fff;padding:8px;border:1px solid var(--border);">

      <div style="margin-top:20px;text-align:left;background:#fff;border:1px solid var(--border);border-radius:8px;padding:16px;display:flex;flex-direction:column;gap:10px;">
        <div style="display:flex;justify-content:space-between;">
          <span style="color:var(--muted);font-size:.82rem;"><?php echo $t['checkout_bank']; ?></span>
          <span style="font-weight:600;font-size:.88rem;"><?php echo htmlspecialchars($qr_bank); ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;border-top:1px solid var(--border);padding-top:10px;">
          <span style="color:var(--muted);font-size:.82rem;"><?php echo $t['checkout_account']; ?></span>
          <span style="font-weight:600;font-size:.88rem;"><?php echo htmlspecialchars($qr_account); ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;border-top:1px solid var(--border);padding-top:10px;">
          <span style="color:var(--muted);font-size:.82rem;"><?php echo $t['checkout_recipient']; ?></span>
          <span style="font-weight:600;font-size:.88rem;"><?php echo htmlspecialchars($qr_name); ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;border-top:1px solid var(--border);padding-top:10px;">
          <span style="color:var(--muted);font-size:.82rem;"><?php echo $t['checkout_amount']; ?></span>
          <span style="font-weight:700;color:var(--accent);font-size:1.05rem;">$<?php echo number_format($total,2); ?></span>
        </div>
      </div>

      <p style="margin-top:14px;font-size:.78rem;color:var(--muted);line-height:1.5;">
        ⚠ <?php echo $t['checkout_qr_note']; ?>
      </p>
    </div>

  </div>
  <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
