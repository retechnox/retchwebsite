<?php
include 'db.php'; // Include your database connection file

// Ensure payment_plans column exists for dynamic package boxes
$hasInternPlans = $pdo->query("SHOW COLUMNS FROM internships LIKE 'payment_plans'")->fetch();
if (!$hasInternPlans) {
    $pdo->exec("ALTER TABLE internships ADD COLUMN payment_plans TEXT DEFAULT NULL");
}

function decodeInternCardPlans(?string $raw, $fallbackAmount): array
{
    $plans = [];
    if ($raw) {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            foreach ($decoded as $item) {
                if (is_array($item) && (trim((string)($item['label'] ?? '')) !== '' || trim((string)($item['amount'] ?? '')) !== '')) {
                    $plans[] = [
                        'label' => trim((string)($item['label'] ?? 'Program Fee')),
                        'amount' => trim((string)($item['amount'] ?? ''))
                    ];
                }
            }
        }
    }
    if (empty($plans) && is_numeric($fallbackAmount) && (float)$fallbackAmount > 0) {
        $plans[] = [
            'label' => 'Internship Fee',
            'amount' => (string)$fallbackAmount
        ];
    }
    return $plans;
}

// Fetch all internships ordered by creation date (latest first)
$stmt = $pdo->query('SELECT * FROM internships ORDER BY created_at DESC');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Internships</title>
    <link rel="preconnect" href="https://stackpath.bootstrapcdn.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <style>
        body {
            background: linear-gradient(180deg, #050a14 0%, #091526 100%);
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
        }

        a, button, .btn {
            touch-action: manipulation;
        }

        .headline {
            color: #38bdf8;
            font-weight: 700;
            text-align: center;
            margin-bottom: 28px;
        }

        .card {
            position: relative;
            border-radius: 16px;
            border: 1px solid rgba(56, 189, 248, 0.28);
            transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
            background: linear-gradient(180deg, #0c1d33 0%, #081220 100%);
            z-index: 1;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .card:hover {
            transform: translateY(-4px);
            border-color: #38bdf8;
            box-shadow: 0 14px 32px rgba(14, 165, 233, 0.22);
        }

        .intern-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            background: #071222;
            border-bottom: 1px solid rgba(56, 189, 248, 0.14);
        }

        .intern-badge-type {
            background: rgba(56, 189, 248, 0.14);
            color: #38bdf8;
            border: 1px solid rgba(56, 189, 248, 0.45);
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .intern-badge-status {
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
        }

        .intern-badge-status.is-open {
            background: #e0f2fe;
            color: #0c1d33;
        }

        .intern-badge-status.is-closed {
            background: #1e293b;
            color: #cbd5e1;
        }

        .intern-poster-wrap {
            position: relative;
            background: #071222;
            padding: 10px 12px 6px;
            cursor: pointer;
            text-align: right;
        }

        .intern-poster-wrap img {
            width: 100%;
            height: auto;
            max-height: 340px;
            object-fit: contain;
            display: block;
            border-radius: 10px;
            background: #ffffff;
        }

        .intern-poster-zoom {
            margin-top: 6px;
            display: inline-block;
            background: rgba(5, 10, 20, 0.85);
            color: #38bdf8;
            border: 1px solid rgba(56, 189, 248, 0.4);
            border-radius: 999px;
            padding: 2px 9px;
            font-size: 0.68rem;
        }

        .card-body {
            color: #ffffff;
            padding: 16px 18px 18px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .card-title {
            font-size: 1.06rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 8px;
        }

        .intern-desc-preview {
            color: #cbd5e1;
            font-size: 0.84rem;
            line-height: 1.55;
            margin-bottom: 12px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .payment-mini-grid {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-bottom: 14px;
        }

        .payment-mini-box {
            background: rgba(5, 10, 20, 0.72);
            border: 1px solid rgba(56, 189, 248, 0.32);
            border-radius: 10px;
            padding: 8px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .payment-mini-label {
            font-size: 0.78rem;
            color: #e2e8f0;
            line-height: 1.35;
            white-space: normal;
            word-break: break-word;
            flex: 1;
        }

        .payment-mini-price {
            font-size: 0.95rem;
            font-weight: 800;
            color: #38bdf8;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .intern-actions {
            margin-top: auto;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .btn-intern-details {
            flex: 1 1 100%;
            background: #ffffff;
            color: #050a14;
            border: 1px solid #ffffff;
            font-weight: 700;
            font-size: 0.86rem;
            padding: 9px 12px;
            border-radius: 10px;
            cursor: pointer;
        }

        .btn-intern-details:hover {
            background: #38bdf8;
            border-color: #38bdf8;
        }

        .btn-intern-reg {
            flex: 1;
            background: linear-gradient(135deg, #0ea5e9, #132f51);
            border: 1px solid #38bdf8;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.86rem;
            padding: 9px 12px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
        }

        .btn-intern-reg:hover {
            background: #38bdf8;
            color: #050a14;
            text-decoration: none;
        }

        .modal-fullscreen-custom {
            max-width: 100%;
            width: 100%;
            margin: 0;
        }

        .modal-fullscreen-custom .modal-content {
            background: linear-gradient(180deg, #071222 0%, #050a14 100%);
            color: #ffffff;
            border: none;
            border-radius: 0;
            min-height: 100vh;
        }

        .details-plan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
        }

        .details-plan-card {
            background: #050a14;
            border: 1.5px solid rgba(56, 189, 248, 0.35);
            border-radius: 12px;
            padding: 12px 15px;
        }

        .details-plan-card .plan-title {
            font-size: 0.84rem;
            color: #e2e8f0;
            margin-bottom: 4px;
        }

        .details-plan-card .plan-price {
            font-size: 1.3rem;
            font-weight: 800;
            color: #38bdf8;
        }
    </style>
</head>

<body>

<style>
            /* Navbar styling */
            .navbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 15px 40px;
                background-color: #fff;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            .navbar-brand {
                font-size: 1.7em;
                font-weight: bold;
                color: #333;
                display: flex;
                align-items: center;
                gap: 10px;
                margin-top: auto;
                margin-left: -1px;
            }

            .navbar-brand span {
                margin-left: -13px;
            }

            .navbar-brand img {
                width: 80px;
                height: 40px;
                object-fit: contain;
                margin-top: 3px;
                scale: 2.5;
            }

            /* Flex row for navigation links on desktop */
            .nav-links {
                display: flex;
                gap: 20px;
            }

            .nav-links a {
                text-decoration: none;
                color: #333;
                font-weight: 600;
                transition: color 0.3s;
            }

            .nav-links a:hover {
                color: #007bff;
            }

            /* Hide overlay menu and nav-toggle by default */
            .nav-toggle,
            .overlay {
                display: none;
            }

            /* Responsive adjustments for mobile screens */
            @media (max-width: 1090px) {
                .nav-links {
                    display: none;
                    /* Hide flex links in mobile */
                }

                .nav-toggle {
                    display: block;
                    font-size: 1.5em;
                    cursor: pointer;
                    color: #333;
                }

                /* Make overlay visible and animated */
                .overlay {
                    display: block;
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 0;
                    background: rgba(0, 0, 0, 0.9);
                    overflow: hidden;
                    z-index: 999;
                    transition: height 0.4s ease;
                }
            }

            .overlay-content {
                position: relative;
                top: 50%;
                transform: translateY(-50%);
                text-align: center;
                color: white;
            }

            .overlay-content a {
                display: block;
                font-size: 2em;
                color: white;
                margin: 10px 0;
                text-decoration: none;
            }

            .overlay-content a:hover {
                color: #007bff;
            }

            .close-btn {
                position: absolute;
                top: 20px;
                right: 30px;
                font-size: 2em;
                color: white;
                cursor: pointer;
            }

            .social-icons {
                display: flex;
                gap: 15px;
                font-size: 20px;
            }

            .social-icons a {
                color: #333;
                font-size: 1.2em;
                transition: color 0.3s;
            }

            .social-icons a:hover {
                color: #007bff;
            }

            /* Responsive styling: hide social icons on mobile */
            @media (max-width: 1090px) {
                .social-icons {
                    display: none;
                    /* Hide on smaller screens */
                }
            }
            @media (max-width: 800px) {
                .navbar-brand img {
                scale: 2;
                }
            }

            /* Overlay content for mobile view */
            .overlay-content .social-icons-mobile {
                margin-top: 20px;
                display: flex;
                gap: 20px;
                justify-content: center;
            }

            .overlay-content .social-icons-mobile a {
                color: white;
                font-size: 1.8em;
            }

            .overlay-content .social-icons-mobile a:hover {
                color: #007bff;
            }
        </style>

        <nav class="navbar">
            <div class="navbar-brand">
                <a href="/">
                <img src="img/rtxxxnew.png" alt="ReTechNox Logo"> </a>
                <span>Retechnox</span>
            </div>
            <div class="nav-links">
                <a href="/">Home</a>
                <a href="all_internship.php">Internship</a>
                <a href="all_work.php">Workshops And Events</a>
                <a href="all_tut.php">Tuitions</a>
                <a href="https://wa.me/+916238795437">Contact Us</a>
                <div class="social-icons-mobile">
                    <a href="https://chat.whatsapp.com/FD814OHDdKtD0sqhte3KRT"><i class="fab fa-whatsapp"></i></a>
                    <a href="http://www.instagram.com/retechnox"><i class="fab fa-instagram"></i></a>
                    <a href="http://linkedin.com/company/retechnox-technologies"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <span class="nav-toggle" onclick="openNav()">☰</span>
        </nav>

        <!-- Overlay Menu -->
        <div id="myNav" class="overlay">
            <span class="close-btn" onclick="closeNav()">&times;</span>
            <div class="overlay-content">
                <a href="/">Home</a>
                <a href="all_internship.php">Internship</a>
                <a href="all_work.php">Workshops And Events</a>
                <a href="all_tut.php">Tuitions</a>
                <a href="https://wa.me/+916238795437">Contact Us</a>
                <div class="social-icons-mobile">
                    <a href="https://chat.whatsapp.com/FD814OHDdKtD0sqhte3KRT"><i class="fab fa-whatsapp"></i></a>
                    <a href="http://www.instagram.com/retechnox"><i class="fab fa-instagram"></i></a>
                    <a href="http://linkedin.com/company/retechnox-technologies"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>

        <script>
            function openNav() {
                document.getElementById("myNav").style.height = "100%";
            }

            function closeNav() {
                document.getElementById("myNav").style.height = "0%";
            }
        </script>




<div class="container mt-5 mb-5" id="internGridContainer">
    <!-- Headline for All Internships -->
    <h2 class="headline">ALL INTERNSHIPS</h2>
    <div class="row">
        <?php
        while ($row = $stmt->fetch()) {
            $isOpen = $row['status'] === 'open';
            $status = $isOpen ? 'Open' : 'Closed';
            $posterSrc = 'admin/intern/' . $row['display_image'];
            $plans = decodeInternCardPlans($row['payment_plans'] ?? null, $row['amount'] ?? null);
            $regHref = $isOpen ? ('/register.php?id=' . (int)$row['id']) : 'https://api.whatsapp.com/send/?phone=%2B917907552296';
            $regText = $isOpen ? 'Register Now' : 'Book Slots';

            $payload = htmlspecialchars(json_encode([
                'id' => (int)$row['id'],
                'title' => $row['title'],
                'description' => $row['description'],
                'status' => $status,
                'isOpen' => $isOpen,
                'poster' => $posterSrc,
                'regHref' => $regHref,
                'regText' => $regText,
                'plans' => $plans
            ], JSON_UNESCAPED_UNICODE), ENT_QUOTES);
            ?>
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="intern-card-top">
                        <span class="intern-badge-type">Internship</span>
                        <span class="intern-badge-status <?php echo $isOpen ? 'is-open' : 'is-closed'; ?>">
                            <?php echo htmlspecialchars($status); ?>
                        </span>
                    </div>

                    <div class="intern-poster-wrap" onclick="openInternPoster('<?php echo htmlspecialchars($posterSrc, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['title'], ENT_QUOTES); ?>')">
                        <img src="<?php echo htmlspecialchars($posterSrc); ?>" alt="<?php echo htmlspecialchars($row['title']); ?> Poster" loading="lazy" decoding="async">
                        <span class="intern-poster-zoom"><i class="fas fa-expand-alt"></i> Full Poster</span>
                    </div>

                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                        <p class="intern-desc-preview"><?php echo htmlspecialchars($row['description']); ?></p>

                        <?php if (!empty($plans)): ?>
                            <div class="payment-mini-grid">
                                <?php foreach ($plans as $plan): ?>
                                    <div class="payment-mini-box">
                                        <span class="payment-mini-label"><?php echo htmlspecialchars($plan['label']); ?></span>
                                        <span class="payment-mini-price">₹<?php echo htmlspecialchars(ltrim($plan['amount'], '₹Rs. ')); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div class="intern-actions">
                            <button type="button" class="btn-intern-details" onclick="openInternDetails(this)" data-intern="<?php echo $payload; ?>">
                                <i class="fas fa-info-circle mr-1"></i> More Details
                            </button>
                            <a href="<?php echo htmlspecialchars($regHref); ?>" target="_blank" class="btn-intern-reg">
                                <?php echo htmlspecialchars($regText); ?>
                            </a>
                            <?php if (!$isOpen): ?>
                                <button class="btn btn-secondary btn-sm" disabled>Closed</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</div>

<!-- Big Full-Page Internship Details Modal -->
<div class="modal fade" id="internDetailsModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen-custom" role="document">
        <div class="modal-content">
            <div class="d-flex justify-content-between align-items-center px-4 py-3" style="background:#0c1d33; border-bottom:1px solid rgba(56,189,248,0.28); position:sticky; top:0; z-index:20;">
                <div class="d-flex align-items-center">
                    <span class="intern-badge-type mr-2">Internship</span>
                    <span class="intern-badge-status is-open" id="iDetStatusBadge">Open</span>
                </div>
                <button type="button" class="btn btn-light btn-sm font-weight-bold px-3" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Close
                </button>
            </div>
            <div class="modal-body py-4">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-5 mb-4">
                            <div class="p-3 rounded text-center" style="background:#0c1d33; border:1px solid rgba(56,189,248,0.3);">
                                <img id="iDetPosterImg" src="" alt="Full Internship Poster" style="width:100%; height:auto; max-height:540px; object-fit:contain; background:#ffffff; border-radius:10px; cursor:pointer;" onclick="openInternPoster(this.src, document.getElementById('iDetTitle').textContent)">
                                <div class="small text-info mt-2"><i class="fas fa-search-plus mr-1"></i> Click poster to zoom</div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="p-4 rounded" style="background:rgba(12,29,51,0.75); border:1px solid rgba(56,189,248,0.25);">
                                <h2 class="text-white font-weight-bold mb-3" id="iDetTitle">Internship Title</h2>

                                <div id="iDetPlansSection" class="mb-4 d-none">
                                    <h5 class="text-info font-weight-bold mb-2"><i class="fas fa-rupee-sign mr-1"></i> Payment &amp; Package Options</h5>
                                    <div class="details-plan-grid" id="iDetPlansGrid"></div>
                                </div>

                                <h5 class="text-info font-weight-bold mb-2"><i class="fas fa-align-left mr-1"></i> Full Program Details</h5>
                                <div id="iDetDescription" class="mb-4" style="color:#e2e8f0; font-size:0.95rem; line-height:1.8;"></div>

                                <div class="d-flex flex-wrap pt-3" style="border-top:1px solid rgba(56,189,248,0.22); gap:10px;">
                                    <a id="iDetRegBtn" href="#" target="_blank" class="btn-intern-reg px-4 py-2" style="flex:0 1 auto;">Register Now</a>
                                    <button type="button" class="btn btn-outline-light px-4 py-2" data-dismiss="modal">
                                        <i class="fas fa-times mr-1"></i> Close
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Poster Lightbox Modal -->
<div class="modal fade" id="internPosterModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="background:#0c1d33; color:#fff; border:1px solid rgba(56,189,248,0.35);">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-info" id="internPosterTitle">Poster</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center p-2 bg-dark">
                <img id="internPosterImg" src="" alt="Poster Full View" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

<script>
    function escapeInternHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function openInternPoster(src, title) {
        document.getElementById('internPosterImg').src = src;
        document.getElementById('internPosterTitle').textContent = title;
        $('#internPosterModal').modal('show');
    }

    function openInternDetails(btn) {
        const data = JSON.parse(btn.getAttribute('data-intern'));
        document.getElementById('iDetTitle').textContent = data.title;
        const badge = document.getElementById('iDetStatusBadge');
        badge.textContent = data.status;
        badge.className = 'intern-badge-status ' + (data.isOpen ? 'is-open' : 'is-closed');
        document.getElementById('iDetPosterImg').src = data.poster;
        document.getElementById('iDetDescription').innerHTML = escapeInternHtml(data.description).replace(/\r?\n/g, '<br>');

        const regBtn = document.getElementById('iDetRegBtn');
        regBtn.href = data.regHref;
        regBtn.textContent = data.regText;

        const plansSection = document.getElementById('iDetPlansSection');
        const plansGrid = document.getElementById('iDetPlansGrid');
        plansGrid.innerHTML = '';
        if (Array.isArray(data.plans) && data.plans.length > 0) {
            plansSection.classList.remove('d-none');
            data.plans.forEach(p => {
                const cleanAmount = String(p.amount || '').replace(/^[₹Rs.\s]+/i, '');
                const card = document.createElement('div');
                card.className = 'details-plan-card';
                card.innerHTML = `
                    <div class="plan-title">${escapeInternHtml(p.label)}</div>
                    <div class="plan-price">₹${escapeInternHtml(cleanAmount)}</div>
                `;
                plansGrid.appendChild(card);
            });
        } else {
            plansSection.classList.add('d-none');
        }

        $('#internDetailsModal').modal('show');
    }
</script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


    <style>
            @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

            .container {
                max-width: 3070px;
                margin: auto;
            }
            #internGridContainer,
            #internDetailsModal .container {
                max-width: 1220px;
            }

            .row {
                display: flex;
                flex-wrap: wrap;
            }

            ul {
                list-style: none;
                margin-left: -25px;
            }

            .footer {
                background-color: rgb(12, 29, 51);
                padding: 10px 0;
            }

            .footer-col {
                width: 20%;
                padding: 0 15px;
                margin-left: 50px;
            }

            .footer-col h4 {
                font-size: 18px;
                color: #ffffff;
                text-transform: capitalize;
                margin-bottom: 35px;
                font-weight: 500;
                position: relative;
            }

            .footer-col h4::before {
                content: '';
                position: absolute;
                left: 0;
                bottom: -10px;
                background-color: #e91e63;
                height: 2px;
                box-sizing: border-box;
                width: 50px;
            }

            .footer-col ul li:not(:last-child) {
                margin-bottom: 10px;
            }

            .footer-col ul li a {
                font-size: 16px;
                text-transform: capitalize;
                color: #ffffff;
                text-decoration: none;
                font-weight: 400;
                color: white;
                display: block;
                transition: all 0.3s ease;
            }

            .footer-col ul li a:hover {
                color: #ffffff;
                padding-left: 8px;
            }

            .footer-col .social-links a {
                display: inline-block;
                height: 40px;
                width: 40px;
                background-color: rgba(255, 255, 255, 0.2);
                margin: 0 10px 10px 0;
                text-align: center;
                line-height: 40px;
                border-radius: 50%;
                color: #ffffff;
                transition: all 0.5s ease;
            }

            .footer-col .social-links a:hover {
                color: #24262b;
                background-color: #ffffff;
            }

            /*responsive*/
            @media(max-width: 767px) {
                .footer-col {
                    width: 50%;
                    margin-bottom: 30px;
                }

            }

            @media(max-width: 574px) {
                .footer-col {
                    width: 70%;
                }

            }
        </style>

<footer class="footer">
            <div class="container"><br><br>
                <div class="row">
                    <div class="footer-col">
                        <div class="navbar-brand">
                            <div class="navbar1">
                                <img src="img/rtxxxnew.png" alt="ReTechNox Logo">
                            </div>
                        </div>
                        <style>
                            .navbar1 img{
                                justify-content: center;
                                margin-left: 100%; margin-top: 30%;
                                scale: 6;
                            }

                            @media (max-width: 800px) {
                                .navbar1 img{
                                    margin-left: 1%;
                                    margin-bottom: 15%;
                                    scale: 4;
                                }
                            }
                        </style>

                    </div>

                    <div class="footer-col">
                        <h4>SERVICES</h4>
                        <ul>
                            <li><a href="all_internship.php">Internships</a></li>
                            <li><a href="all_tut.php">Tuitions</a></li>
                            <li><a href="https://wa.me/+916238795437">Workshops And events</a></li>
                            <li><a href="https://wa.me/+916238795437">Contact</a></li>
                            <li><a href="admin/admin.php">Admin</a></li>
                        </ul>
                    </div>
                    <div class="footer-col">
                        <h4>FOLLOW US</h4>
                        <div class="social-links">
                            <a href="https://chat.whatsapp.com/FD814OHDdKtD0sqhte3KRT"><i class="fab fa-whatsapp"></i></a>
                            <a href="http://www.instagram.com/retechnox"><i class="fab fa-instagram"></i></a>
                            <a href="http://linkedin.com/company/retechnox-technologies"><i
                                    class="fab fa-linkedin-in"></i></a>
                        </div>

                    </div>
                    <div class="footer-col">
                        <h4>CONTACT</h4>
                        <ul>
                            <li><a href="https://wa.me/+916238795437">Contact-us: +916238795437</a></li>
                            <li><a href="mailto:Retechnox@gmail.com">Email-us: Retechnox@gmail.com</a></li>

                        </ul>
                    </div>
                </div>
            </div>
            <div
                style="color:white;width:100; padding-bottom:15px;margin-top:-30px; font-size: 13px; text-align:center; margin-top:110px">
                Copyright 2024 Retechnox Technologies LLP all rights reserved <a
                    href="https://www.instagram.com/crem.create/">crem.create</a> </div>
        </footer>


<script>
(function () {
    const prefetched = new Set();
    document.addEventListener('pointerover', function (e) {
        const a = e.target.closest('a[href]');
        if (!a || a.origin !== window.location.origin || a.href.indexOf('/admin/') !== -1 || prefetched.has(a.href)) return;
        prefetched.add(a.href);
        const l = document.createElement('link');
        l.rel = 'prefetch';
        l.href = a.href;
        document.head.appendChild(l);
    }, { passive: true });
})();
</script>
</body>

</html>
