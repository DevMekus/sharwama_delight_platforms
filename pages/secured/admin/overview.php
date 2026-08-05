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
                 <!-- KPI row -->
                <div class="admin-kpi-grid reveal-up visible">
                <div class="admin-kpi-card" style="--accent:var(--gold-300);--accent-bg:var(--gl);">
                    <div class="akpi-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg></div>
                    <div class="akpi-val" id="kpiGmv">&#8358;0</div>
                    <div class="akpi-label">Platform GMV</div>
                    <div class="akpi-delta"><span class="adelta-up">&uarr; 31.4%</span><span class="adelta-neu">vs last month</span></div>
                </div>
                <div class="admin-kpi-card" style="--accent:var(--gold);--accent-bg:var(--gold-l);">
                    <div class="akpi-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg></div>
                    <div class="akpi-val" id="kpiVendors">0</div>
                    <div class="akpi-label">Active Vendors</div>
                    <div class="akpi-delta"><span class="adelta-up">+47</span><span class="adelta-neu">this month</span></div>
                </div>
                <div class="admin-kpi-card" style="--accent:var(--blue);--accent-bg:var(--blue-l);">
                    <div class="akpi-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
                    <div class="akpi-val" id="kpiBuyers">0</div>
                    <div class="akpi-label">Registered Buyers</div>
                    <div class="akpi-delta"><span class="adelta-up">&uarr; 18.2%</span><span class="adelta-neu">vs last month</span></div>
                </div>
                <div class="admin-kpi-card" style="--accent:var(--purple);--accent-bg:var(--purple-l);">
                    <div class="akpi-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg></div>
                    <div class="akpi-val" id="kpiOrders">0</div>
                    <div class="akpi-label">Orders (July)</div>
                    <div class="akpi-delta"><span class="adelta-up">&uarr; 24.7%</span><span class="adelta-neu">vs June</span></div>
                </div>
                <div class="admin-kpi-card" style="--accent:var(--teal);--accent-bg:var(--teal-l);">
                    <div class="akpi-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M16 12h2"/></svg></div>
                    <div class="akpi-val" id="kpiRevenue">&#8358;0</div>
                    <div class="akpi-label">Platform Revenue</div>
                    <div class="akpi-delta"><span class="adelta-up">&uarr; 28.9%</span><span class="adelta-neu">vs last month</span></div>
                </div>
                
                </div>
                <!-- Main grid: GMV chart + Live activity -->
                <div class="admin-dash-grid reveal-up">
                <div class="card">
                    <div class="card-head">
                        <div class="card-title">GMV Trend</div>
                        <div class="admin-range-tabs" id="gmvRangeTabs">
                            <div class="art-tab" data-range="7" onclick="setGmvRange(this,7)">7d</div>
                            <div class="art-tab active" data-range="30" onclick="setGmvRange(this,30)">30d</div>
                            <div class="art-tab" data-range="90" onclick="setGmvRange(this,90)">90d</div>
                        </div>
                    </div>
                    <div class="rev-svg-wrap">
                    <div class="rev-meta">
                        <span class="rev-big" id="revBig">&#8358;284.7M</span>
                        <span class="rev-delta" id="revDelta">&uarr; 31.4%</span>
                        <span class="rev-period" id="revPeriod">vs previous 30 days</span>
                    </div>
                    <div id="dashChartSvg"></div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-head">
                    <div class="card-title">Live Activity</div>
                    <div class="live-indicator"><span class="live-dot"></span>Live</div>
                    </div>
                    <div class="activity-feed" id="actFeed"></div>
                </div>
                </div>
            </div>
      </div>
</div>



<?php require_once ROOT_PATH . '/includes/footer.php'; ?>
<script type="module" src="<?php echo BASE_URL; ?>assets/js/app.js"></script>
</body>
</html>