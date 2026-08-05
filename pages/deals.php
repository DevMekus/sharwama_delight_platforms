<?php
require_once ROOT_PATH . '/includes/header.php';
require_once ROOT_PATH . '/includes/navbar.php';
?>
<body>
<main>
<section data-view="deals">
  <div class="section" style="padding-top:36px">
    <div class="container">
      <span class="eyebrow">Limited time</span>
      <h2 class="mt-8">Deals & promotions</h2>
      <p class="text-muted mt-8">Every deal bundles specific items together — add one straight to your cart.</p>
      <div class="deals-strip mt-24" id="dealsFullGrid" style="flex-wrap:wrap;overflow:visible"></div>
    </div>
  </div>
</section>
</main>
<?php require_once ROOT_PATH . '/includes/footer-links.php'; ?>
<?php require_once ROOT_PATH . '/includes/footer.php'; ?>
<script type="module" src="<?php echo BASE_URL; ?>assets/js/app.js"></script>
</body>
</html>