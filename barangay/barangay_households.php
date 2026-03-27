<?php
session_start();
include __DIR__ . '/../config/db.php';

// Only Barangay users can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Barangay') {
    header("Location: ../login.php");
    exit;
}

$user_barangay = $_SESSION['barangay'] ?? '';

/* ── Quick stats for this barangay ── */
$totalHouseholds    = 0;
$totalBeneficiaries = 0;
$highPriority       = 0;
$fourps             = 0;

if ($user_barangay) {
    $b = $conn->real_escape_string($user_barangay);

    $r = $conn->query("SELECT COUNT(DISTINCT household_id) AS c FROM beneficiaries WHERE barangay='$b' AND status='active'");
    if ($r) $totalHouseholds = (int)$r->fetch_assoc()['c'];

    $r = $conn->query("SELECT COUNT(*) AS c FROM beneficiaries WHERE barangay='$b' AND status='active'");
    if ($r) $totalBeneficiaries = (int)$r->fetch_assoc()['c'];

    $r = $conn->query("SELECT COUNT(*) AS c FROM beneficiaries WHERE barangay='$b' AND status='active' AND priority_score >= 6");
    if ($r) $highPriority = (int)$r->fetch_assoc()['c'];

    $r = $conn->query("SELECT COUNT(*) AS c FROM beneficiaries WHERE barangay='$b' AND status='active' AND is_4ps=1");
    if ($r) $fourps = (int)$r->fetch_assoc()['c'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<title><?= htmlspecialchars($user_barangay) ?> Households — AAPS</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/bootstrap.min.css">
<link rel="stylesheet" href="../css/bootstrap-icons-1.11.0/bootstrap-icons.css">
<link rel="stylesheet" href="../css/style.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  /* Auto fullscreen — tries on load, falls back to first click */
  (function () {
    function goFS() {
      var el = document.documentElement;
      if      (el.requestFullscreen)       el.requestFullscreen();
      else if (el.webkitRequestFullscreen) el.webkitRequestFullscreen();
      else if (el.mozRequestFullScreen)    el.mozRequestFullScreen();
      else if (el.msRequestFullscreen)     el.msRequestFullscreen();
    }
    document.addEventListener('DOMContentLoaded', function () {
      goFS();
      document.addEventListener('click', function fb() {
        if (!document.fullscreenElement && !document.webkitFullscreenElement) goFS();
        document.removeEventListener('click', fb);
      }, { once: true });
    });
  })();
</script>

<style>
/* ═══════════════════════════════════════
   RESET — make page truly fill the screen
   ═══════════════════════════════════════ */
*, *::before, *::after { box-sizing: border-box; }

html, body {
  margin: 0 !important;
  padding: 0 !important;
  width: 100% !important;
  height: 100% !important;
  overflow-x: hidden !important;
  background: #f4f7fa !important;
}

/* ═══════════════════════════════════════
   LAYOUT — sidebar + topbar + content
   ═══════════════════════════════════════ */

/* Override any .content rules from style.css or sidebar.php */
.content {
  margin-left: 240px !important;   /* sidebar width */
  padding-top: 56px !important;    /* topbar height */
  min-height: 100vh !important;
  width: calc(100% - 240px) !important;
  overflow-x: hidden !important;
}

/* ═══════════════════════════════════════
   HERO
   ═══════════════════════════════════════ */
.page-hero {
  position: relative;
  min-height: 200px;
  background:
    linear-gradient(to bottom, rgba(10,25,45,0.72) 0%, rgba(13,33,55,0.92) 100%),
    url('../assets/img/lidlidda_municipal_hall.jpg') center center / cover no-repeat;
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
  overflow: hidden;
}

.page-hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(200,164,74,0.04) 1px, transparent 1px),
    linear-gradient(90deg, rgba(200,164,74,0.04) 1px, transparent 1px);
  background-size: 40px 40px;
  pointer-events: none;
}

