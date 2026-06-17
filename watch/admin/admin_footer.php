  </div><!-- /.admin-body -->
</div><!-- /.admin-content -->
</div><!-- /.admin-wrap -->

<script>
// ── Цаг харуулах ──
function updateClock() {
  const now = new Date();
  const h = String(now.getHours()).padStart(2,'0');
  const m = String(now.getMinutes()).padStart(2,'0');
  const s = String(now.getSeconds()).padStart(2,'0');
  const el = document.getElementById('adminClock');
  if (el) el.textContent = h + ':' + m + ':' + s;
}
updateClock();
setInterval(updateClock, 1000);

// ── Upload preview ──
document.querySelectorAll('input[type=file][data-preview]').forEach(function(input) {
  var targetId = input.dataset.preview;
  input.addEventListener('change', function() {
    var file = this.files[0];
    if (!file) return;
    var wrap = document.getElementById(targetId);
    if (!wrap) return;
    if (file.type.startsWith('image/')) {
      wrap.innerHTML = '<img src="' + URL.createObjectURL(file) + '" style="max-height:140px;border:1px solid var(--border);">';
      wrap.style.display = 'block';
    }
  });
});

// ── Generic image preview для #imageInput ──
var imgInput = document.getElementById('imageInput');
if (imgInput) {
  imgInput.addEventListener('change', function() {
    var file = this.files[0];
    if (!file) return;
    var prev = document.getElementById('preview-img');
    var wrap = document.getElementById('preview-wrap');
    var text = document.getElementById('uploadText');
    if (prev) prev.src = URL.createObjectURL(file);
    if (wrap) wrap.style.display = 'block';
    if (text) text.innerHTML = '<strong style="color:#111;">' + file.name + '</strong>';
  });
}
</script>
</body>
</html>
