<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../includes/summer_prereg_system.php';

$flashSuccess = '';
$flashError = '';
$pdo = null;

$getPdo = static function () use (&$pdo): PDO {
    if ($pdo === null) {
        $pdo = include __DIR__ . '/../db.php';
        rtxSummerPreRegEnsureSchema($pdo);
    }
    return $pdo;
};

if (isset($_GET['refresh'])) {
    rtxCacheInvalidate('admin_summer_prereg_snapshot');
}

if (isset($_GET['download_csv'])) {
    $pdo = $getPdo();
    $rows = $pdo->query("SELECT * FROM summer_prereg_queue ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="summer-internship-pre-reg-pending-' . date('Ymd-His') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Pre-Reg ID', 'Timestamp (IST)', 'Role', 'Student Name', 'College Name', 'Contact Number', 'Selected Topics', 'Friends / Group Size', 'Mode', 'Location / Online Type', 'Preferred Month', 'Duration', 'Notes', 'Sync Status', 'Last Error']);
    foreach ($rows as $r) {
        fputcsv($out, [
            $r['prereg_id'],
            $r['created_at'],
            $r['role_type'] ?? 'Student Pre-Reg',
            $r['student_name'],
            $r['college_name'],
            $r['contact_number'],
            $r['topics_text'],
            $r['group_size'],
            $r['mode'],
            $r['location_choice'],
            $r['preferred_month'] ?? '',
            $r['duration'] ?? '',
            $r['notes'] ?? '',
            $r['sync_status'],
            $r['last_error'],
        ]);
    }
    fclose($out);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = $getPdo();
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'save_summer_gas_url') {
            $newUrl = trim((string)($_POST['summer_prereg_gas_url'] ?? ''));
            rtxRegSetSetting($pdo, 'summer_prereg_gas_url', $newUrl);
            rtxCacheInvalidate('admin_summer_prereg_snapshot', 'reg_public_bundle');
            $res = rtxSummerPreRegInitDriveSheet($pdo);
            if (!empty($res['ok'])) {
                $flushRes = rtxSummerPreRegFlushQueue($pdo, 50);
                $extra = $flushRes['synced'] > 0 ? (' Synced ' . $flushRes['synced'] . ' queued row(s) and cleared them from Admin.') : '';
                $flashSuccess = 'Saved URL & connected "' . ($res['sheetName'] ?? 'Summer Internship Pre Reg') . '" Excel in Google Drive!' . $extra;
            } else {
                $flashError = 'URL saved, but Drive connection check returned: ' . ($res['error'] ?? 'Unknown error');
            }
        } elseif ($action === 'init_drive_sheet') {
            $res = rtxSummerPreRegInitDriveSheet($pdo);
            if (!empty($res['ok'])) {
                $flashSuccess = 'Google Drive Excel "' . ($res['sheetName'] ?? 'Summer Internship Pre Reg') . '" is connected and ready!';
            } else {
                $flashError = 'Could not connect Drive Excel: ' . ($res['error'] ?? 'Unknown error');
            }
        } elseif ($action === 'sync_all_queue') {
            $res = rtxSummerPreRegFlushQueue($pdo, 50);
            if ($res['checked'] === 0) {
                $flashSuccess = 'No pending records in Admin. Everything is already in Google Drive Excel!';
            } elseif ($res['failed'] === 0) {
                $flashSuccess = 'Synced ' . $res['synced'] . ' record(s) to "Summer Internship Pre Reg" Drive Excel and automatically removed them from Admin.';
            } else {
                $flashError = 'Synced: ' . $res['synced'] . ', Remaining Failed: ' . $res['failed'] . '. Last error: ' . $res['lastError'];
            }
        } elseif ($action === 'sync_one') {
            $rowId = (int)($_POST['row_id'] ?? 0);
            $stmt = $pdo->prepare("SELECT * FROM summer_prereg_queue WHERE id = ? LIMIT 1");
            $stmt->execute([$rowId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                $flashError = 'Record not found (it may already be synced and removed).';
            } else {
                $res = rtxSummerPreRegSyncRow($pdo, $row);
                if (!empty($res['ok'])) {
                    $flashSuccess = 'Synced "' . $row['student_name'] . '" to Google Drive Excel and removed from Admin.';
                } else {
                    $flashError = 'Sync failed: ' . ($res['error'] ?? 'Unknown error');
                }
            }
        } elseif ($action === 'delete_one') {
            $rowId = (int)($_POST['row_id'] ?? 0);
            $pdo->prepare("DELETE FROM summer_prereg_queue WHERE id = ?")->execute([$rowId]);
            rtxCacheInvalidate('admin_summer_prereg_snapshot');
            $flashSuccess = 'Record removed from Admin.';
        }
    } catch (Throwable $e) {
        $flashError = $e->getMessage();
    }
}

