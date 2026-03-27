<?php
// No session_start() here; the main page handles the session
$currentPage = basename($_SERVER['PHP_SELF']);

function brgyIsActive($pages) {
    global $currentPage;
    return in_array($currentPage, (array)$pages) ? 'active' : '';
}
?>
<style>
  .sidebar {
    position: fixed !important;
    left: 0 !important;
    top: 0 !important;
    height: 100vh !important;
    width: 240px !important;
    background: #0d2137 !important;
    display: flex !important;
    flex-direction: column !important;
    z-index: 1000 !important;
    box-shadow: 2px 0 12px rgba(0,0,0,0.25) !important;
    overflow: hidden !important;
    font-family: 'DM Sans', 'Segoe UI', sans-serif !important;
  }

  .sidebar-brand {
    padding: 0 16px 0 !important;
    border-bottom: 1px solid rgba(255,255,255,0.08) !important;
  }

  .sb-logo-wrap {
    width: 150px !important;
  }
  .sb-logo-wrap img {
    width: 100% !important;
    height: 100% !important;
  }

  .sidebar-nav {
    flex: 1 !important;
    padding: 12px 10px !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
  }

  .sidebar-nav::-webkit-scrollbar { width: 3px; }
  .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 2px; }

  .sb-section {
    font-size: 9px !important;
    font-weight: 600 !important;
    letter-spacing: 1.5px !important;
    text-transform: uppercase !important;
    color: rgba(255,255,255,0.3) !important;
    padding: 10px 10px 5px !important;
    display: block !important;
  }

  .sb-link {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    padding: 9px 12px !important;
    border-radius: 7px !important;
    color: rgba(255,255,255,0.6) !important;
    text-decoration: none !important;
    font-size: 13px !important;
    font-weight: 400 !important;
    margin-bottom: 2px !important;
    white-space: nowrap !important;
    position: relative !important;
    transition: all 0.2s !important;
    cursor: pointer !important;
  }

  .sb-link i.sb-icon-main {
    font-size: 15px !important;
    width: 18px !important;
    text-align: center !important;
    flex-shrink: 0 !important;
  }

  .sb-link:hover {
    background: rgba(255,255,255,0.08) !important;
    color: #ffffff !important;
    text-decoration: none !important;
  }

  .sb-link.active {
    background: rgba(200,164,74,0.15) !important;
    color: #e8c870 !important;
    font-weight: 500 !important;
  }

  .sb-link.active::before {
    content: '' !important;
    position: absolute !important;
    left: 0 !important;
    top: 20% !important;
    bottom: 20% !important;
    width: 3px !important;
    background: #c8a44a !important;
    border-radius: 0 2px 2px 0 !important;
  }

  .sb-divider {
    height: 1px !important;
    background: rgba(255,255,255,0.07) !important;
    margin: 6px 10px !important;
  }

  .sidebar-footer {
    padding: 10px !important;
    border-top: 1px solid rgba(255,255,255,0.08) !important;
    flex-shrink: 0 !important;
  }

  .sb-logout {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    padding: 9px 12px !important;
    border-radius: 7px !important;
    color: rgba(255,255,255,0.45) !important;
    text-decoration: none !important;
    font-size: 13px !important;
    transition: all 0.2s !important;
    width: 100% !important;
    background: none !important;
    border: none !important;
    cursor: pointer !important;
  }

  .sb-logout:hover {
    background: rgba(224,82,82,0.15) !important;
    color: #fca5a5 !important;
    text-decoration: none !important;
  }

  .sb-logout i { font-size: 15px !important; width: 18px !important; text-align: center !important; }
</style>

<div class="sidebar">

  <!-- Brand -->
  <div class="sidebar-brand">
    <div class="sb-logo-wrap"><img src="../assets/img/AAPS LOGO.png" alt="AAPS Logo"></div>
  </div>

  <nav class="sidebar-nav">

    <span class="sb-section">Menu</span>

    <a href="barangay_households.php" class="sb-link <?= brgyIsActive(['barangay_households.php', 'barangay_household_table.php', 'view_household.php']) ?>">
      <i class="bi bi-house-door sb-icon-main"></i>
      <span>Households</span>
    </a>

    <div class="sb-divider"></div>
    <span class="sb-section">Management</span>

    <a href="add_beneficiary_barangay.php" class="sb-link <?= brgyIsActive('add_beneficiary_barangay.php') ?>">
      <i class="bi bi-person-plus sb-icon-main"></i>
      <span>Add Beneficiary</span>
    </a>

    <div class="sb-divider"></div>
    <span class="sb-section">Account</span>

    <a href="account.php" class="sb-link">
      <i class="bi bi-person-circle sb-icon-main"></i>
      <span>My Account</span>
    </a>

  </nav>

  <div class="sidebar-footer">
    <a href="../logout.php" class="sb-logout">
      <i class="bi bi-box-arrow-right"></i>
      <span>Logout</span>
    </a>
  </div>

</div>
