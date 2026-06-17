<?php include 'includes/header.php'; ?>

<section class="container" style="padding:120px 0 80px;">

  <!-- Hero -->
  <div style="max-width:800px;margin:0 auto 80px;text-align:center;">
    <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--accent);margin-bottom:16px;"><?php echo $t['ap_eyebrow']; ?></div>
    <h1 style="font-family:'Cormorant',serif;font-size:3.5rem;font-weight:300;line-height:1.1;margin-bottom:20px;"><?php echo $t['ap_title']; ?></h1>
    <div style="width:40px;height:2px;background:var(--accent);margin:0 auto 24px;"></div>
    <p style="color:var(--text2);font-size:1rem;line-height:1.8;max-width:600px;margin:auto;"><?php echo $t['ap_desc']; ?></p>
  </div>

  <!-- 3 columns -->
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:2px;margin-bottom:80px;">

    <div style="background:var(--bg2);padding:48px 36px;">
      <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--accent);margin-bottom:16px;"><?php echo $t['ap_h1']; ?></div>
      <h3 style="font-family:'Cormorant',serif;font-size:1.8rem;font-weight:300;margin-bottom:16px;"><?php echo $t['ap_h1_title']; ?></h3>
      <p style="color:var(--text2);font-size:.88rem;line-height:1.8;"><?php echo $t['ap_h1_desc']; ?></p>
    </div>

    <div style="background:var(--text);padding:48px 36px;">
      <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:rgba(255,255,255,.4);margin-bottom:16px;"><?php echo $t['ap_h2']; ?></div>
      <h3 style="font-family:'Cormorant',serif;font-size:1.8rem;font-weight:300;margin-bottom:16px;color:#fff;"><?php echo $t['ap_h2_title']; ?></h3>
      <p style="color:rgba(255,255,255,.6);font-size:.88rem;line-height:1.8;"><?php echo $t['ap_h2_desc']; ?></p>
    </div>

    <div style="background:var(--bg2);padding:48px 36px;">
      <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--accent);margin-bottom:16px;"><?php echo $t['ap_h3']; ?></div>
      <h3 style="font-family:'Cormorant',serif;font-size:1.8rem;font-weight:300;margin-bottom:16px;"><?php echo $t['ap_h3_title']; ?></h3>
      <p style="color:var(--text2);font-size:.88rem;line-height:1.8;"><?php echo $t['ap_h3_desc']; ?></p>
    </div>

  </div>

  <!-- Stats -->
  <div style="display:grid;grid-template-columns:repeat(4,1fr);border:1px solid var(--border);margin-bottom:80px;">
    <?php
    $stats = [
      ['100+', $t['ap_s1']],
      ['3',    $t['ap_s2']],
      ['2',    $t['ap_s3']],
      ['Swiss',$t['ap_s4']],
    ];
    foreach ($stats as $i => $s): ?>
    <div style="padding:40px 24px;text-align:center;<?php echo $i < 3 ? 'border-right:1px solid var(--border);' : ''; ?>">
      <div style="font-family:'Cormorant',serif;font-size:2.8rem;font-weight:700;color:var(--text);margin-bottom:6px;"><?php echo $s[0]; ?></div>
      <div style="font-size:.68rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);"><?php echo $s[1]; ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- CTA -->
  <div style="text-align:center;padding:60px;background:var(--bg2);border:1px solid var(--border);">
    <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--accent);margin-bottom:16px;"><?php echo $t['ap_cta_ey']; ?></div>
    <h2 style="font-family:'Cormorant',serif;font-size:2.4rem;font-weight:300;margin-bottom:20px;"><?php echo $t['ap_cta_title']; ?></h2>
    <a href="/watch/collection.php" class="btn"><?php echo $t['ap_cta_btn']; ?></a>
  </div>

</section>

<?php include 'includes/footer.php'; ?>
