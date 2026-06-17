<?php
require_once 'includes/db.php';
include 'includes/header.php';

$result = mysqli_query($mysqli, "SELECT * FROM products ORDER BY id DESC LIMIT 6");

// ── Мэдэгдлийн блок ──
mysqli_query($mysqli, "CREATE TABLE IF NOT EXISTS announcements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL DEFAULT '',
  body TEXT NOT NULL,
  link_text VARCHAR(100) NOT NULL DEFAULT '',
  link_url VARCHAR(255) NOT NULL DEFAULT '',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$chk = mysqli_fetch_row(mysqli_query($mysqli, "SELECT COUNT(*) FROM announcements"));
if ($chk[0] == 0) {
    mysqli_query($mysqli, "INSERT INTO announcements (title,body,link_text,link_url,is_active) VALUES (
        'LuxHorloge-д тавтай морилно уу',
        'Дэлхийн хамгийн шилдэг тансаг цагнуудын цуглуулгыг бид танд санал болгож байна. Швейцарийн урлаг, нарийн механизм, мөнхийн дизайн — бүх нэг газарт.',
        'Цуглуулга үзэх','/watch/collection.php',1)");
}
$ann = mysqli_fetch_assoc(mysqli_query($mysqli,
    "SELECT * FROM announcements WHERE id=1 AND is_active=1 LIMIT 1"));

// ── Hero видео тохиргоо ──
$hero_videos = [1 => null, 2 => null, 3 => null];
$vidChk = mysqli_query($mysqli, "SHOW TABLES LIKE 'hero_slides'");
if (mysqli_num_rows($vidChk) > 0) {
    $vres = mysqli_query($mysqli, "SELECT * FROM hero_slides WHERE is_active=1 AND video_file!='' ORDER BY slide_num");
    while ($v = mysqli_fetch_assoc($vres)) {
        $hero_videos[$v['slide_num']] = $v;
    }
}

// Helper: hero slide видео тэг үүсгэх
function heroVideo($v) {
    if (!$v || empty($v['video_file'])) return '';
    $poster = !empty($v['poster_file']) ? ' poster="/watch/images/'.htmlspecialchars($v['poster_file']).'"' : '';
    $src    = '/watch/images/'.htmlspecialchars($v['video_file']);
    return "<video class=\"hero-video\" autoplay muted loop playsinline{$poster}>
      <source src=\"{$src}\">
    </video>";
}
?>

<!-- ═══════ HERO SLIDER ═══════ -->
<div class="hero-slider" id="heroSlider">

  <div class="hero-slide active" <?php if(!$hero_videos[1]) echo "style=\"background-image:url('/watch/images/hero1.jpg');\""; ?>>
    <?php echo heroVideo($hero_videos[1]); ?>
    <div class="hero-content">
      <div class="hero-eyebrow"><?php echo $t['hero1_eyebrow']; ?></div>
      <h1 class="hero-title"><?php echo $t['hero1_title']; ?></h1>
      <p class="hero-subtitle"><?php echo $t['hero1_subtitle']; ?></p>
      <a href="collection.php" class="hero-cta"><span><?php echo $t['hero1_cta']; ?></span><span>→</span></a>
    </div>
  </div>

  <div class="hero-slide" <?php if(!$hero_videos[2]) echo "style=\"background-image:url('/watch/images/hero2.jpg');\""; ?>>
    <?php echo heroVideo($hero_videos[2]); ?>
    <div class="hero-content">
      <div class="hero-eyebrow"><?php echo $t['hero2_eyebrow']; ?></div>
      <h1 class="hero-title"><?php echo $t['hero2_title']; ?></h1>
      <p class="hero-subtitle"><?php echo $t['hero2_subtitle']; ?></p>
      <a href="collection.php?category=luxury" class="hero-cta"><span><?php echo $t['hero2_cta']; ?></span><span>→</span></a>
    </div>
  </div>

  <div class="hero-slide" <?php if(!$hero_videos[3]) echo "style=\"background-image:url('/watch/images/hero3.jpg');\""; ?>>
    <?php echo heroVideo($hero_videos[3]); ?>
    <div class="hero-content">
      <div class="hero-eyebrow"><?php echo $t['hero3_eyebrow']; ?></div>
      <h1 class="hero-title"><?php echo $t['hero3_title']; ?></h1>
      <p class="hero-subtitle"><?php echo $t['hero3_subtitle']; ?></p>
      <a href="collection.php?category=sport" class="hero-cta"><span><?php echo $t['hero3_cta']; ?></span><span>→</span></a>
    </div>
  </div>

  <button class="slider-arrow slider-prev" onclick="changeSlide(-1)">←</button>
  <button class="slider-arrow slider-next" onclick="changeSlide(1)">→</button>

  <div class="slider-dots" id="sliderDots">
    <div class="slider-dot active" onclick="goSlide(0)"></div>
    <div class="slider-dot" onclick="goSlide(1)"></div>
    <div class="slider-dot" onclick="goSlide(2)"></div>
  </div>

</div>

<!-- ═══════ МЭДЭГДЛИЙН БЛОК ═══════ -->
<?php if ($ann && !empty($ann['title'])): ?>
<div class="announcement-block scroll-reveal">
  <div class="container" style="text-align:center;padding-top:64px;padding-bottom:64px;">
    <div style="font-size:.68rem;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--muted);margin-bottom:14px;">LuxHorloge</div>
    <h2 style="font-family:'Cormorant',serif;font-size:2.6rem;font-weight:300;line-height:1.2;margin-bottom:16px;color:var(--text);">
      <?php echo htmlspecialchars($ann['title']); ?>
    </h2>
    <div style="width:40px;height:2px;background:var(--accent);margin:0 auto 20px;"></div>
    <?php if (!empty($ann['body'])): ?>
    <p style="color:var(--text2);font-size:.95rem;line-height:1.8;max-width:640px;margin:0 auto 28px;">
      <?php echo nl2br(htmlspecialchars($ann['body'])); ?>
    </p>
    <?php endif; ?>
    <?php if (!empty($ann['link_text']) && !empty($ann['link_url'])): ?>
    <a href="<?php echo htmlspecialchars($ann['link_url']); ?>" class="btn">
      <span><?php echo htmlspecialchars($ann['link_text']); ?></span><span>→</span>
    </a>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>

<!-- ═══════ MARQUEE ═══════ -->
<div class="marquee-bar">
  <div class="marquee-track">
    <span><?php echo $t['marq_swiss']; ?></span><span class="dot">·</span>
    <span><?php echo $t['marq_shipping']; ?></span><span class="dot">·</span>
    <span><?php echo $t['marq_warranty']; ?></span><span class="dot">·</span>
    <span><?php echo $t['marq_authentic']; ?></span><span class="dot">·</span>
    <span><?php echo $t['marq_premium']; ?></span><span class="dot">·</span>
    <span><?php echo $t['marq_swiss']; ?></span><span class="dot">·</span>
    <span><?php echo $t['marq_shipping']; ?></span><span class="dot">·</span>
    <span><?php echo $t['marq_warranty']; ?></span><span class="dot">·</span>
    <span><?php echo $t['marq_authentic']; ?></span><span class="dot">·</span>
    <span><?php echo $t['marq_premium']; ?></span><span class="dot">·</span>
  </div>
</div>

<!-- ═══════ FEATURED ═══════ -->
<section class="container">
  <div class="section-header scroll-reveal">
    <div>
      <div class="section-eyebrow"><?php echo $t['featured_eyebrow']; ?></div>
      <h2><?php echo $t['featured_title']; ?></h2>
    </div>
    <a href="collection.php" class="view-all"><?php echo $t['featured_view_all']; ?></a>
  </div>
  <div class="grid">
    <?php $delay = 0; while ($product = mysqli_fetch_assoc($result)):
      $image = !empty($product['image']) ? $product['image'] : 'placeholder.png'; ?>
    <div class="card reveal scroll-reveal" style="animation-delay:<?php echo $delay; ?>s;">
      <a href="product.php?id=<?php echo $product['id']; ?>">
        <div class="img-wrap">
          <img src="images/<?php echo htmlspecialchars($image); ?>"
               alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
      </a>
      <div class="meta">
        <div class="brand-name"><?php echo htmlspecialchars($product['brand']); ?></div>
        <div class="title"><?php echo htmlspecialchars($product['name']); ?></div>
        <div class="meta-bottom" style="margin-top:16px;">
          <div class="price">$<?php echo number_format($product['price'],2); ?></div>
          <button class="btn add-to-cart" data-id="<?php echo $product['id']; ?>">
            <?php echo $t['add_to_cart']; ?>
          </button>
        </div>
      </div>
    </div>
    <?php $delay += 0.1; endwhile; ?>
  </div>
</section>

<!-- ═══════ ABOUT STRIP ═══════ -->
<div class="about-strip scroll-reveal">
  <div class="container">
    <div class="section-eyebrow" style="color:rgba(255,255,255,.5);justify-content:center;display:flex;margin-bottom:16px;"><?php echo $t['about_eyebrow']; ?></div>
    <h2><?php echo $t['about_title']; ?></h2>
    <p><?php echo $t['about_desc']; ?></p>
    <a href="about.php" class="btn btn-white"><span><?php echo $t['about_btn']; ?></span></a>
  </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
let currentSlide = 0;
const slides = document.querySelectorAll('.hero-slide');
const dots   = document.querySelectorAll('.slider-dot');
let autoplay = setInterval(() => changeSlide(1), 5000);

function goSlide(n) {
  slides[currentSlide].classList.remove('active');
  dots[currentSlide].classList.remove('active');
  currentSlide = (n + slides.length) % slides.length;
  slides[currentSlide].classList.add('active');
  dots[currentSlide].classList.add('active');
  // Видеог restart хийх
  const vid = slides[currentSlide].querySelector('video');
  if (vid) { vid.currentTime = 0; vid.play(); }
}
function changeSlide(dir) {
  clearInterval(autoplay);
  goSlide(currentSlide + dir);
  autoplay = setInterval(() => changeSlide(1), 5000);
}
window.addEventListener('scroll', () => {
  document.querySelector('.site-header').classList.toggle('scrolled', scrollY > 20);
});
</script>
