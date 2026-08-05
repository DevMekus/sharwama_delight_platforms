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
                 
                <div class="view active" id="view-orders">
                    <div class="page-header">
                    <div>
                        <div class="page-header-title">Orders</div>
                        <div class="page-header-sub" id="ordersCountSub">184 orders this month · 4 need your attention</div>
                    </div>
                    <div class="page-header-actions">
                        <button class="btn btn-outline btn-sm" onclick="showToast('Preparing CSV export…')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                        Export CSV
                        </button>
                        <a class="btn btn-primary btn-sm" href="shipping-label.html">🚚 Create Shipping Label</a>
                    </div>
                    </div>

                    <!-- Search + status filter chips + date-range select (adopted from FileA) -->
                    <div class="ord-toolbar reveal-up">
                    <div class="toolbar-search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                        <input id="orderSearchInput" placeholder="Search by order ID or buyer…" oninput="onOrderSearchInput()"/>
                    </div>
                    <div class="toolbar-chip active" data-filter="all" onclick="setOrderFilter(this)">All (184)</div>
                    <div class="toolbar-chip" data-filter="pending_payment" onclick="setOrderFilter(this)" style="color:var(--red);">New (4)</div>
                    <div class="toolbar-chip" data-filter="processing" onclick="setOrderFilter(this)">Processing (12)</div>
                    <div class="toolbar-chip" data-filter="in_transit" onclick="setOrderFilter(this)">Shipped (23)</div>
                    <div class="toolbar-chip" data-filter="delivered" onclick="setOrderFilter(this)">Delivered (138)</div>
                    <div class="toolbar-chip" data-filter="disputed" onclick="setOrderFilter(this)">Disputed (2)</div>
                    <div class="toolbar-spacer"></div>
                    <select class="toolbar-select" id="orderDateRangeSelect" onchange="onOrderDateRangeChange()">
                        <option value="30">Last 30 days</option>
                        <option value="7">Last 7 days</option>
                        <option value="90">Last 90 days</option>
                        <option value="all">All time</option>
                    </select>
                    </div>

                    <div class="card reveal-up">
                    <div class="ord-table-wrap table-wrap">
                        <table class="data-table">
                        <thead>
                            <tr>
                            <th>Order</th>
                            <th>Buyer</th>
                            <th>Items</th>
                            <th>Amount</th>
                            <th>Commission</th>
                            <th>You Earn</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th></th>
                            </tr>
                        </thead>
                        <tbody id="ordersTableBody"></tbody>
                        </table>
                    </div>

                    <!-- FIX #3: cursor pagination — the new standard pattern -->
                    <div class="cursor-pagination-bar">
                        <div class="cpb-info">
                        <span><span class="cpb-count" id="cpbShowingCount">10</span> of <span class="cpb-count" id="cpbTotalCount">184</span> orders</span>
                        <span class="cpb-loading" id="cpbLoading"><span class="cpb-spinner"></span>Loading…</span>
                        <select class="cpb-size-select" id="cpbPageSize" onchange="changePageSize(this.value)">
                            <option value="10">10 per page</option>
                            <option value="25">25 per page</option>
                            <option value="50">50 per page</option>
                        </select>
                        </div>
                        <div class="cpb-nav">
                        <button class="cpb-btn" id="cpbPrevBtn" onclick="goToPrevPage()" disabled>
                            <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                            Previous
                        </button>
                        <button class="cpb-btn" id="cpbNextBtn" onclick="goToNextPage()">
                            Next
                            <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                        </button>
                        </div>
                    </div>
                    </div>

                    <div class="empty-state" id="ordersEmptyState" style="display:none;">
                        <div class="empty-state-icon">🧾</div>
                        <div class="empty-state-title">No orders match your search</div>
                        <div class="empty-state-sub">Try a different keyword or clear your filters.</div>
                        <button class="btn btn-outline btn-sm" onclick="clearOrderFilters()">Clear Filters</button>
                    </div>

                </div>
            </div>
      </div>
</div>



<?php require_once ROOT_PATH . '/includes/footer.php'; ?>
<script type="module" src="<?php echo BASE_URL; ?>assets/js/app.js"></script>
</body>
</html>