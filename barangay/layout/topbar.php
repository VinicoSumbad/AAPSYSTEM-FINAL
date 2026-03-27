<?php
$username           = $_SESSION['username'] ?? 'Barangay User';
$user_barangay_name = $_SESSION['barangay'] ?? 'Barangay';
$currentPage        = basename($_SERVER['PHP_SELF']);

$pageNames = [
    'barangay_households.php'       => 'Households',
    'add_household_barangay.php'    => 'Add Household',
    'add_beneficiary_barangay.php'  => 'Add Beneficiary',
    'edit_household_barangay.php'   => 'Edit Household',
    'edit_beneficiaries_barangay.php' => 'Edit Beneficiary',
    'view_household.php'            => 'View Household',
    'view_beneficiary_barangay.php' => 'Beneficiary Profile',
];
$pageTitle = $pageNames[$currentPage] ?? 'AAPSystem';
?>
<style>
  .topbar {
    position: fixed !important;
    top: 0 !important;
    left: 240px !important;
    right: 0 !important;
    height: 56px !important;
    background: #163552 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 0 24px !important;
    z-index: 999 !important;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2) !important;
    border-bottom: 1px solid rgba(255,255,255,0.06) !important;
    font-family: 'DM Sans', 'Segoe UI', sans-serif !important;
  }

  .tb-title {
    font-size: 13.5px !important;
    font-weight: 500 !important;
    color: rgba(255,255,255,0.75) !important;
    letter-spacing: 0.3px !important;
  }

  .tb-user {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
  }

  .tb-avatar {
    width: 34px !important;
    height: 34px !important;
    border-radius: 50% !important;
    background: #c8a44a !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    color: #0d2137 !important;
    flex-shrink: 0 !important;
    border: 2px solid #c8a44a !important;
    overflow: hidden !important;
  }

  .tb-avatar img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    border-radius: 50% !important;
  }

  .tb-info { line-height: 1.2 !important; }

  .tb-username {
    display: block !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    color: #ffffff !important;
  }

  .tb-role {
    display: block !important;
    font-size: 10px !important;
    color: #c8a44a !important;
    font-weight: 500 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
  }
</style>

<div class="topbar">
  <div class="tb-title"><?= htmlspecialchars($pageTitle) ?></div>
  <div class="tb-user">
    <div class="tb-avatar"><img src="../assets/img/mswdo_lidlidda_logo.png" alt="Logo"></div>
    <div class="tb-info">
      <span class="tb-username"><?= strtoupper(htmlspecialchars($username)) ?></span>
      <span class="tb-role">Barangay &middot; <?= htmlspecialchars($user_barangay_name) ?></span>
    </div>
  </div>
</div>
