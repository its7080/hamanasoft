<?php
require "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// ────────────────────────────────────────────────
// Filter + Pagination
// ────────────────────────────────────────────────
$filter = $_GET['filter'] ?? 'all';
$page   = max(1, (int)($_GET['page'] ?? 1));
$limit  = 20;
$offset = ($page - 1) * $limit;

$where = "";
if ($filter === "due")     $where = "WHERE DATEDIFF(expiry, CURDATE()) BETWEEN 0 AND 7";
if ($filter === "overdue") $where = "WHERE expiry < CURDATE()";
if ($filter === "today")   $where = "WHERE expiry = CURDATE()";

// ────────────────────────────────────────────────
// KPI counts
// ────────────────────────────────────────────────
$kpi = [
    'customers' => $conn->query("SELECT COUNT(*) c FROM customers")->fetch_assoc()['c'] ?? 0,
    'total'     => $conn->query("
        SELECT COUNT(*) c FROM (
            SELECT insurance d FROM customers WHERE insurance IS NOT NULL
            UNION ALL SELECT puc FROM customers WHERE puc IS NOT NULL
            UNION ALL SELECT tax FROM customers WHERE tax IS NOT NULL
            UNION ALL SELECT fitness FROM customers WHERE fitness IS NOT NULL
        ) x
    ")->fetch_assoc()['c'] ?? 0,
    'due'       => $conn->query("
        SELECT COUNT(*) c FROM (
            SELECT insurance d FROM customers WHERE DATEDIFF(insurance,CURDATE()) BETWEEN 0 AND 7
            UNION ALL SELECT puc FROM customers WHERE DATEDIFF(puc,CURDATE()) BETWEEN 0 AND 7
            UNION ALL SELECT tax FROM customers WHERE DATEDIFF(tax,CURDATE()) BETWEEN 0 AND 7
            UNION ALL SELECT fitness FROM customers WHERE DATEDIFF(fitness,CURDATE()) BETWEEN 0 AND 7
        ) x
    ")->fetch_assoc()['c'] ?? 0,
    'overdue'   => $conn->query("
        SELECT COUNT(*) c FROM (
            SELECT insurance d FROM customers WHERE insurance < CURDATE()
            UNION ALL SELECT puc FROM customers WHERE puc < CURDATE()
            UNION ALL SELECT tax FROM customers WHERE tax < CURDATE()
            UNION ALL SELECT fitness FROM customers WHERE fitness < CURDATE()
        ) x
    ")->fetch_assoc()['c'] ?? 0,
];

// ────────────────────────────────────────────────
// Count total filtered records (corrected version)
// ────────────────────────────────────────────────
$count_sql = "
SELECT COUNT(*) AS total FROM (
    SELECT insurance AS expiry FROM customers WHERE insurance IS NOT NULL
    UNION ALL
    SELECT puc     AS expiry FROM customers WHERE puc     IS NOT NULL
    UNION ALL
    SELECT tax     AS expiry FROM customers WHERE tax     IS NOT NULL
    UNION ALL
    SELECT fitness AS expiry FROM customers WHERE fitness IS NOT NULL
) reminders
$where
";

$result_count = $conn->query($count_sql);
if (!$result_count) {
    die("Count query failed: " . $conn->error);
}
$total_records = $result_count->fetch_assoc()['total'] ?? 0;
$total_pages   = max(1, ceil($total_records / $limit));

// ────────────────────────────────────────────────
// Main reminders query
// ────────────────────────────────────────────────
$sql = "
SELECT * FROM (
    SELECT id, name, mobile, vehicle_no, 'insurance' AS type, insurance AS expiry FROM customers WHERE insurance IS NOT NULL
    UNION ALL
    SELECT id, name, mobile, vehicle_no, 'puc', puc FROM customers WHERE puc IS NOT NULL
    UNION ALL
    SELECT id, name, mobile, vehicle_no, 'tax', tax FROM customers WHERE tax IS NOT NULL
    UNION ALL
    SELECT id, name, mobile, vehicle_no, 'fitness', fitness FROM customers WHERE fitness IS NOT NULL
) reminders
$where
ORDER BY expiry ASC
LIMIT $limit OFFSET $offset
";
$result = $conn->query($sql);

function reminderStatus($expiry) {
    if (empty($expiry)) return ["-", "secondary"];
    $days = floor((strtotime($expiry) - time()) / 86400);
    if ($days < 0) return ["Overdue", "danger"];
    if ($days <= 7) return ["Due in $days days", "warning"];
    return ["OK", "success"];
}

function isActive($current, $target) {
    return $current === $target ? 'border border-info border-3 shadow-lg' : '';
}

// Pagination URL builder
$query_string = http_build_query(['filter' => $filter]);
$base_url = "dashboard.php" . ($query_string ? "?$query_string&" : "?");
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard – Singur CMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-gradient: radial-gradient(circle at top, #0ea5e9, #020617 60%);
        }
        [data-bs-theme="light"] {
            --bs-body-bg: #f8f9fa;
            --bs-body-color: #212529;
        }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--bg-gradient);
            background-attachment: fixed;
            color: #e5e7eb;
            min-height: 100vh;
        }
        .card-glass {
            background: rgba(17,24,39,0.88);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.5);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card-glass:hover {
            transform: translateY(-4px);
            box-shadow: 0 30px 60px rgba(0,0,0,0.6);
        }
        .table thead th {
            color: #94a3b8;
            border-bottom: 1px solid #334155;
        }
        .table tbody tr:hover {
            background-color: rgba(2,6,23,0.7) !important;
        }
        .badge {
            font-weight: 500;
            padding: 0.45em 0.9em;
        }
        .btn-main {
            background: linear-gradient(135deg, #22d3ee, #0ea5e9);
            color: #0f172a;
            font-weight: 600;
            border: none;
        }
        .search-input {
            background: #0f172a;
            border: 1px solid #334155;
            color: #e2e8f0;
        }
        .search-input:focus {
            border-color: #22d3ee;
            box-shadow: 0 0 0 0.2rem rgba(34,211,238,0.25);
        }
        .pagination .page-link {
            background: #1e293b;
            border-color: #334155;
            color: #cbd5e1;
        }
        .pagination .page-item.active .page-link {
            background: #0ea5e9;
            border-color: #0ea5e9;
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold fs-4" href="#">⚡ Singur Energy Station</a>

        <div class="d-flex align-items-center gap-3 ms-auto">
            <span class="text-secondary">Welcome, <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></span>

            <a href="export.php" class="btn btn-outline-secondary btn-sm">Export</a>

            <form action="import.php" method="post" enctype="multipart/form-data" class="d-flex gap-2 m-0">
                <input type="file" name="file" class="form-control form-control-sm" accept=".csv" required>
                <button type="submit" class="btn btn-outline-secondary btn-sm">Import</button>
            </form>

            <button class="btn btn-outline-info btn-sm" onclick="toggleTheme()" title="Toggle theme">🌓</button>

            <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container my-5">

    <!-- KPI Cards -->
    <div class="row g-3 mb-5">
        <div class="col-md-3">
            <a href="?filter=all" class="text-decoration-none text-reset">
                <div class="card card-glass p-4 text-center <?= isActive($filter, 'all') ?>">
                    <h6 class="text-uppercase text-secondary mb-2">Total Customers</h6>
                    <h3 class="fw-bold"><?= number_format($kpi['customers']) ?></h3>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="?filter=all" class="text-decoration-none text-reset">
                <div class="card card-glass p-4 text-center <?= isActive($filter, 'all') ?>">
                    <h6 class="text-uppercase text-secondary mb-2">Total Reminders</h6>
                    <h3 class="fw-bold"><?= number_format($kpi['total']) ?></h3>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="?filter=due" class="text-decoration-none text-reset">
                <div class="card card-glass p-4 text-center <?= isActive($filter, 'due') ?>">
                    <h6 class="text-uppercase text-secondary mb-2">Due (≤ 7 days)</h6>
                    <h3 class="text-warning fw-bold"><?= number_format($kpi['due']) ?></h3>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="?filter=overdue" class="text-decoration-none text-reset">
                <div class="card card-glass p-4 text-center <?= isActive($filter, 'overdue') ?>">
                    <h6 class="text-uppercase text-secondary mb-2">Overdue</h6>
                    <h3 class="text-danger fw-bold"><?= number_format($kpi['overdue']) ?></h3>
                </div>
            </a>
        </div>
    </div>

    <!-- Controls -->
    <div class="d-flex flex-wrap gap-3 mb-4 align-items-center">
        <a href="customer_add.php" class="btn btn-main px-4">+ Add New Customer</a>

        <button class="btn btn-danger px-4" onclick="sendBulkOverdue()">
            Send SMS – All Overdue
        </button>

        <?php if ($filter !== 'all'): ?>
            <a href="dashboard.php" class="btn btn-outline-secondary">Clear Filter</a>
        <?php endif; ?>

        <small class="text-secondary ms-3">
            <?= number_format($total_records) ?> record<?= $total_records === 1 ? '' : 's' ?>
        </small>
    </div>

    <!-- Search -->
    <div class="mb-4">
        <input type="search" id="searchInput" class="form-control search-input py-3 fs-5" 
               placeholder="Search name, vehicle number, mobile...">
    </div>

    <!-- Table -->
    <div class="card card-glass p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-dark table-hover table-borderless mb-0">
                <thead class="table-dark">
                <tr>
                    <th class="ps-4"><input type="checkbox" onclick="toggleSelectAll(this)"></th>
                    <th>Customer</th>
                    <th>Vehicle</th>
                    <th>Type</th>
                    <th>Expiry</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()):
                    [$statusText, $statusClass] = reminderStatus($row['expiry']);
                ?>
                    <tr>
                        <td class="ps-4">
                            <input type="checkbox" class="row-checkbox" value="<?= $row['id'] ?>">
                        </td>
                        <td>
                            <div class="fw-medium"><?= htmlspecialchars($row['name'] ?? '-') ?></div>
                            <small class="text-muted"><?= htmlspecialchars($row['mobile'] ?? '-') ?></small>
                        </td>
                        <td class="fw-medium"><?= htmlspecialchars($row['vehicle_no'] ?? '-') ?></td>
                        <td class="text-capitalize"><?= $row['type'] ?></td>
                        <td><?= $row['expiry'] ?: '<span class="text-muted">—</span>' ?></td>
                        <td>
                            <span class="badge bg-<?= $statusClass ?>"><?= $statusText ?></span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex gap-2 justify-content-end flex-wrap">
                                <a href="customer_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <a href="customer_delete.php?id=<?= $row['id'] ?>" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Delete this customer permanently?')">
                                    Delete
                                </a>
                                <button class="btn btn-sm btn-outline-info"
                                        onclick="sendSingleReminder(
                                            '<?= addslashes($row['type']) ?>',
                                            '<?= addslashes($row['name']) ?>',
                                            '<?= addslashes($row['mobile']) ?>',
                                            '<?= addslashes($row['vehicle_no']) ?>',
                                            '<?= addslashes($row['expiry'] ?: '') ?>'
                                        )">
                                    SMS / WA
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <?php if ($result->num_rows === 0): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted fs-5">
                            No reminders found matching current filter.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <nav class="p-3 border-top border-secondary">
            <ul class="pagination justify-content-center mb-0">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= $base_url ?>page=<?= $page-1 ?>" aria-label="Previous">&laquo;</a>
                </li>

                <?php
                $range = 2;
                $start = max(1, $page - $range);
                $end   = min($total_pages, $page + $range);

                if ($start > 1) {
                    echo '<li class="page-item"><a class="page-link" href="'.$base_url.'page=1">1</a></li>';
                    if ($start > 2) echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
                }

                for ($i = $start; $i <= $end; $i++) {
                    $active = $i === $page ? ' active' : '';
                    echo "<li class=\"page-item$active\"><a class=\"page-link\" href=\"{$base_url}page=$i\">$i</a></li>";
                }

                if ($end < $total_pages) {
                    if ($end < $total_pages - 1) echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
                    echo '<li class="page-item"><a class="page-link" href="'.$base_url.'page='.$total_pages.'">'.$total_pages.'</a></li>';
                }
                ?>

                <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= $base_url ?>page=<?= $page+1 ?>" aria-label="Next">&raquo;</a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Theme toggle
function toggleTheme() {
    const html = document.documentElement;
    const current = html.getAttribute('data-bs-theme');
    const next = current === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-bs-theme', next);
    localStorage.setItem('theme', next);
}

if (localStorage.getItem('theme')) {
    document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme'));
} else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
    document.documentElement.setAttribute('data-bs-theme', 'dark');
}