$snapshot = rtxCacheGet('admin_summer_prereg_snapshot', 30);
if ($snapshot === null || !isset($snapshot['rows'], $snapshot['settings'])) {
    $pdo = $getPdo();
    $settings = $pdo->query("SELECT setting_key, setting_value FROM reg_settings WHERE setting_key IN ('summer_prereg_gas_url','gas_web_app_url','gas_secret','summer_prereg_sheet_id','summer_prereg_sheet_url','summer_prereg_synced_count')")->fetchAll(PDO::FETCH_KEY_PAIR);
    $envUrl = trim((string)(getenv('RTX_GAS_WEBAPP_URL') ?: ''));
    $envSecret = trim((string)(getenv('RTX_GAS_SECRET') ?: ''));
    if ($envUrl !== '' && trim((string)($settings['gas_web_app_url'] ?? '')) === '') {
        $settings['gas_web_app_url'] = $envUrl;
    }
    if ($envSecret !== '') {
        $settings['gas_secret'] = $envSecret;
    }
    $rows = $pdo->query("SELECT * FROM summer_prereg_queue ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
    $snapshot = compact('settings', 'rows');
    rtxCacheSet('admin_summer_prereg_snapshot', $snapshot);
} else {
    $settings = $snapshot['settings'];
    $rows = $snapshot['rows'];
}

$sheetUrl = (string)($settings['summer_prereg_sheet_url'] ?? '');
$exportXlsxUrl = $sheetUrl !== '' ? rtxRegBuildSheetExportUrl($sheetUrl) : '';
$syncedCount = (int)($settings['summer_prereg_synced_count'] ?? 0);
$needsCodeUpdate = false;
foreach ($rows as $r) {
    if (stripos((string)($r['last_error'] ?? ''), 'Unsupported action') !== false) {
        $needsCodeUpdate = true;
        break;
    }
}
if (stripos($flashError, 'Unsupported action') !== false) {
    $needsCodeUpdate = true;
}

$rawGasCode = @file_get_contents(__DIR__ . '/../google_apps_script/Code.gs') ?: '';
$activeSecret = (string)($settings['gas_secret'] ?? '');
if ($rawGasCode !== '' && $activeSecret !== '') {
    $rawGasCode = str_replace('PASTE_YOUR_ADMIN_SECRET_HERE', $activeSecret, $rawGasCode);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Summer Internship Pre-Registration &amp; Drive Excel | Retechnox Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f1f5f9; color: #0c1d33; }
        .admin-top { background: linear-gradient(135deg, #050a14 0%, #0c1d33 100%); color: #fff; padding: 14px 20px; border-bottom: 3px solid #0ea5e9; }
        .panel-card { background: #fff; border: 1px solid #dbe7f3; border-radius: 14px; padding: 20px; box-shadow: 0 6px 18px rgba(12, 29, 51, 0.04); }
        .stat-box { background: #fff; border: 1px solid #dbe7f3; border-radius: 12px; padding: 14px 16px; }
        .btn-accent { background: #0ea5e9; border-color: #0ea5e9; color: #fff; font-weight: 600; }
        .btn-accent:hover { background: #0284c7; border-color: #0284c7; color: #fff; }
        .table thead th { background: #0c1d33; color: #fff; font-size: 0.78rem; white-space: nowrap; }
    </style>
</head>
<body>
<div class="admin-top d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <div class="small text-info fw-semibold">RETECHNOX ADMIN CONSOLE</div>
        <h5 class="mb-0 fw-bold"><i class="fas fa-sun me-2 text-info"></i>Summer Internship Pre-Registration &amp; Drive Excel</h5>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="../summer_internship_2027.php" target="_blank" class="btn btn-sm btn-info fw-semibold text-dark"><i class="fas fa-sun me-1"></i> 2027 Mega Series Page</a>
        <a href="../index.php" target="_blank" class="btn btn-sm btn-outline-info"><i class="fas fa-external-link-alt me-1"></i> Homepage Popup</a>
        <a href="admin_internships_v2.php?tab=settings" class="btn btn-sm btn-outline-light"><i class="fas fa-cog me-1"></i> GAS Settings</a>
        <a href="?refresh=1" class="btn btn-sm btn-outline-info"><i class="fas fa-sync-alt me-1"></i> Refresh</a>
        <a href="admin.php" class="btn btn-sm btn-light fw-semibold"><i class="fas fa-arrow-left me-1"></i> Dashboard</a>
    </div>
</div>

<div class="container-fluid px-3 px-md-4 py-4">
    <?php if ($flashSuccess !== ''): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-1"></i> <?php echo htmlspecialchars($flashSuccess); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($flashError !== ''): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle me-1"></i> <?php echo htmlspecialchars($flashError); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($needsCodeUpdate): ?>
        <div class="alert alert-warning border-warning">
            <div class="fw-bold mb-1"><i class="fas fa-code me-1"></i> One-time Google Apps Script Update Needed</div>
            <div class="small mb-2">
                Your connected Apps Script Web App needs the updated <code>Code.gs</code> handler (<code>submit_summer_prereg</code>) to create and append to <strong>Summer Internship Pre Reg</strong> in Google Drive.
                Click <strong>Copy Updated Code.gs</strong> below, paste into <code>script.google.com</code>, click <strong>Deploy &rarr; Manage deployments &rarr; Edit &rarr; New version &rarr; Deploy</strong>, then click <strong>Sync All &amp; Remove from Admin</strong>!
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-success btn-sm fw-bold" onclick="copyUpdatedCodeGs()"><i class="fas fa-copy me-1"></i> Copy Updated Code.gs</button>
                <a href="https://script.google.com" target="_blank" class="btn btn-dark btn-sm"><i class="fas fa-external-link-alt me-1"></i> Open script.google.com</a>
            </div>
        </div>
    <?php endif; ?>

    <textarea id="sprGasCodeBox" class="d-none" readonly><?php echo htmlspecialchars($rawGasCode); ?></textarea>

    <!-- Dedicated Google Apps Script Web App URL Setup -->
    <div class="panel-card mb-4">
        <form method="POST" class="row g-2 align-items-end">
            <input type="hidden" name="action" value="save_summer_gas_url">
            <div class="col-lg-8">
                <label class="form-label small fw-bold mb-1">
                    <i class="fas fa-link text-primary me-1"></i> Summer Pre-Reg Google Apps Script Web App URL (<code>/exec</code>)
                </label>
                <input type="url" name="summer_prereg_gas_url" class="form-control"
                    value="<?php echo htmlspecialchars((string)($settings['summer_prereg_gas_url'] ?? '')); ?>"
                    placeholder="https://script.google.com/macros/s/.../exec (Paste your SUMMER PRE BOOK Web App URL here)">
            </div>
            <div class="col-lg-4 d-flex gap-2">
                <button type="submit" class="btn btn-accent w-100">
                    <i class="fas fa-plug me-1"></i> Save &amp; Connect Drive Excel
                </button>
            </div>
        </form>
        <div class="small text-secondary mt-2">
            Paste your <strong>SUMMER PRE BOOK</strong> deployment <code>/exec</code> URL above and click <strong>Save &amp; Connect Drive Excel</strong>. (If left blank, it falls back to the main Internship GAS URL.)
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-box">
                <div class="small text-secondary">Pending in Admin Queue</div>
                <div class="fs-4 fw-bold <?php echo count($rows) > 0 ? 'text-warning' : 'text-success'; ?>"><?php echo count($rows); ?></div>
                <div class="small text-muted">Auto-deleted from Admin after Drive Excel write</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-box">
                <div class="small text-secondary">Synced to Drive Excel</div>
                <div class="fs-4 fw-bold text-primary"><?php echo $syncedCount; ?></div>
                <div class="small text-muted">File: <strong>Summer Internship Pre Reg</strong></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-box">
                <div class="small text-secondary">Google Drive Excel File</div>
                <?php if ($sheetUrl !== ''): ?>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <a href="<?php echo htmlspecialchars($sheetUrl); ?>" target="_blank" class="btn btn-success btn-sm fw-semibold">
                            <i class="fas fa-file-excel me-1"></i> Open Summer Pre-Reg Excel
                        </a>
                        <?php if ($exportXlsxUrl): ?>
                            <a href="<?php echo htmlspecialchars($exportXlsxUrl); ?>" class="btn btn-outline-success btn-sm fw-semibold">
                                <i class="fas fa-download me-1"></i> .xlsx
                            </a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <form method="POST" class="mt-2">
                        <input type="hidden" name="action" value="init_drive_sheet">
                        <button type="submit" class="btn btn-accent btn-sm fw-semibold">
                            <i class="fas fa-plus-circle me-1"></i> Create "Summer Internship Pre Reg" in Drive
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="panel-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-0">Summer Pre-Registration Queue (Auto-Removed After Drive Excel Sync)</h5>
                <small class="text-secondary">
                    New submissions land here first and automatically transfer to the new <strong>Summer Internship Pre Reg</strong> Excel in Google Drive, then delete from this table to keep your hosting storage lean.
                </small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <form method="POST">
                    <input type="hidden" name="action" value="sync_all_queue">
                    <button type="submit" class="btn btn-warning btn-sm fw-bold">
                        <i class="fas fa-cloud-upload-alt me-1"></i> Sync Pending to Drive &amp; Remove from Admin (<?php echo count($rows); ?>)
                    </button>
                </form>
                <?php if (!empty($rows)): ?>
                    <a href="?download_csv=1" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-file-csv me-1"></i> Download Pending CSV
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <?php if (empty($rows)): ?>
            <div class="alert alert-success mb-0">
                <i class="fas fa-check-circle me-1"></i> Admin queue is clean (0 rows waiting). All synced Summer Internship Pre-Registrations live inside your <strong>Summer Internship Pre Reg</strong> Google Drive Excel!
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Pre-Reg ID &amp; Time</th>
                            <th>Student &amp; College</th>
                            <th>Contact</th>
                            <th>Selected Topics</th>
                            <th>Friends / Mode / Location</th>
                            <th>Sync Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td>
                                <code><?php echo htmlspecialchars($r['prereg_id']); ?></code>
                                <div class="mt-1"><span class="badge bg-dark"><?php echo htmlspecialchars((string)($r['role_type'] ?? 'Student Pre-Reg')); ?></span></div>
                                <div class="small text-muted"><?php echo htmlspecialchars($r['created_at']); ?></div>
                            </td>
                            <td>
                                <div class="fw-bold"><?php echo htmlspecialchars($r['student_name']); ?></div>
                                <div class="small text-secondary"><?php echo htmlspecialchars($r['college_name']); ?></div>
                                <?php if (!empty($r['notes'])): ?>
                                    <div class="small text-muted mt-1"><?php echo nl2br(htmlspecialchars($r['notes'])); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="fw-semibold"><?php echo htmlspecialchars($r['contact_number']); ?></td>
                            <td class="small" style="max-width:260px;">
                                <?php echo htmlspecialchars($r['topics_text']); ?>
                                <?php if (!empty($r['preferred_month']) || !empty($r['duration'])): ?>
                                    <div class="text-primary fw-semibold mt-1"><?php echo htmlspecialchars((string)($r['preferred_month'] ?? '')); ?> &bull; <?php echo htmlspecialchars((string)($r['duration'] ?? '')); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="small">
                                <span class="badge bg-info text-dark">Friends: <?php echo htmlspecialchars($r['group_size']); ?></span>
                                <span class="badge bg-primary"><?php echo htmlspecialchars($r['mode']); ?></span>
                                <div class="fw-semibold mt-1"><?php echo htmlspecialchars($r['location_choice']); ?></div>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $r['sync_status'] === 'failed' ? 'danger' : 'warning text-dark'; ?>">
                                    <?php echo strtoupper(htmlspecialchars($r['sync_status'])); ?>
                                </span>
                                <?php if (!empty($r['last_error'])): ?>
                                    <div class="small text-danger mt-1" style="max-width:220px;"><?php echo htmlspecialchars($r['last_error']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    <form method="POST">
                                        <input type="hidden" name="action" value="sync_one">
                                        <input type="hidden" name="row_id" value="<?php echo (int)$r['id']; ?>">
                                        <button type="submit" class="btn btn-success btn-sm w-100">
                                            <i class="fas fa-file-excel me-1"></i> Sync &amp; Remove
                                        </button>
                                    </form>
                                    <form method="POST" onsubmit="return confirm('Delete this pre-registration row from Admin?');">
                                        <input type="hidden" name="action" value="delete_one">
                                        <input type="hidden" name="row_id" value="<?php echo (int)$r['id']; ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" defer></script>
<script>
function copyUpdatedCodeGs() {
    const box = document.getElementById('sprGasCodeBox');
    if (!box || !box.value) {
        alert('Code.gs could not be loaded.');
        return;
    }
    navigator.clipboard.writeText(box.value).then(() => {
        alert('Updated Code.gs copied! Paste into script.google.com, Deploy -> New version, then click Sync Pending to Drive.');
    }).catch(() => {
        window.prompt('Copy Code.gs URL/Go to GAS Settings tab in Internship Reg Admin to view full Code.gs:', '');
    });
}
</script>
</body>
</html>
