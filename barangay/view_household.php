<?php
session_start();
include __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Barangay') {
    header("Location: ../login.php");
    exit;
}

$barangay     = $_SESSION['barangay'] ?? '';
$household_id = intval($_GET['id'] ?? 0);

if (!$barangay || !$household_id) die("Invalid request.");

/* Household head */
$stmt = $conn->prepare("SELECT * FROM beneficiaries WHERE beneficiary_id = ?");
$stmt->bind_param("i", $household_id);
$stmt->execute();
$household = $stmt->get_result()->fetch_assoc();

if (!$household) die("Household not found.");
if ($household['barangay'] !== $barangay) die("Access denied.");

/* Family members */
$membersStmt = $conn->prepare("SELECT * FROM family_composition WHERE beneficiary_id = ?");
$membersStmt->bind_param("i", $household_id);
$membersStmt->execute();
$membersResult = $membersStmt->get_result();
$family_size   = $membersResult->num_rows;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<title>View Household — AAPS</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/bootstrap.min.css">
<link rel="stylesheet" href="../css/bootstrap-icons-1.11.0/bootstrap-icons.css">
<link rel="stylesheet" href="../css/style.css">

<style>
*, *::before, *::after { box-sizing: border-box; }
html, body { margin: 0; padding: 0; background: #f4f7fa; overflow-x: hidden; }

.content {
  margin-left: 240px !important;
  padding-top: 56px !important;
  min-height: 100vh !important;
  width: calc(100% - 240px) !important;
  background: #f4f7fa;
}

/* Page header */
.page-header {
  background: linear-gradient(135deg, #0d2137 0%, #163552 100%);
  padding: 24px 28px 20px;
  border-bottom: 3px solid #c8a44a;
}
.page-header-label {
  font-size: 10px; font-weight: 600; letter-spacing: 2.5px;
  text-transform: uppercase; color: #c8a44a; margin-bottom: 4px;
}
.page-header-title {
  font-family: 'Playfair Display', serif;
  font-size: 22px; font-weight: 700; color: #fff; margin: 0;
}

/* Body */
.page-body { padding: 24px 28px; }

/* Section card */
.section-card {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.06);
  margin-bottom: 20px;
  overflow: hidden;
}
.section-card-header {
  display: flex; align-items: center; gap: 10px;
  padding: 14px 20px;
  background: #f8fafc;
  border-bottom: 1px solid #e2e8f0;
}
.section-card-icon {
  width: 32px; height: 32px; border-radius: 8px;
  display: flex; align-items: center; justify-content: center;
  font-size: 15px; flex-shrink: 0;
}
.section-card-title {
  font-size: 13px; font-weight: 700; color: #0d2137;
  font-family: 'DM Sans', sans-serif; margin: 0;
}
.section-card-body { padding: 20px; }

/* Info grid */
.info-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 16px;
}
.info-item {}
.info-label {
  font-size: 10.5px; font-weight: 600; text-transform: uppercase;
  letter-spacing: 0.5px; color: #64748b; margin-bottom: 3px;
}
.info-value {
  font-size: 14px; font-weight: 500; color: #0d2137;
  font-family: 'DM Sans', sans-serif;
}

