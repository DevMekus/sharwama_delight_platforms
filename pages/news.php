<?php
require_once ROOT_PATH . '/includes/header.php';
require_once ROOT_PATH . '/includes/navbar.php';
?>
<body>
<main>
<section data-view="news">
  <div class="section" style="padding-top:36px">
    <div class="container">
      <span class="eyebrow">From the kitchen</span>
      <h2 class="mt-8">News & updates</h2>
      <div class="news-grid mt-24" id="newsFullGrid"></div>
    </div>
  </div>
</section>
</main>
<?php require_once ROOT_PATH . '/includes/footer-links.php'; ?>
<?php require_once ROOT_PATH . '/includes/footer.php'; ?>
<script type="module" src="<?php echo BASE_URL; ?>assets/js/app.js"></script>
</body>
</html>