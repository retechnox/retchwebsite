<?php
session_start();
include 'db.php';

// Safe migration: ensure internships has payment_plans column
$hasInternPlans = $pdo->query("SHOW COLUMNS FROM internships LIKE 'payment_plans'")->fetch();
if (!$hasInternPlans) {
    $pdo->exec("ALTER TABLE internships ADD COLUMN payment_plans TEXT DEFAULT NULL");
}

function parseInternshipPlans(array $post): ?string
{
    $labels = $post['plan_label'] ?? [];
    $amounts = $post['plan_amount'] ?? [];
    if (!is_array($labels) || !is_array($amounts)) {
        return null;
    }
    $plans = [];
    $count = max(count($labels), count($amounts));
    for ($i = 0; $i < $count; $i++) {
        $label = trim((string)($labels[$i] ?? ''));
        $amount = trim((string)($amounts[$i] ?? ''));
        if ($label !== '' || $amount !== '') {
            $plans[] = [
                'label' => $label !== '' ? $label : 'Standard Plan',
                'amount' => $amount
            ];
        }
    }
    return !empty($plans) ? json_encode($plans, JSON_UNESCAPED_UNICODE) : null;
}

function decodeInternshipPlans(?string $raw): array
{
    if (!$raw) {
        return [];
    }
    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        return [];
    }
    return array_values(array_filter($decoded, function ($item) {
        return is_array($item) && (trim((string)($item['label'] ?? '')) !== '' || trim((string)($item['amount'] ?? '')) !== '');
    }));
}

// Handle Internship Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_internship'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $gpay_link = $_POST['gpay_link'];
    $amount = trim((string)($_POST['amount'] ?? ''));
    $whatsapp_message = $_POST['whatsapp_message'];
    $paymentPlansJson = parseInternshipPlans($_POST);
    if ($amount === '' && $paymentPlansJson !== null) {
        $decodedFirst = json_decode($paymentPlansJson, true);
        $amount = preg_replace('/[^0-9.]/', '', (string)($decodedFirst[0]['amount'] ?? '0')) ?: '0';
    }

    // Handle Image Upload for Registration Display
    $uploadDir = __DIR__ . '/uploads/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Upload Image for Display
    $displayImageName = basename($_FILES['display_image']['name']);
    $displayImagePath = $uploadDir . $displayImageName;

    if (move_uploaded_file($_FILES['display_image']['tmp_name'], $displayImagePath)) {
        $displayImageUploaded = true;
        $displayImagePathForDB = 'uploads/' . $displayImageName;
    } else {
        $displayImageUploaded = false;
    }

    // Handle QR Code Upload
    $qrCodeName = basename($_FILES['qr_code']['name']);
    $qrCodePath = $uploadDir . $qrCodeName;


    if (move_uploaded_file($_FILES['qr_code']['tmp_name'], $qrCodePath)) {
        $qrCodePathForDB = 'uploads/' . $qrCodeName;

        // Insert into the database using the relative paths
        $stmt = $pdo->prepare("INSERT INTO internships (title, description, gpay_link, qr_code_image, amount, payment_plans, whatsapp_message, display_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $gpay_link, $qrCodePathForDB, $amount, $paymentPlansJson, $whatsapp_message, $displayImagePathForDB]);
        echo "<div class='alert alert-success'>Internship added successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Failed to upload QR Code.</div>";
    }
}

// Handle Updating Payment Boxes for an Existing Internship
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_intern_plans'])) {
    $internId = (int)($_POST['internship_id'] ?? 0);
    if ($internId > 0) {
        $paymentPlansJson = parseInternshipPlans($_POST);
        $stmt = $pdo->prepare("UPDATE internships SET payment_plans = ? WHERE id = ?");
        $stmt->execute([$paymentPlansJson, $internId]);
        echo "<div class='alert alert-success'>Internship payment boxes updated!</div>";
    }
}

// Handle Registration Approval
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['approve'])) {
    $registration_id = $_POST['registration_id'];
    $stmt = $pdo->prepare("UPDATE internship_registrations SET status = 'approved' WHERE id = ?");
    $stmt->execute([$registration_id]);
    echo "<div class='alert alert-success'>Registration approved successfully!</div>";
}

// Handle Registration Deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete'])) {
    $registration_id = $_POST['registration_id'];
    $stmt = $pdo->prepare("DELETE FROM internship_registrations WHERE id = ? AND status = 'pending'");
    $stmt->execute([$registration_id]);
    echo "<div class='alert alert-danger'>Registration deleted successfully!</div>";
}

