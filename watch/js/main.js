// ==============================
// LuxHorloge Main JavaScript
// ==============================

document.addEventListener("DOMContentLoaded", function(){

/* =========================
   ADD TO CART FUNCTION
   ========================= */

const buttons = document.querySelectorAll(".add-to-cart");

buttons.forEach(button => {

button.addEventListener("click", function(){

const productId = this.dataset.id;

fetch("cart.php?action=add&id=" + productId)
.then(response => response.text())
.then(data => {

alert("⌚ Watch added to cart!");

location.reload();

})
.catch(error => {
console.log("Cart error:", error);
});

});

});


/* =========================
   CARD HOVER EFFECT
   ========================= */

const cards = document.querySelectorAll(".card");

cards.forEach(card => {

card.addEventListener("mouseenter", () => {

card.style.transform = "translateY(-10px) scale(1.02)";

});

card.addEventListener("mouseleave", () => {

card.style.transform = "translateY(0) scale(1)";

});

});


/* =========================
   SCROLL REVEAL ANIMATION
   ========================= */

const observer = new IntersectionObserver(entries => {

entries.forEach(entry => {

if(entry.isIntersecting){

entry.target.style.opacity = 1;
entry.target.style.transform = "translateY(0)";

}

});

});

document.querySelectorAll(".card").forEach(el => {

el.style.opacity = 0;
el.style.transform = "translateY(40px)";
el.style.transition = "all 0.6s ease";

observer.observe(el);

});


});

/* =========================
   LUXURY CUSTOM CURSOR
   ========================= */
(function() {
  var dot  = document.getElementById('cursorDot');
  var ring = document.getElementById('cursorRing');
  if (!dot || !ring) return;

  var mouseX = window.innerWidth / 2;
  var mouseY = window.innerHeight / 2;
  var ringX  = mouseX;
  var ringY  = mouseY;
  var rafId  = null;

  // Mouse байрлал шинэчлэх
  document.addEventListener('mousemove', function(e) {
    mouseX = e.clientX;
    mouseY = e.clientY;
    dot.style.left = mouseX + 'px';
    dot.style.top  = mouseY + 'px';
    dot.classList.remove('hidden');
    ring.classList.remove('hidden');
  });

  // Ring-г удаашруулж дагуулах
  function animateRing() {
    var dx = mouseX - ringX;
    var dy = mouseY - ringY;
    ringX += dx * 0.12;
    ringY += dy * 0.12;
    ring.style.left = ringX + 'px';
    ring.style.top  = ringY + 'px';
    rafId = requestAnimationFrame(animateRing);
  }
  animateRing();

  // Hover: link, button, card дээр
  var hoverTargets = 'a, button, .btn, .card, [role="button"], label[for], .add-to-cart, .slider-arrow, .slider-dot, input[type=submit], select';

  function addHoverListeners() {
    document.querySelectorAll(hoverTargets).forEach(function(el) {
      el.addEventListener('mouseenter', function() {
        document.body.classList.add('cursor-hover');
      });
      el.addEventListener('mouseleave', function() {
        document.body.classList.remove('cursor-hover');
      });
    });
  }
  addHoverListeners();

  // Click effect
  document.addEventListener('mousedown', function() {
    document.body.classList.add('cursor-click');
  });
  document.addEventListener('mouseup', function() {
    document.body.classList.remove('cursor-click');
  });

  // Mouse window-с гарахад нуух
  document.addEventListener('mouseleave', function() {
    dot.classList.add('hidden');
    ring.classList.add('hidden');
  });
  document.addEventListener('mouseenter', function() {
    dot.classList.remove('hidden');
    ring.classList.remove('hidden');
  });

  // Header-г scroll-д дагуулах
  var header = document.getElementById('siteHeader');
  if (header) {
    window.addEventListener('scroll', function() {
      if (window.scrollY > 10) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    });
  }
})();
