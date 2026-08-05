 <!-- TOP BAR -->
    <div class="topbar">
      <button class="mobile-menu-btn topbar-icon-btn" onclick="toggleMobileSidebar()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
      <div class="topbar-title-block">
        <div class="topbar-title" id="topbarTitle">Dashboard</div>
        <div class="topbar-breadcrumb" id="topbarBreadcrumb">Admin Console / Overview</div>
      </div>

      <!-- Search with results dropdown -->
    
      <div class="topbar-right">
        <div class="admin-branch-scope">
          <span class="text-muted" style="font-size:12px">Viewing</span>
          <select id="scopeSelect"><option value="all">All branches</option></select>
        </div>

        <button class="topbar-icon-btn" onclick="toggleDark()" title="Toggle dark mode">
          <svg id="dark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </button>

        <!-- Notification dropdown -->
        <div class="topbar-dd-wrap">
          <button class="topbar-icon-btn" id="vnotifBtn" onclick="toggleVendorNotifDropdown(event)">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            <span class="topbar-notif-dot" id="vnotifDot"></span>
          </button>
          <div class="vnotif-dropdown" id="vnotifDropdown" onclick="event.stopPropagation()">
            <div class="vnotif-dd-header">
              <span class="vnotif-dd-title">Notifications</span>
              <span class="vnotif-dd-markread" onclick="markAllVendorNotifsRead()">Mark all read</span>
            </div>
            <div class="vnotif-dd-list" id="vnotifDdList"></div>
            <a class="vnotif-dd-footer" href="admin-notifications.html">View all notifications →</a>
          </div>
        </div>

        <div class="topbar-divider"></div>

        <!-- Account dropdown -->
        <div class="topbar-dd-wrap">
          <div class="topbar-user" id="vuserBtn" onclick="toggleVendorAccDropdown(event)">
            <div class="topbar-user-av">O</div>
            <div>
              <div class="topbar-user-name">Ops Admin</div>
              <div class="topbar-user-role">Super Admin</div>
            </div>
            <svg class="topbar-user-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
          </div>
          <div class="vacc-dropdown" id="vaccDropdown" onclick="event.stopPropagation()">
            <div class="vacc-dd-header">
              <div class="vacc-dd-av">O</div>
              <div>
                <div class="vacc-dd-name">Ops Admin</div>
                <div class="vacc-dd-plan">🛡️ Super Admin</div>
              </div>
            </div>
            <a class="vacc-dd-item" href="admin-overview.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>Dashboard</a>
            <a class="vacc-dd-item" href="admin-team.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>Admin Team</a>
            <a class="vacc-dd-item" href="admin-audit-log.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>My Activity Log</a>
            <a class="vacc-dd-item" href="admin-settings.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>Platform Settings</a>
            <div class="vacc-dd-divider"></div>
            <a class="vacc-dd-item danger" href="login.html"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>Log Out</a>
          </div>
        </div>
      </div>
    </div>