// Client-side search (current page only)
document.getElementById('searchInput')?.addEventListener('input', function() {
    const term = this.value.toLowerCase().trim();
    document.querySelectorAll('tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
    });
});

// Select all checkbox
function toggleSelectAll(source) {
    document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = source.checked);
}

// Single reminder
function sendSingleReminder(type, name, mobile, vehicle, expiry) {
    if (!mobile) {
        alert("No mobile number available.");
        return;
    }

    const message = `Dear ${name},\nYour vehicle ${vehicle} ${type.toUpperCase()} expires on ${expiry || 'N/A'}.\nPlease renew soon.\n– Singur Energy Station`;

    const waUrl = `https://wa.me/91${mobile}?text=${encodeURIComponent(message)}`;
    window.open(waUrl, '_blank');

    // Optional: also call your SMS API
    fetch('api/send_sms.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ type, name, mobile, vehicle, date: expiry })
    }).catch(err => console.error('SMS API error:', err));
}

// Bulk overdue (very simple version)
function sendBulkOverdue() {
    if (!confirm("Send SMS to ALL currently visible overdue customers?\n\nThis action cannot be undone.")) return;

    fetch('api/bulk_sms.php', { method: 'POST' })
        .then(r => r.json())
        .then(data => alert(data.message || "Bulk SMS request sent."))
        .catch(() => alert("Error contacting bulk SMS endpoint."));
}
</script>

</body>
</html>