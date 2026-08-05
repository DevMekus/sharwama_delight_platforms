<?php
require_once ROOT_PATH . '/includes/header.php';
?>
<body id="admin-page">

<div class="sidebar-mobile-overlay" id="sidebarMobileOverlay"></div>

<div class="app-shell">
    <?php include("sidebar.php"); ?>
      <div class="main-area">
         <?php include("top-bar.php"); ?>
            <div class="content-area" id="contentArea">
                 <div class="page-header">
                    <div>
                        <div class="page-header-title">Good morning, Ops <span style="color:var(--g);">👋</span></div>
                        <div class="page-header-sub" id="ovDateSub">Friday, July 24, 2026 &middot; All systems operational</div>
                    </div>
                    <div class="page-header-actions">
                        <button class="btn btn-outline btn-sm" onclick="showToast('Preparing platform report&hellip;')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                        Export Report
                        </button>
                        <button class="btn btn-primary btn-sm" onclick="openInviteVendorModal()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Invite Vendor
                        </button>
                    </div>
                </div>
            </div>
      </div>
</div>



<?php require_once ROOT_PATH . '/includes/footer.php'; ?>
<script type="module" src="<?php echo BASE_URL; ?>assets/js/app.js"></script>
</body>
</html>