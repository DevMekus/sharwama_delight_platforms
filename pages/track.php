<?php
require_once ROOT_PATH . '/includes/header.php';
require_once ROOT_PATH . '/includes/navbar.php';
?>
<body>
<main>
<section data-view="track">
  <div class="track-hero">
    <div class="container">
      <span class="eyebrow" style="color:var(--gold-300)">No login needed</span>
      <h2 class="mt-8" style="color:#fff">Track your order</h2>
      <p style="color:var(--cream-200);max-width:420px;margin:10px auto 0">Enter the order ID we sent you at checkout to see live status.</p>
      <form class="track-form" id="trackForm">
        <input type="text" id="trackInput" placeholder="e.g. SD482913">
        <button class="btn btn-primary" type="submit">Track</button>
      </form>
    </div>
  </div>
  <div class="container">
    <div class="status-track" id="trackResult" style="display:none"></div>
  </div>
  <div style="height:60px"></div>
</section>
</main>
<?php require_once ROOT_PATH . '/includes/footer-links.php'; ?>
<?php require_once ROOT_PATH . '/includes/footer.php'; ?>
<script type="module" src="<?php echo BASE_URL; ?>assets/js/app.js"></script>
</body>
</html>