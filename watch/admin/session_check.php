<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Session Check</title>
    <style>
        body { background: #1a1a2e; color: #fff; font-family: monospace; padding: 20px; }
        .box { background: rgba(255,255,255,.05); padding: 20px; border-radius: 10px; margin: 10px 0; }
        h2 { color: #c9a84c; }
        .success { color: #4caf50; }
        .error { color: #ff6b6b; }
        pre { background: #000; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>🔍 Session мэдээлэл</h2>
    
    <div class="box">
        <p><strong>Session ID:</strong> <?php echo session_id() ?: '<span class="error">Байхгүй</span>'; ?></p>
        <p><strong>Session save path:</strong> <?php echo session_save_path(); ?></p>
        <p><strong>Session status:</strong> 
            <?php 
            $status = session_status();
            if ($status === PHP_SESSION_DISABLED) echo "Disabled";
            elseif ($status === PHP_SESSION_NONE) echo "None";
            elseif ($status === PHP_SESSION_ACTIVE) echo "<span class='success'>Active</span>";
            ?>
        </p>
    </div>
    
    <div class="box">
        <h3>Session data:</h3>
        <pre><?php print_r($_SESSION); ?></pre>
    </div>
    
    <div class="box">
        <p><strong>admin_logged байгаа эсэх:</strong> 
            <?php 
            if (isset($_SESSION['admin_logged'])) {
                echo "<span class='success'>✓ Байна</span> (" . ($_SESSION['admin_logged'] ? 'true' : 'false') . ")";
            } else {
                echo "<span class='error'>✗ Байхгүй</span>";
            }
            ?>
        </p>
        <p><strong>admin_user байгаа эсэх:</strong> 
            <?php 
            if (isset($_SESSION['admin_user'])) {
                echo "<span class='success'>✓ Байна</span> (" . $_SESSION['admin_user'] . ")";
            } else {
                echo "<span class='error'>✗ Байхгүй</span>";
            }
            ?>
        </p>
    </div>
    
    <div class="box">
        <a href="dashboard.php" style="color: #c9a84c;">➡️ Dashboard руу очих</a><br>
        <a href="login.php" style="color: #ff6b6b;">⬅️ Login хуудас руу буцах</a>
    </div>
</body>
</html>