/* Table */
.profile-table th {
  background: #f8fafc; font-size: 11px; font-weight: 600;
  text-transform: uppercase; letter-spacing: 0.5px; color: #64748b;
  padding: 10px 14px !important; border-bottom: 1px solid #e2e8f0 !important;
}
.profile-table td {
  font-size: 13px; color: #0d2137;
  padding: 9px 14px !important; vertical-align: middle;
  border-color: #f1f5f9 !important;
}
.profile-table tbody tr:hover { background: #f8fafc; }
</style>
</head>
<body>

<?php include __DIR__ . '/layout/sidebar.php'; ?>

<div class="content">

  <?php include __DIR__ . '/layout/topbar.php'; ?>

  <!-- PAGE HEADER -->
  <div class="page-header">
    <div class="page-header-label">Barangay Portal — AAPSystem</div>
    <div class="page-header-title">
      <?= htmlspecialchars(trim(($household['first_name'] ?? '') . ' ' . ($household['middle_name'] ?? '') . ' ' . ($household['last_name'] ?? ''))) ?>
      <span style="font-size:14px; font-weight:400; color:rgba(255,255,255,0.55); margin-left:10px;">Household Details</span>
    </div>
  </div>

  <div class="page-body">

    <!-- HOUSEHOLD SUMMARY CARD -->
    <div class="section-card">
      <div class="section-card-header">
        <div class="section-card-icon" style="background:rgba(13,33,55,0.08); color:#1e4a72;">
          <i class="bi bi-house-fill"></i>
        </div>
        <span class="section-card-title">Household Summary</span>
      </div>
      <div class="section-card-body">
        <div class="info-grid">
          <div class="info-item">
            <div class="info-label">Head of Family</div>
            <div class="info-value">
              <?= htmlspecialchars(trim(
                ($household['first_name'] ?? '') . ' ' .
                ($household['middle_name'] ?? '') . ' ' .
                ($household['last_name'] ?? '') . ' ' .
                ($household['ext'] ?? '')
              )) ?>
            </div>
          </div>
          <div class="info-item">
            <div class="info-label">Barangay</div>
            <div class="info-value"><?= htmlspecialchars($household['barangay'] ?? '—') ?></div>
          </div>
          <div class="info-item">
            <div class="info-label">Family Size</div>
            <div class="info-value"><?= $family_size ?> member<?= $family_size !== 1 ? 's' : '' ?></div>
          </div>
          <div class="info-item">
            <div class="info-label">Monthly Income</div>
            <div class="info-value">₱<?= number_format($household['monthly_income'] ?? 0, 2) ?></div>
          </div>
          <?php if (!empty($household['priority_score'])): ?>
          <div class="info-item">
            <div class="info-label">Priority Score</div>
            <div class="info-value"><?= htmlspecialchars($household['priority_score']) ?></div>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- HOUSEHOLD MEMBERS TABLE -->
    <div class="section-card">
      <div class="section-card-header">
        <div class="section-card-icon" style="background:rgba(34,197,94,0.10); color:#16a34a;">
          <i class="bi bi-people-fill"></i>
        </div>
        <span class="section-card-title">Household Members</span>
      </div>
      <div style="overflow-x:auto;">
        <table class="table profile-table mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Full Name</th>
              <th>Age</th>
              <th>Occupation</th>
              <th>Monthly Income</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($membersResult->num_rows > 0):
              $i = 1;
              while ($member = $membersResult->fetch_assoc()): ?>
            <tr>
              <td><?= $i++ ?></td>
              <td><?= htmlspecialchars($member['full_name'] ?? '—') ?></td>
              <td><?= htmlspecialchars($member['age'] ?? '—') ?></td>
              <td><?= htmlspecialchars($member['occupation'] ?? '—') ?></td>
              <td>₱<?= number_format($member['monthly_income'] ?? 0, 2) ?></td>
              <td>
                <a href="edit_member.php?id=<?= $member['family_member_id'] ?>" class="btn btn-warning btn-sm">
                  <i class="bi bi-pencil"></i>
                </a>
                <a href="delete_member.php?id=<?= $member['family_member_id'] ?>"
                   class="btn btn-danger btn-sm deleteBtn">
                  <i class="bi bi-trash"></i>
                </a>
              </td>
            </tr>
            <?php endwhile; else: ?>
            <tr>
              <td colspan="6" class="text-center py-3" style="color:#94a3b8; font-size:13px;">
                No members added yet.
              </td>
            </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- BACK -->
    <div class="mb-4">
      <a href="barangay_households.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Households
      </a>
    </div>

  </div><!-- /.page-body -->
</div><!-- /.content -->

<script>
document.querySelectorAll('.deleteBtn').forEach(function(btn) {
  btn.addEventListener('click', function(e) {
    e.preventDefault();
    if (confirm('Delete this member?') && confirm('This is permanent. Continue?')) {
      window.location = this.getAttribute('href');
    }
  });
});
</script>

</body>
</html>