// Fetch All Internships
$internships = $pdo->query("SELECT * FROM internships")->fetchAll();

// Fetch All Pending Registrations
$registrations = $pdo->query("SELECT r.*, i.title, i.whatsapp_message FROM internship_registrations r JOIN internships i ON r.internship_id = i.id WHERE r.status = 'pending'")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Internships</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-5">
        <h2>Add New Internship</h2>
        <form action="admin_internship.php" method="post" enctype="multipart/form-data">
            <!-- Display Image Upload Field -->
            <div class="form-group">
                <label for="display_image">Image for Registration Display</label>
                <input type="file" class="form-control-file" id="display_image" name="display_image" required>
            </div>
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label for="gpay_link">GPay Link</label>
                <p>upi://pay?pa=techtopservice1@oksbi&pn=Tech%Top&am=100.00&cu=INR</p>
                <input type="text" class="form-control" id="gpay_link" name="gpay_link" required>
            </div>
            <div class="form-group">
                <label for="amount">Default Amount (₹)</label>
                <input type="number" class="form-control" id="amount" name="amount" step="0.01" required>
            </div>
            <div class="form-group">
                <label class="d-flex justify-content-between align-items-center">
                    <span>Payment / Package Boxes (Optional — Add 1, 2, 3, 4+ boxes)</span>
                    <button type="button" class="btn btn-sm btn-info" onclick="addInternPlanRow('addInternPlans')">+ Add Payment Box</button>
                </label>
                <div id="addInternPlans" class="p-3 border rounded bg-light">
                    <div class="form-row align-items-center mb-2 intern-plan-row">
                        <div class="col-md-7 mb-1 mb-md-0">
                            <input type="text" class="form-control form-control-sm" name="plan_label[]" placeholder="For What (e.g. Online 1 Week / Internship + Workshop)">
                        </div>
                        <div class="col-md-4 mb-1 mb-md-0">
                            <input type="text" class="form-control form-control-sm" name="plan_amount[]" placeholder="Amount ₹ (e.g. 799)">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-sm btn-danger btn-block" onclick="removeInternPlanRow(this)">&times;</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label for="qr_code">QR Code</label>
                <input type="file" class="form-control-file" id="qr_code" name="qr_code" required>
            </div>
            <div class="form-group">
                <label for="whatsapp_message">WhatsApp Message</label>
                <textarea class="form-control" id="whatsapp_message" name="whatsapp_message" rows="2"
                    required></textarea>
            </div>
            <button type="submit" name="add_internship" class="btn btn-primary">Add Internship</button>
        </form>

        <hr>

        <!-- Display Image if uploaded -->
        <?php if (isset($displayImageUploaded) && $displayImageUploaded): ?>
            <div class="display-image-container mb-4">
                <img src="<?php echo htmlspecialchars($displayImagePath); ?>" class="img-fluid" alt="Display Image">
            </div>
        <?php endif; ?>

        <hr>

        <h3 class="mt-4">Manage Internship Payment Boxes</h3>
        <?php if (!empty($internships)): ?>
            <div class="row mb-4">
                <?php foreach ($internships as $internItem): ?>
                    <?php
                        $itemPlans = decodeInternshipPlans($internItem['payment_plans'] ?? null);
                        $editRows = !empty($itemPlans) ? $itemPlans : [['label' => '', 'amount' => '']];
                    ?>
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-2"><?php echo htmlspecialchars($internItem['title']); ?></h5>
                                <form action="admin_internship.php" method="post">
                                    <input type="hidden" name="internship_id" value="<?php echo (int)$internItem['id']; ?>">
                                    <div id="editInternPlans<?php echo (int)$internItem['id']; ?>" class="mb-2">
                                        <?php foreach ($editRows as $er): ?>
                                            <div class="form-row align-items-center mb-2 intern-plan-row">
                                                <div class="col-7">
                                                    <input type="text" class="form-control form-control-sm" name="plan_label[]" value="<?php echo htmlspecialchars($er['label'] ?? ''); ?>" placeholder="For What (e.g. Online 1 Week)">
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control form-control-sm" name="plan_amount[]" value="<?php echo htmlspecialchars($er['amount'] ?? ''); ?>" placeholder="Amount ₹">
                                                </div>
                                                <div class="col-1">
                                                    <button type="button" class="btn btn-sm btn-danger btn-block" onclick="removeInternPlanRow(this)">&times;</button>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-info mr-2" onclick="addInternPlanRow('editInternPlans<?php echo (int)$internItem['id']; ?>')">+ Add Payment Box</button>
                                    <button type="submit" name="update_intern_plans" class="btn btn-sm btn-success">Save Payment Boxes</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <hr>

        <h3>Pending Registrations</h3>
        <?php if (count($registrations) > 0): ?>
            <ul class="list-group">
                <?php foreach ($registrations as $registration): ?>
                    <li class="list-group-item">
                        <strong>Internship:</strong> <?php echo htmlspecialchars($registration['title']); ?><br>
                        <strong>Name:</strong> <?php echo htmlspecialchars($registration['student_name']); ?><br>
                        <strong>Phone:</strong> <?php echo htmlspecialchars($registration['phone_number']); ?><br>
                        <strong>Email:</strong> <?php echo htmlspecialchars($registration['email']); ?><br>
                        <strong>College Name:</strong> <?php echo htmlspecialchars($registration['college_name']); ?><br>
                        <strong>Department & Year:</strong>
                        <?php echo htmlspecialchars($registration['department']) . ', ' . htmlspecialchars($registration['year']); ?><br>
                        <strong>Referral Code:</strong> <?php echo htmlspecialchars($registration['referral_code']); ?><br>
                        <strong>Remarks:</strong> <?php echo htmlspecialchars($registration['remarks']); ?><br>
                        <strong>Remarks:</strong> <?php echo htmlspecialchars($registration['screenshot_image']); ?><br>
                        <a href="/retech/<?php echo htmlspecialchars($registration['screenshot_image']); ?>" target="_blank">
                            <img src="/retech/<?php echo htmlspecialchars($registration['screenshot_image']); ?>"
                                class="screenshot-image" alt="Screenshot">
                        </a>



                        <!-- Approve Button -->
                        <form action="admin_internship.php" method="post" style="display:inline-block;">
                            <input type="hidden" name="registration_id" value="<?php echo $registration['id']; ?>">
                            <button type="submit" name="approve" class="btn btn-success btn-sm">Approve</button>
                        </form>

                        <!-- Delete Button -->
                        <form action="admin_internship.php" method="post" style="display:inline-block;">
                            <input type="hidden" name="registration_id" value="<?php echo $registration['id']; ?>">
                            <button type="submit" name="delete" class="btn btn-danger btn-sm">Delete</button>
                        </form>

                        <?php if ($registration['phone_number']): ?>
                            <a href="https://wa.me/<?php echo htmlspecialchars($registration['phone_number']); ?>?text=<?php echo urlencode($registration['whatsapp_message']); ?>"
                                target="_blank" class="btn btn-info btn-sm mt-2">
                                Contact via WhatsApp
                            </a>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No pending registrations.</p>
        <?php endif; ?>

    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        function addInternPlanRow(containerId) {
            const c = document.getElementById(containerId);
            if (!c) return;
            const row = document.createElement('div');
            row.className = 'form-row align-items-center mb-2 intern-plan-row';
            row.innerHTML = `
                <div class="col-7 mb-1 mb-md-0">
                    <input type="text" class="form-control form-control-sm" name="plan_label[]" placeholder="For What (e.g. 2 Weeks Internship)">
                </div>
                <div class="col-4 mb-1 mb-md-0">
                    <input type="text" class="form-control form-control-sm" name="plan_amount[]" placeholder="Amount ₹ (e.g. 999)">
                </div>
                <div class="col-1">
                    <button type="button" class="btn btn-sm btn-danger btn-block" onclick="removeInternPlanRow(this)">&times;</button>
                </div>
            `;
            c.appendChild(row);
        }
        function removeInternPlanRow(btn) {
            const row = btn.closest('.intern-plan-row');
            const parent = row.parentElement;
            if (parent.querySelectorAll('.intern-plan-row').length > 1) {
                row.remove();
            } else {
                row.querySelectorAll('input').forEach(i => i.value = '');
            }
        }
    </script>

    <style>
        .screenshot-image {
            max-width: 100px;
            max-height: 100px;
            object-fit: cover;
            margin: 10px 0;
        }

        .display-image-container {
            text-align: center;
        }

        .display-image-container img {
            max-width: 100%;
            height: auto;
        }
    </style>
</body>

</html>