<?php
session_start();
include __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'Barangay') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) die("Beneficiary ID not found.");

$id = intval($_GET['id']);

/* BENEFICIARY */
$stmt = $conn->prepare("SELECT * FROM beneficiaries WHERE beneficiary_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$beneficiary = $stmt->get_result()->fetch_assoc();
if (!$beneficiary) die("Beneficiary not found.");

/* CLIENT */
$client = null;
if (!empty($beneficiary['client_id'])) {
    $q = $conn->prepare("SELECT * FROM clients WHERE client_id=?");
    $q->bind_param("i", $beneficiary['client_id']);
    $q->execute();
    $client = $q->get_result()->fetch_assoc();
}

/* FAMILY */
$familyQuery = $conn->prepare("SELECT * FROM family_composition WHERE beneficiary_id=?");
$familyQuery->bind_param("i", $id);
$familyQuery->execute();
$family = $familyQuery->get_result();

/* INTAKE */
$intakeQuery = $conn->prepare("SELECT * FROM general_intake WHERE beneficiary_id=? ORDER BY intake_date DESC");
$intakeQuery->bind_param("i", $id);
$intakeQuery->execute();
$intake = $intakeQuery->get_result();

/* SECTORS */
$sectorQuery = $conn->prepare("SELECT sector_name FROM beneficiary_sectors WHERE beneficiary_id=?");
$sectorQuery->bind_param("i", $id);
$sectorQuery->execute();
$sectors = $sectorQuery->get_result();

/* SUBCATEGORY */
$subQuery = $conn->prepare("SELECT subcategory_name FROM beneficiary_subcategories WHERE beneficiary_id=?");
$subQuery->bind_param("i", $id);
$subQuery->execute();
$subcategories = $subQuery->get_result();

/* DSWD ASSISTANCE */
$assistQuery = $conn->prepare("SELECT assistance_type, date_received FROM dswd_assistance WHERE beneficiary_id=?");
$assistQuery->bind_param("i", $id);
$assistQuery->execute();
$assistance = $assistQuery->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<title>Beneficiary Profile — AAPS</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../css/bootstrap.min.css">
<link rel="stylesheet" href="../css/bootstrap-icons-1.11.0/bootstrap-icons.css">
<link rel="stylesheet" href="../css/style.css">

<style>
/* ── Layout fix ── */
*, *::before, *::after { box-sizing: border-box; }
html, body { margin: 0; padding: 0; background: #f4f7fa; overflow-x: hidden; }

.content {
  margin-left: 240px !important;
  padding-top: 56px !important;
  min-height: 100vh !important;
  width: calc(100% - 240px) !important;
  background: #f4f7fa;
}

/* ── Page header bar ── */
.page-header {
  background: linear-gradient(135deg, #0d2137 0%, #163552 100%);
  padding: 24px 28px 20px;
  border-bottom: 3px solid #c8a44a;
}
.page-header-label {
  font-size: 10px;
  font-weight: 600;
  letter-spacing: 2.5px;
  text-transform: uppercase;
  color: #c8a44a;
  margin-bottom: 4px;
}
.page-header-title {
  font-family: 'Playfair Display', serif;
  font-size: 22px;
  font-weight: 700;
  color: #fff;
  margin: 0;
}

/* ── Section cards ── */
.profile-body { padding: 24px 28px; }

.section-card {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.06);
  margin-bottom: 20px;
  overflow: hidden;
}

.section-card-header {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 14px 20px;
  background: #f8fafc;
  border-bottom: 1px solid #e2e8f0;
}

.section-card-icon {
  width: 32px; height: 32px;
  border-radius: 8px;
  display: flex; align-items: center; justify-content: center;
  font-size: 15px;
  flex-shrink: 0;
}

.section-card-title {
  font-size: 13px;
  font-weight: 700;
  color: #0d2137;
  font-family: 'DM Sans', sans-serif;
  margin: 0;
}

.section-card-body { padding: 20px; }

/* ── Field labels — override style.css uppercase ── */
.field-label {
  font-size: 11px;
  font-weight: 600;
  color: #64748b;
  margin-bottom: 4px;
  display: block;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* ── Read-only inputs ── */
.form-control[readonly], input[readonly] {
  background: #f8fafc !important;
  color: #0d2137 !important;
  border: 1.5px solid #e2e8f0 !important;
  font-size: 13px !important;
}

/* ── Checkboxes ── */
.check-item {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 6px 0;
  font-size: 13px;
  color: #0d2137;
  font-family: 'DM Sans', sans-serif;
}
.check-item input[type="checkbox"] {
  width: 15px !important;
  height: 15px !important;
  accent-color: #163552;
}

/* ── Tables ── */
.profile-table th {
  background: #f8fafc;
  font-size: 11px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  color: #64748b;
  padding: 10px 14px !important;
  border-bottom: 1px solid #e2e8f0 !important;
}
.profile-table td {
  font-size: 13px;
  color: #0d2137;
  padding: 9px 14px !important;
  vertical-align: middle;
  border-color: #f1f5f9 !important;
}
.profile-table tbody tr:hover { background: #f8fafc; }

/* ── Intake field rows ── */
.intake-row {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 8px 0;
  border-bottom: 1px solid #f1f5f9;
}
.intake-row:last-child { border-bottom: none; }
.intake-key {
  font-size: 11px;
  font-weight: 600;
  color: #64748b;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  min-width: 160px;
  padding-top: 2px;
}
.intake-val {
  font-size: 13px;
  color: #0d2137;
  flex: 1;
}

/* ── Badge pill ── */
.tag-pill {
  display: inline-block;
  background: rgba(22,53,82,0.08);
  color: #163552;
  font-size: 11.5px;
  font-weight: 500;
  padding: 3px 10px;
  border-radius: 20px;
  margin: 3px 3px 3px 0;
  font-family: 'DM Sans', sans-serif;
}
</style>
</head>
<body>

<?php include 'layout/sidebar.php'; ?>

<div class="content">

  <?php include 'layout/topbar.php'; ?>

  <!-- PAGE HEADER -->
  <div class="page-header">
    <div class="page-header-label">Barangay Portal — AAPSystem</div>
    <div class="page-header-title">
      <?= htmlspecialchars(($beneficiary['first_name'] ?? '') . ' ' . ($beneficiary['last_name'] ?? '')) ?>
      <span style="font-size:14px; font-weight:400; color:rgba(255,255,255,0.55); margin-left:10px;">Beneficiary Profile</span>
    </div>
  </div>

  <div class="profile-body">

    <!-- ① CLIENT INFO -->
    <?php if ($client): ?>
    <div class="section-card">
      <div class="section-card-header">
        <div class="section-card-icon" style="background:rgba(13,33,55,0.08); color:#1e4a72;">
          <i class="bi bi-person-lines-fill"></i>
        </div>
        <span class="section-card-title">Client / Requestor Information</span>
      </div>
      <div class="section-card-body">
        <div class="row g-3">
          <?php
          $clientFields = [
            ['Last Name',                   $client['last_name']                  ?? '', 3],
            ['First Name',                  $client['first_name']                 ?? '', 3],
            ['Middle Name',                 $client['middle_name']                ?? '', 3],
            ['Ext',                         $client['ext']                        ?? '', 3],
            ['Street Address',              $client['street_address']             ?? '', 4],
            ['Barangay',                    $client['barangay']                   ?? '', 4],
            ['City / Municipality',         $client['city']                       ?? '', 4],
            ['Province',                    $client['province']                   ?? '', 4],
            ['Region',                      $client['region']                     ?? '', 4],
            ['Mobile Number',               $client['mobile_number']              ?? '', 4],
            ['Birthdate',                   $client['birthdate']                  ?? '', 4],
            ['Age',                         $client['age']                        ?? '', 2],
            ['Sex',                         $client['sex']                        ?? '', 3],
            ['Civil Status',                $client['civil_status']               ?? '', 3],
            ['Occupation',                  $client['occupation']                 ?? '', 4],
            ['Monthly Income',              $client['monthly_income']             ?? '', 4],
            ['Relationship to Beneficiary', $client['relationship_to_beneficiary'] ?? '', 4],
          ];
          foreach ($clientFields as [$lbl, $val, $col]): ?>
          <div class="col-md-<?= $col ?>">
            <label class="field-label"><?= htmlspecialchars($lbl) ?></label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($val) ?>" readonly>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- ② BENEFICIARY INFO -->
    <div class="section-card">
      <div class="section-card-header">
        <div class="section-card-icon" style="background:rgba(37,99,235,0.10); color:#2563eb;">
          <i class="bi bi-person-fill"></i>
        </div>
        <span class="section-card-title">Beneficiary Information</span>
      </div>
      <div class="section-card-body">
        <div class="row g-3">
          <?php
          $benFields = [
            ['Last Name',       $beneficiary['last_name']      ?? '', 3],
            ['First Name',      $beneficiary['first_name']     ?? '', 3],
            ['Middle Name',     $beneficiary['middle_name']    ?? '', 3],
            ['Ext',             $beneficiary['ext']            ?? '', 3],
            ['Street Address',  $beneficiary['street_address'] ?? '', 4],
            ['Barangay',        $beneficiary['barangay']       ?? '', 4],
            ['City',            $beneficiary['city']           ?? '', 4],
            ['Province',        $beneficiary['province']       ?? '', 4],
            ['Region',          $beneficiary['region']         ?? '', 4],
            ['Mobile Number',   $beneficiary['mobile_number']  ?? '', 4],
            ['Birthdate',       $beneficiary['birthdate']      ?? '', 4],
            ['Age',             $beneficiary['age']            ?? '', 2],
            ['Sex',             $beneficiary['sex']            ?? '', 3],
            ['Civil Status',    $beneficiary['civil_status']   ?? '', 3],
            ['Occupation',      $beneficiary['occupation']     ?? '', 4],
            ['Monthly Income',  $beneficiary['monthly_income'] ?? '', 4],
            ['Priority Score',  $beneficiary['priority_score'] ?? '', 3],
          ];
          foreach ($benFields as [$lbl, $val, $col]): ?>
          <div class="col-md-<?= $col ?>">
            <label class="field-label"><?= htmlspecialchars($lbl) ?></label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($val) ?>" readonly>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- ③ FAMILY COMPOSITION -->
    <div class="section-card">
      <div class="section-card-header">
        <div class="section-card-icon" style="background:rgba(34,197,94,0.10); color:#16a34a;">
          <i class="bi bi-people-fill"></i>
        </div>
        <span class="section-card-title">Family Composition</span>
      </div>
      <div class="section-card-body" style="padding:0;">
        <table class="table profile-table mb-0">
          <thead>
            <tr>
              <th>Full Name</th>
              <th>Relationship</th>
              <th>Age</th>
              <th>Occupation</th>
              <th>Monthly Income</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $familyRows = [];
            while ($row = $family->fetch_assoc()) $familyRows[] = $row;
            if ($familyRows):
              foreach ($familyRows as $row): ?>
            <tr>
              <td><?= htmlspecialchars($row['full_name'] ?? '—') ?></td>
              <td><?= htmlspecialchars($row['relationship_to_beneficiary'] ?? '—') ?></td>
              <td><?= htmlspecialchars($row['age'] ?? '—') ?></td>
              <td><?= htmlspecialchars($row['occupation'] ?? '—') ?></td>
              <td>₱<?= number_format($row['monthly_income'] ?? 0, 2) ?></td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="5" class="text-center py-3" style="color:#94a3b8; font-size:13px;">No family members recorded.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ④ PREVIOUS DSWD ASSISTANCE -->
    <div class="section-card">
      <div class="section-card-header">
        <div class="section-card-icon" style="background:rgba(200,164,74,0.12); color:#c8a44a;">
          <i class="bi bi-award-fill"></i>
        </div>
        <span class="section-card-title">Previous DSWD Assistance</span>
      </div>
      <div class="section-card-body" style="padding:0;">
        <table class="table profile-table mb-0">
          <thead>
            <tr>
              <th>Assistance Type</th>
              <th>Date Received</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $assistRows = [];
            while ($row = $assistance->fetch_assoc()) $assistRows[] = $row;
            if ($assistRows):
              foreach ($assistRows as $row): ?>
            <tr>
              <td><?= htmlspecialchars($row['assistance_type']) ?></td>
              <td><?= htmlspecialchars($row['date_received']) ?></td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="2" class="text-center py-3" style="color:#94a3b8; font-size:13px;">No previous assistance recorded.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ⑤ GENERAL INTAKE -->
    <?php
    $intakeRows = [];
    while ($row = $intake->fetch_assoc()) $intakeRows[] = $row;
    if ($intakeRows):
      $row = $intakeRows[0];
    ?>
    <div class="section-card">
      <div class="section-card-header">
        <div class="section-card-icon" style="background:rgba(139,92,246,0.10); color:#7c3aed;">
          <i class="bi bi-clipboard2-fill"></i>
        </div>
        <span class="section-card-title">General Intake</span>
      </div>
      <div class="section-card-body">
        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <label class="field-label">Visit Type</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($row['visit_type'] ?? '') ?>" readonly>
          </div>
          <div class="col-md-4">
            <label class="field-label">Client Source</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($row['client_source'] ?? '') ?>" readonly>
          </div>
          <div class="col-md-4">
            <label class="field-label">Intake Date</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($row['intake_date'] ?? '') ?>" readonly>
          </div>
          <div class="col-md-4">
            <label class="field-label">Amount Needed</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($row['amount_needed'] ?? '') ?>" readonly>
          </div>
          <div class="col-md-8">
            <label class="field-label">Purpose of Assistance</label>
            <textarea class="form-control" rows="2" readonly><?= htmlspecialchars($row['purpose_of_assistance'] ?? '') ?></textarea>
          </div>
        </div>
        <div style="display:flex; gap:24px; flex-wrap:wrap;">
          <div class="check-item">
            <input type="checkbox" <?= !empty($row['aics']) ? 'checked' : '' ?> disabled>
            <span>AICS</span>
          </div>
          <div class="check-item">
            <input type="checkbox" <?= !empty($row['akap']) ? 'checked' : '' ?> disabled>
            <span>AKAP</span>
          </div>
          <?php if (!empty($row['others_program'])): ?>
          <div class="check-item">
            <input type="checkbox" checked disabled>
            <span>Others: <?= htmlspecialchars($row['others_program']) ?></span>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- ⑥ SECTORS & SUBCATEGORIES -->
    <div class="section-card">
      <div class="section-card-header">
        <div class="section-card-icon" style="background:rgba(224,82,82,0.10); color:#dc2626;">
          <i class="bi bi-tags-fill"></i>
        </div>
        <span class="section-card-title">Client Sector & Tags</span>
      </div>
      <div class="section-card-body">
        <p class="field-label mb-2">Target Sector</p>
        <div style="display:flex; flex-wrap:wrap; gap:4px; margin-bottom:16px;">
          <?php
          $sectorRows = [];
          while ($row = $sectors->fetch_assoc()) $sectorRows[] = $row;
          if ($sectorRows):
            foreach ($sectorRows as $row):
          ?>
            <span class="tag-pill"><i class="bi bi-check2" style="color:#163552; margin-right:4px;"></i><?= htmlspecialchars($row['sector_name']) ?></span>
          <?php endforeach; else: ?>
            <span style="font-size:13px; color:#94a3b8;">None recorded.</span>
          <?php endif; ?>
        </div>

        <p class="field-label mb-2">Sub Category / Special Tags</p>
        <div style="display:flex; flex-wrap:wrap; gap:4px;">
          <?php
          $subRows = [];
          while ($row = $subcategories->fetch_assoc()) $subRows[] = $row;
          if ($subRows):
            foreach ($subRows as $row):
          ?>
            <span class="tag-pill" style="background:rgba(200,164,74,0.10); color:#92400e;"><?= htmlspecialchars($row['subcategory_name']) ?></span>
          <?php endforeach; else: ?>
            <span style="font-size:13px; color:#94a3b8;">None recorded.</span>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- BACK BUTTON -->
    <div class="mb-4">
      <a href="barangay_households.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Households
      </a>
    </div>

  </div><!-- /.profile-body -->
</div><!-- /.content -->

</body>
</html>
