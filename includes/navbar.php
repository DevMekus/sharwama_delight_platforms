<!-- ============================== HEADER ============================== -->
<header class="site-header" id="siteHeader">
  <div class="container header-inner">
    <a href="#/home" class="brand-mark">
      <span class="skewer-icon" id="brandSkewerIcon"></span>
      <div>
        <div class="brand-name">Sharwama de-light</div>
        <div class="brand-tagline">It's all about taste</div>
      </div>
    </a>

    <nav class="main-nav">
      <a href="index" class="active" data-route="home">Home</a>
      <a href="menu" data-route="menu">Menu</a>
      <a href="deals" data-route="deals">Deals</a>
      <a href="track" data-route="track">Track order</a>
      <a href="news" data-route="news">News</a>
      <a href="gallery" data-route="gallery">Gallery</a>
     
    </nav>

    <div class="header-actions">
      <button class="branch-pill" id="branchPill"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s7-7.4 7-12.6A7 7 0 0 0 5 9.4C5 14.6 12 22 12 22Z"/><circle cx="12" cy="9.4" r="2.4"/></svg> Choose a branch</button>
      <button class="icon-btn" id="searchIconBtn" aria-label="Search menu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/></svg></button>
      <button class="icon-btn" id="cartBtn" aria-label="Cart">
        <span id="cartIconHolder"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.5 3h2l2.6 12.4a2 2 0 0 0 2 1.6h8.4a2 2 0 0 0 2-1.6L21 8H6"/></svg></span>
        <span class="cart-count" id="cartCount">0</span>
      </button>
      <button class="hamburger" id="hamburgerBtn" aria-label="Open menu"><span id="hamburgerIconHolder"></span></button>
    </div>
  </div>
</header>

<!-- ============================== MOBILE NAV ============================== -->
<div class="mobile-nav" id="mobileNav">
  <div class="mobile-nav-backdrop" id="mobileNavBackdrop"></div>
  <div class="mobile-nav-panel">
    <button class="mobile-nav-close" id="mobileNavClose"><span id="mobileCloseIconHolder"></span></button>
    <button class="branch-pill" id="branchPillMobile" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.15);color:#fff;max-width:none;margin-bottom:14px;justify-content:flex-start"></button>
    <a href="#/home" data-route="home">Home <span id="navico-home"></span></a>
    <a href="#/menu" data-route="menu">Menu <span id="navico-menu"></span></a>
    <a href="#/deals" data-route="deals">Deals & Promos <span id="navico-deals"></span></a>
    <a href="#/track" data-route="track">Track Order <span id="navico-track"></span></a>
    <a href="#/news" data-route="news">News <span id="navico-news"></span></a>
    <a href="#/gallery" data-route="gallery">Gallery <span id="navico-gallery"></span></a>
    <a href="#/about" data-route="about">About Us <span id="navico-about"></span></a>
  </div>
</div>