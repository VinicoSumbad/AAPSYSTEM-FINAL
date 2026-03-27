<?php
session_start();
include __DIR__ . '/../config/db.php';

// Only Barangay users
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Barangay') {
    header("Location: ../login.php");
    exit;
}

$barangay_name = $_SESSION['barangay'] ?? '';
if (!$barangay_name) die("Invalid barangay session.");

// Get search & sort filters
$search = trim($_GET['search'] ?? '');
$sort   = $_GET['sort'] ?? '';

// Build SQL — query beneficiaries table the same way barangay_household_table.php does
$sql = "SELECT * FROM beneficiaries WHERE barangay = ? AND status = 'active'";
$params = [$barangay_name];
$types  = "s";

// Search filter (household head = last_name + first_name)
if ($search !== '') {
    $sql .= " AND CONCAT(last_name, ' ', first_name) LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}

// Sorting
switch ($sort) {
    case 'az':             $sql .= " ORDER BY last_name ASC";  break;
    case 'za':             $sql .= " ORDER BY last_name DESC"; break;
    case 'high_priority':  $sql .= " ORDER BY priority_score DESC"; break;
    case 'low_priority':   $sql .= " ORDER BY priority_score ASC";  break;
    case 'highest_income': $sql .= " ORDER BY monthly_income DESC";  break;
    case 'lowest_income':  $sql .= " ORDER BY monthly_income ASC";   break;
    default:               $sql .= " ORDER BY last_name ASC";  break;
}

// Execute query
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Print <?= htmlspecialchars($barangay_name) ?> Households</title>
<link rel="stylesheet" href="../css/bootstrap.min.css">
<link rel="stylesheet" href="../css/bootstrap-icons-1.11.0/bootstrap-icons.css">
<style>
body { padding: 40px; font-family: Arial, sans-serif; }
h3 { margin-bottom: 4px; }
.subtitle { font-size: 13px; color: #555; margin-bottom: 20px; }
table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
table th, table td { border: 1px solid #000; padding: 8px; text-align: left; }
.signature { height: 35px; }
.printBtns { margin-bottom: 20px; }
@media print { .printBtns { display: none; } }
</style>
</head>
<body>

<div class="printBtns">
    <button onclick="window.print()" class="btn btn-primary btn-sm">
        <i class="bi bi-printer"></i> Print
    </button>
    <button onclick="window.location.href='barangay_households.php'" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Back
    </button>
</div>

<h3>Barangay <?= htmlspecialchars($barangay_name) ?> — Household Beneficiaries</h3>
<div class="subtitle">MSWDO of Lidlidda, Ilocos Sur &nbsp;|&nbsp; Printed: <?= date('F d, Y') ?></div>

<table>
<thead>
<tr>
    <th style="width:5%">#</th>
    <th style="width:35%">Full Name</th>
    <th style="width:20%">Monthly Income</th>
    <th style="width:15%">Priority Score</th>
    <th style="width:25%">Signature</th>
</tr>
</thead>
<tbody>
<?php if ($result->num_rows > 0): ?>
    <?php $i = 1; while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $i++ ?></td>
        <td><?= htmlspecialchars($row['last_name'] . ', ' . $row['first_name'] . ' ' . ($row['middle_name'] ?? '')) ?></td>
        <td>₱<?= number_format($row['monthly_income'] ?? 0, 2) ?></td>
        <td><?= htmlspecialchars($row['priority_score'] ?? 'N/A') ?></td>
        <td class="signature"></td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="5" class="text-center">No beneficiaries found for this barangay.</td>
</tr>
<?php endif; ?>
</tbody>
</table>

</body>
</html>
