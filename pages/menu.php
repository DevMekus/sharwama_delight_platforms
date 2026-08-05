<?php
require_once ROOT_PATH . '/includes/header.php';
require_once ROOT_PATH . '/includes/navbar.php';
?>
<body>
<main>
<section data-view="menu">
  <div class="section" style="padding-top:36px">
    <div class="container">
      <span class="eyebrow">Full menu</span>
      <h2 class="mt-8">Everything on the grill</h2>
      <p class="text-muted mt-8" id="menuBranchNote">Choose a branch to see accurate item availability.</p>

      <div class="search-bar mt-24" style="max-width:480px">
        <span id="menuSearchIconHolder" style="display:flex;color:var(--ink-500)"></span>
        <input type="text" id="menuSearchInput" placeholder="Search menu items...">
      </div>

      <div class="cat-scroller mt-16" id="menuCatChips"></div>
      <div class="menu-grid mt-24" id="menuGrid"></div>
    </div>
  </div>
</section>
</main>
<?php require_once ROOT_PATH . '/includes/footer-links.php'; ?>
<?php require_once ROOT_PATH . '/includes/footer.php'; ?>
<script type="module" src="<?php echo BASE_URL; ?>assets/js/app.js"></script>
</body>
</html>