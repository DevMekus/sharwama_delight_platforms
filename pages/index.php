<?php
require_once ROOT_PATH . '/includes/header.php';
require_once ROOT_PATH . '/includes/navbar.php';
?>
<body>
<main>
<section data-view="home">

  <div class="hero">
    <div class="container hero-grid">
      <div class="hero-copy">
        <span class="eyebrow">Nationwide · Fresh daily · Pay online</span>
        <h1 class="hero-title">It's all about<span class="script">the taste.</span></h1>
        <p class="hero-sub">Hand-rolled shawarma, stone-baked pizza, ice-cold drinks and desserts — grilled fresh and delivered hot from the branch nearest you.</p>

        <form class="search-bar" id="heroSearchForm" style="max-width:420px;margin-bottom:22px" data-aos="fade-up">
          <span id="heroSearchIconHolder" style="display:flex;color:var(--ink-500)"></span>
          <input type="text" id="heroSearchInput" placeholder="Search “suya pizza”, “zobo”...">
          <button class="btn btn-primary btn-sm" type="submit">Search</button>
        </form>

        <div class="hero-cta">
          <a href="#/menu" class="btn btn-primary"><span class="bag-ico"></span> Order now</a>
          <a href="#/track" class="btn btn-ghost" style="background:rgba(255,255,255,.1);color:#fff">Track my order</a>
        </div>

        <div class="hero-badges">
          <div class="hero-badge"><span class="badge-ico" id="badgeIco1"></span>Fast & reliable delivery</div>
          <div class="hero-badge"><span class="badge-ico" id="badgeIco2"></span>Great taste, always</div>
          <div class="hero-badge"><span class="badge-ico" id="badgeIco3"></span>Loved nationwide</div>
        </div>
      </div>

      <div class="hero-visual" data-aos="zoom-in" data-aos-delay="150">
        <div class="hero-plate">
          <div class="hero-ring"></div>
          <div class="hero-wrap-illustration" id="heroWrapIllustration"></div>
          <div class="hero-float-tag tag-1"><span id="tagIco1"></span><div>Classic Shawarma<span class="price">₦2,800</span></div></div>
          <div class="hero-float-tag tag-2"><span id="tagIco2"></span><div>25–35 min<span class="price" style="color:var(--gold-700)">Avg. delivery</span></div></div>
        </div>
      </div>
    </div>

    <div class="torn-divider">
      <svg viewBox="0 0 1440 60" preserveAspectRatio="none"><path d="M0,32 C120,55 240,5 360,28 C480,50 600,10 720,30 C840,50 960,8 1080,26 C1200,45 1320,15 1440,32 L1440,60 L0,60 Z" fill="#faf3e4"></path></svg>
    </div>
  </div>

  <!-- categories -->
  <section class="section" style="padding-top:32px">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="eyebrow">Browse</span>
          <h2 class="mt-8">Shop by category</h2>
        </div>
      </div>
      <div class="cat-scroller" id="homeCatChips"></div>
    </div>
  </section>

  <!-- featured menu -->
  <section class="section" style="background:var(--cream-200)">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="eyebrow">Crowd favourites</span>
          <h2 class="mt-8">Popular right now</h2>
          <p>The dishes our customers keep coming back for.</p>
        </div>
        <a href="#/menu" class="btn btn-outline btn-sm">View full menu <span class="chevron-ico"></span></a>
      </div>
      <div class="menu-grid" id="featuredMenuGrid"></div>
    </div>
  </section>

  <!-- deals -->
  <section class="section">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="eyebrow">Limited time</span>
          <h2 class="mt-8">Deals & promotions</h2>
          <p>Bundles, combos and special-day offers — each with its own build.</p>
        </div>
        <a href="#/deals" class="btn btn-outline btn-sm">See all deals <span class="chevron-ico"></span></a>
      </div>
      <div class="deals-strip" id="dealsHomeStrip"></div>
    </div>
  </section>

  <!-- branches -->
  <section class="section" style="background:var(--brand-dark);color:#fff">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="eyebrow" style="color:var(--gold-300)">Multi-state · multi-branch</span>
          <h2 class="mt-8" style="color:#fff">Find your nearest branch</h2>
          <p style="color:var(--cream-200)">Every branch manages its own kitchen and stock — pick one to see accurate menu availability.</p>
        </div>
        <button class="btn btn-primary btn-sm" id="viewAllBranchesBtn">Choose branch <span class="chevron-ico"></span></button>
      </div>
      <div class="branch-grid" id="branchTeaserGrid" style="--surface-raised:#fff"></div>
    </div>
  </section>

  <!-- news -->
  <section class="section">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="eyebrow">From the kitchen</span>
          <h2 class="mt-8">Latest news & updates</h2>
        </div>
        <a href="#/news" class="btn btn-outline btn-sm">All updates <span class="chevron-ico"></span></a>
      </div>
      <div class="news-grid" id="newsHomeGrid"></div>
    </div>
  </section>

  <!-- gallery -->
  <section class="section" style="background:var(--cream-200)">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="eyebrow">Moments</span>
          <h2 class="mt-8">Gallery</h2>
        </div>
        <a href="#/gallery" class="btn btn-outline btn-sm">View gallery <span class="chevron-ico"></span></a>
      </div>
      <div class="gallery-grid" id="galleryHomeGrid"></div>
    </div>
  </section>

</section>
</main>
<?php require_once ROOT_PATH . '/includes/footer-links.php'; ?>
<?php require_once ROOT_PATH . '/includes/footer.php'; ?>
<script type="module" src="<?php echo BASE_URL; ?>assets/js/app.js"></script>
</body>
</html>