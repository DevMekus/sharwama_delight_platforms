<?php
require_once ROOT_PATH . '/includes/header.php';
require_once ROOT_PATH . '/includes/navbar.php';
?>
<body>
<main>
<section data-view="gallery">
  <div class="section" style="padding-top:36px">
    <div class="container">
      <span class="eyebrow">Moments</span>
      <h2 class="mt-8">Gallery</h2>
      <p class="text-muted mt-8">Pictures and clips from our branches and community.</p>
      <div class="gallery-grid mt-24" id="galleryFullGrid"></div>
    </div>
  </div>
</section>
</main>
<?php require_once ROOT_PATH . '/includes/footer-links.php'; ?>
<?php require_once ROOT_PATH . '/includes/footer.php'; ?>
<script type="module" src="<?php echo BASE_URL; ?>assets/js/app.js"></script>
</body>
</html>