.hero-content {
  position: relative;
  z-index: 1;
  padding: 28px 28px 72px;
}

.hero-label {
  font-size: 10px;
  font-weight: 600;
  letter-spacing: 2.5px;
  text-transform: uppercase;
  color: #c8a44a;
  margin-bottom: 8px;
}

.hero-title {
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 28px;
  font-weight: 700;
  color: #ffffff;
  line-height: 1.2;
  margin-bottom: 5px;
}

.hero-sub {
  font-size: 13px;
  color: rgba(255,255,255,0.55);
}

/* ═══════════════════════════════════════
   FLOATING STAT CARDS
   ═══════════════════════════════════════ */
.stats-float {
  position: relative;
  margin-top: -52px;
  padding: 0 28px;
  z-index: 2;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.stat-card-hero {
  background: #ffffff;
  border-radius: 10px;
  padding: 16px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.12);
  border: 1px solid #e2e8f0;
  transition: transform 0.2s, box-shadow 0.2s;
  animation: fadeInUp 0.5s ease both;
}

.stat-card-hero:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 28px rgba(0,0,0,0.14);
}

.stat-card-hero:nth-child(1){animation-delay:0.05s}
.stat-card-hero:nth-child(2){animation-delay:0.10s}
.stat-card-hero:nth-child(3){animation-delay:0.15s}
.stat-card-hero:nth-child(4){animation-delay:0.20s}

.s-icon {
  width: 36px;
  height: 36px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 16px;
  margin-bottom: 10px;
}

