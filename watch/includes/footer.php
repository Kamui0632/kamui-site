<?php if (!isset($t)) require_once __DIR__ . '/lang.php'; ?>
</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-inner">

      <div>
        <span class="footer-brand">LuxHorloge</span>
        <p class="footer-text"><?php echo $t['ft_desc']; ?></p>
      </div>

      <div class="footer-col">
        <h4><?php echo $t['ft_cols']; ?></h4>
        <div class="footer-links">
          <a href="/watch/collection.php?category=luxury"><?php echo $t['ft_luxury']; ?></a>
          <a href="/watch/collection.php?category=sport"><?php echo $t['ft_sport']; ?></a>
          <a href="/watch/collection.php?category=classic"><?php echo $t['ft_classic']; ?></a>
          <a href="/watch/collection.php?category=dress"><?php echo $t['ft_dress']; ?></a>
        </div>
      </div>

      <div class="footer-col">
        <h4><?php echo $t['ft_company']; ?></h4>
        <div class="footer-links">
          <a href="/watch/about.php"><?php echo $t['ft_about']; ?></a>
          <a href="/watch/contact.php"><?php echo $t['ft_contact']; ?></a>
          <a href="/watch/collection.php"><?php echo $t['ft_all']; ?></a>
        </div>
      </div>

      <div class="footer-col">
        <h4><?php echo $t['ft_account']; ?></h4>
        <div class="footer-links">
          <?php if (isset($_SESSION['user_id'])): ?>
            <a href="/watch/profile.php"><?php echo $t['ft_profile']; ?></a>
            <a href="/watch/profile.php"><?php echo $t['ft_orders']; ?></a>
            <a href="/watch/logout.php"><?php echo $t['ft_signout']; ?></a>
          <?php else: ?>
            <a href="/watch/login.php"><?php echo $t['ft_signin']; ?></a>
            <a href="/watch/register.php"><?php echo $t['ft_register']; ?></a>
          <?php endif; ?>
          <a href="/watch/cart.php"><?php echo $t['ft_cart']; ?></a>
        </div>
      </div>

    </div>

    <div class="footer-bottom">
      <p>&copy; <?php echo date('Y'); ?> LuxHorloge. <?php echo $t['ft_rights']; ?></p>
      <p>Made in Mongolia · Swiss Inspired</p>
    </div>
  </div>
</footer>

<script>
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.1 });
document.querySelectorAll('.scroll-reveal').forEach(el => observer.observe(el));

document.querySelectorAll('.add-to-cart').forEach(btn => {
  btn.addEventListener('click', function(e) {
    e.preventDefault();
    const id   = this.dataset.id;
    const orig = this.textContent;
    fetch(`/watch/cart.php?action=add&id=${id}`)
      .then(r => r.json())
      .then(data => {
        if (data.success) {
          this.textContent = data.added_label || 'Added ✓';
          this.style.background = '#2ecc71';
          this.style.borderColor = '#2ecc71';
          const count = document.querySelector('.cart-count');
          if (count) count.textContent = data.count;
          setTimeout(() => {
            this.textContent = orig;
            this.style.background = '';
            this.style.borderColor = '';
          }, 1500);
        }
      })
      .catch(() => { this.textContent = orig; });
  });
});
</script>
</body>
</html>