.s-navy { background: rgba(13,33,55,0.08);  color: #1e4a72; }
.s-blue { background: rgba(59,130,246,0.10); color: #2563eb; }
.s-red  { background: rgba(224,82,82,0.10);  color: #dc2626; }
.s-gold { background: rgba(200,164,74,0.12); color: #c8a44a; }

.s-value {
  font-size: 26px;
  font-weight: 700;
  color: #0d2137;
  line-height: 1;
  font-family: 'DM Sans', sans-serif;
}

.s-label {
  font-size: 11px;
  color: #64748b;
  margin-top: 3px;
  line-height: 1.3;
  font-family: 'DM Sans', sans-serif;
}

/* ═══════════════════════════════════════
   PAGE BODY
   ═══════════════════════════════════════ */
.page-body { padding: 28px; }

.section-head {
  font-size: 13px;
  font-weight: 700;
  color: #0d2137;
  border-left: 3px solid #c8a44a;
  padding-left: 10px;
  margin-bottom: 16px;
  font-family: 'DM Sans', sans-serif;
}

/* ═══════════════════════════════════════
   TABLE CARD
   ═══════════════════════════════════════ */
.table-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.06);
  overflow: hidden;
}

.table-card-header {
  padding: 16px 20px;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
}

.table-card-body { padding: 16px 20px 20px; }

/* ═══════════════════════════════════════
   FILTER ROW
   ═══════════════════════════════════════ */
.filter-row {
  display: flex;
  gap: 8px;
  align-items: center;
  flex-wrap: wrap;
  margin-bottom: 14px;
}

.filter-row .form-control,
.filter-row select {
  height: 36px !important;
  font-size: 13px !important;
  padding: 6px 12px !important;
}

.filter-row .search-input { flex: 1; min-width: 180px; }
.filter-row .sort-select  { width: 170px; }

@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(12px); }
  to   { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>

<?php include __DIR__ . '/layout/sidebar.php'; ?>

<div class="content">

  <?php include __DIR__ . '/layout/topbar.php'; ?>

  <!-- HERO -->
  <div class="page-hero">
    <div class="hero-content">
      <div class="hero-label">Barangay Portal — AAPSystem</div>
      <div class="hero-title"><?= htmlspecialchars($user_barangay) ?> Households</div>
      <div class="hero-sub">Municipality of Lidlidda, Ilocos Sur &nbsp;&middot;&nbsp; <?= date('F j, Y') ?></div>
    </div>
  </div>

  <!-- FLOATING STATS -->
  <div class="stats-float">
    <div class="stats-grid">

      <div class="stat-card-hero">
        <div class="s-icon s-navy"><i class="bi bi-house-fill"></i></div>
        <div class="s-value"><?= $totalHouseholds ?></div>
        <div class="s-label">Total Households</div>
      </div>

      <div class="stat-card-hero">
        <div class="s-icon s-blue"><i class="bi bi-people-fill"></i></div>
        <div class="s-value"><?= $totalBeneficiaries ?></div>
        <div class="s-label">Beneficiaries</div>
      </div>

      <div class="stat-card-hero">
        <div class="s-icon s-red"><i class="bi bi-exclamation-triangle-fill"></i></div>
        <div class="s-value"><?= $highPriority ?></div>
        <div class="s-label">High Priority</div>
      </div>

      <div class="stat-card-hero">
        <div class="s-icon s-gold"><i class="bi bi-star-fill"></i></div>
        <div class="s-value"><?= $fourps ?></div>
        <div class="s-label">4Ps Members</div>
      </div>

    </div>
  </div>

  <!-- PAGE BODY -->
  <div class="page-body">

    <div class="table-card">

      <div class="table-card-header">
        <div class="section-head" style="margin-bottom:0;">Household List</div>
        <div class="d-flex gap-2 flex-wrap">
          <a href="add_beneficiary_barangay.php" class="btn btn-primary btn-sm">
            <i class="bi bi-person-plus"></i> Add Household
          </a>
          <button id="btnPrint" class="btn btn-secondary btn-sm">
            <i class="bi bi-printer"></i> Print List
          </button>
        </div>
      </div>

      <div class="table-card-body">

        <div class="filter-row">
          <input type="text" id="search" placeholder="Search household..." class="form-control search-input">
          <select id="sortBy" class="form-control sort-select">
            <option value="">Sort By</option>
            <option value="az">Name A–Z</option>
            <option value="za">Name Z–A</option>
            <option value="high_priority">High Priority</option>
            <option value="low_priority">Low Priority</option>
            <option value="highest_income">Highest Income</option>
            <option value="lowest_income">Lowest Income</option>
          </select>
          <button id="btnSearch" class="btn btn-primary btn-sm">
            <i class="bi bi-search"></i> Search
          </button>
        </div>

        <div class="table-responsive">
          <div id="householdTable">
            <?php include 'barangay_household_table.php'; ?>
          </div>
        </div>

      </div>
    </div>

  </div><!-- /.page-body -->

</div><!-- /.content -->

<script>
$(function () {

  function loadHouseholds(search, sort, page) {
    $.ajax({
      url:  'barangay_household_table.php',
      type: 'GET',
      data: { search: search || '', sort: sort || '', page: page || 1 },
      success: function (data) { $('#householdTable').html(data); }
    });
  }

  $('#search').on('input',    () => loadHouseholds($('#search').val(), $('#sortBy').val(), 1));
  $('#sortBy').on('change',   () => loadHouseholds($('#search').val(), $('#sortBy').val(), 1));
  $('#btnSearch').on('click', () => loadHouseholds($('#search').val(), $('#sortBy').val(), 1));

  $(document).on('click', '.pagination a', function (e) {
    e.preventDefault();
    loadHouseholds($('#search').val(), $('#sortBy').val(), $(this).data('page'));
  });

  $(document).on('click', '.deleteBtn', function (e) {
    e.preventDefault();
    var url = $(this).attr('href');
    if (confirm('Delete this household?') && confirm('This action is permanent. Continue?')) {
      window.location = url;
    }
  });

  $('#btnPrint').on('click', function () {
    window.open(
      'print_households_barangay.php?search=' + encodeURIComponent($('#search').val()) +
      '&sort=' + encodeURIComponent($('#sortBy').val()), '_blank'
    );
  });

});
</script>

</body>
</html>
