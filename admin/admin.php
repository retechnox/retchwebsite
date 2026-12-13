<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retechnox Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --rtx-bg: #070d18;
            --rtx-surface: #0d1f38;
            --rtx-surface-alt: #0c1d33;
            --rtx-border: rgba(56, 189, 248, 0.24);
            --rtx-sky: #0ea5e9;
            --rtx-light: #38bdf8;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--rtx-bg);
            background-image:
                radial-gradient(circle at 10% 10%, rgba(56, 189, 248, 0.14) 0%, transparent 36%),
                radial-gradient(circle at 90% 80%, rgba(14, 165, 233, 0.12) 0%, transparent 40%),
                linear-gradient(rgba(56, 189, 248, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(56, 189, 248, 0.04) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 38px 38px, 38px 38px;
            color: #ffffff;
            min-height: 100vh;
        }

        .topbar {
            background-color: rgba(12, 29, 51, 0.94);
            border-bottom: 1px solid var(--rtx-border);
            backdrop-filter: blur(8px);
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #ffffff;
        }

        .brand-wrap img {
            height: 30px;
            width: auto;
        }

        .brand-title {
            font-weight: 800;
            font-size: 1.05rem;
            letter-spacing: 0.4px;
            line-height: 1.1;
        }

        .brand-sub {
            display: block;
            font-size: 0.65rem;
            color: var(--rtx-light);
            letter-spacing: 1.2px;
            text-transform: uppercase;
            font-weight: 700;
        }

        .hero-banner {
            background: linear-gradient(135deg, #0c1d33 0%, #132f51 100%);
            border: 1px solid var(--rtx-border);
            border-radius: 18px;
            padding: 24px 26px;
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.35);
            margin-bottom: 26px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.9px;
            padding: 4px 12px;
            border-radius: 999px;
            background: rgba(56, 189, 248, 0.16);
            color: #7dd3fc;
            border: 1px solid rgba(56, 189, 248, 0.35);
            margin-bottom: 10px;
        }

        .admin-box {
            background: var(--rtx-surface);
            border: 1px solid var(--rtx-border);
            border-radius: 16px;
            padding: 22px;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.32);
            transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
        }

        .admin-box:hover {
            transform: translateY(-3px);
            border-color: rgba(56, 189, 248, 0.55);
            box-shadow: 0 16px 36px rgba(14, 165, 233, 0.16);
        }

        .box-head {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .box-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--rtx-sky), #0369a1);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
            box-shadow: 0 8px 18px rgba(14, 165, 233, 0.28);
        }

        .box-title {
            font-size: 1.05rem;
            font-weight: 700;
            margin: 0;
            color: #ffffff;
        }

        .box-desc {
            font-size: 0.84rem;
            color: #94a3b8;
            line-height: 1.55;
            margin-bottom: 18px;
        }

        .box-actions {
            margin-top: auto;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .btn-rtx-primary {
            background: linear-gradient(135deg, #0ea5e9, #132f51);
            border: 1px solid #38bdf8;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 9px 14px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-rtx-primary:hover {
            background: linear-gradient(135deg, #38bdf8, #0284c7);
            color: #050a14;
        }

        .btn-rtx-ghost {
            background: rgba(56, 189, 248, 0.08);
            border: 1px solid rgba(56, 189, 248, 0.26);
            color: #bae6fd;
            font-weight: 500;
            font-size: 0.81rem;
            padding: 8px 12px;
            border-radius: 9px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .btn-rtx-ghost:hover {
            background: rgba(56, 189, 248, 0.18);
            color: #ffffff;
            border-color: rgba(56, 189, 248, 0.5);
        }

        .btn-rtx-danger {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.32);
            color: #fca5a5;
            font-weight: 500;
            font-size: 0.81rem;
            padding: 8px 12px;
            border-radius: 9px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .btn-rtx-danger:hover {
            background: rgba(239, 68, 68, 0.22);
            color: #ffffff;
        }

        .action-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        @media (max-width: 520px) {
            .action-row-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar topbar px-3 px-md-4 py-3 mb-4 sticky-top">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
            <a href="admin.php" class="brand-wrap">
                <img src="../img/rtx-white.png?v=2" alt="Retechnox Logo">
                <div>
                    <div class="brand-title">RETECHNOX</div>
                    <span class="brand-sub">Admin Control Panel</span>
                </div>
            </a>
            <div class="d-flex align-items-center gap-2">
                <a href="../index.php" target="_blank" class="btn btn-outline-info btn-sm">
                    <i class="fas fa-globe me-1"></i> View Website
                </a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="hero-banner d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="hero-badge"><i class="fas fa-shield-alt"></i> Retechnox Management</span>
                <h2 class="fw-bold mb-1">Admin Dashboard</h2>
                <p class="text-light opacity-75 mb-0 small">
                    Manage upcoming event posters &amp; URL links, scrolling institute/certification logos, student gallery, internships, workshops, and tuitions from one place.
                </p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="admin_events.php" class="btn-rtx-primary">
                    <i class="fas fa-plus-circle"></i> Post Event
                </a>
                <a href="admin_partners.php" class="btn-rtx-ghost">
                    <i class="fas fa-award"></i> Upload Logos
                </a>
            </div>
        </div>

        <div class="row g-4">
            <!-- 1. Upcoming Events & Posters -->
            <div class="col-md-6 col-lg-4">
                <div class="admin-box">
                    <div class="box-head">
                        <div class="box-icon"><i class="fas fa-calendar-alt"></i></div>
                        <h3 class="box-title">Upcoming Events &amp; Posters</h3>
                    </div>
                    <p class="box-desc">
                        Publish new events, upload posters, set custom final URL link hashes, update seats, or mark registrations closed.
                    </p>
                    <div class="box-actions">
                        <a href="admin_events.php" class="btn-rtx-primary">
                            <i class="fas fa-sliders-h"></i> Manage Events &amp; Posters
                        </a>
                        <a href="../upcoming_events.php" target="_blank" class="btn-rtx-ghost">
                            <i class="fas fa-external-link-alt"></i> View Public Events Page
                        </a>
                    </div>
                </div>
            </div>

            <!-- 2. Associated Institutes & Certification Logos -->
            <div class="col-md-6 col-lg-4">
                <div class="admin-box">
                    <div class="box-head">
                        <div class="box-icon"><i class="fas fa-award"></i></div>
                        <h3 class="box-title">Institutes &amp; Cert Logos</h3>
                    </div>
                    <p class="box-desc">
                        Upload scrolling logos for the Left Side (Associated Institutes &amp; Events) and Right Side (Certified &amp; Registered).
                    </p>
                    <div class="box-actions">
                        <a href="admin_partners.php" class="btn-rtx-primary">
                            <i class="fas fa-cloud-upload-alt"></i> Upload Left &amp; Right Logos
                        </a>
                        <a href="../index.php#partnersShowcase" target="_blank" class="btn-rtx-ghost">
                            <i class="fas fa-external-link-alt"></i> View Logos on Homepage
                        </a>
                    </div>
                </div>
            </div>

            <!-- 3. Student Photo Gallery -->
            <div class="col-md-6 col-lg-4">
                <div class="admin-box">
                    <div class="box-head">
                        <div class="box-icon"><i class="fas fa-images"></i></div>
                        <h3 class="box-title">Student Photo Gallery</h3>
                    </div>
                    <p class="box-desc">
                        Upload event &amp; batch photos, toggle visibility, or remove older photos from the homepage scrolling gallery.
                    </p>
                    <div class="box-actions">
                        <a href="admin_gallery.php" class="btn-rtx-primary">
                            <i class="fas fa-photo-video"></i> Upload &amp; Manage Photos
                        </a>
                        <a href="../index.php#studentGallery" target="_blank" class="btn-rtx-ghost">
                            <i class="fas fa-external-link-alt"></i> View Scrolling Gallery
                        </a>
                    </div>
                </div>
            </div>

            <!-- 4. Internships -->
            <div class="col-md-6 col-lg-4">
                <div class="admin-box">
                    <div class="box-head">
                        <div class="box-icon"><i class="fas fa-laptop-code"></i></div>
                        <h3 class="box-title">Internships</h3>
                    </div>
                    <p class="box-desc">
                        Add new internships, approve student registrations, export registration lists, or close/delete batches.
                    </p>
                    <div class="box-actions">
                        <a href="intern/admin_internship.php" class="btn-rtx-primary">
                            <i class="fas fa-plus-circle"></i> Add &amp; Approve Internships
                        </a>
                        <div class="action-row-2">
                            <a href="intern/view_internships.php" class="btn-rtx-ghost">
                                <i class="fas fa-list"></i> Active List
                            </a>
                            <a href="intern/viewanddown.php" class="btn-rtx-ghost">
                                <i class="fas fa-download"></i> Registrations
                            </a>
                        </div>
                        <div class="action-row-2">
                            <a href="intern/delete_internship.php" class="btn-rtx-danger">
                                <i class="fas fa-times-circle"></i> Close / Delete
                            </a>
                            <a href="../all_internship.php" target="_blank" class="btn-rtx-ghost">
                                <i class="fas fa-external-link-alt"></i> Public Page
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 5. Workshops & Events -->
            <div class="col-md-6 col-lg-4">
                <div class="admin-box">
                    <div class="box-head">
                        <div class="box-icon"><i class="fas fa-tools"></i></div>
                        <h3 class="box-title">Workshops &amp; Events</h3>
                    </div>
                    <p class="box-desc">
                        Add 1–5 day workshops, approve registrations, download participant details, or close finished workshops.
                    </p>
                    <div class="box-actions">
                        <a href="workshop/admin_workshop.php" class="btn-rtx-primary">
                            <i class="fas fa-plus-circle"></i> Add &amp; Approve Workshops
                        </a>
                        <div class="action-row-2">
                            <a href="workshop/viewanddown.php" class="btn-rtx-ghost">
                                <i class="fas fa-download"></i> Registrations
                            </a>
                            <a href="workshop/delete_workshop.php" class="btn-rtx-danger">
                                <i class="fas fa-times-circle"></i> Close / Delete
                            </a>
                        </div>
                        <a href="../all_work.php" target="_blank" class="btn-rtx-ghost">
                            <i class="fas fa-external-link-alt"></i> View Public Workshops Page
                        </a>
                    </div>
                </div>
            </div>

            <!-- 6. Tuitions -->
            <div class="col-md-6 col-lg-4">
                <div class="admin-box">
                    <div class="box-head">
                        <div class="box-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                        <h3 class="box-title">Tuitions</h3>
                    </div>
                    <p class="box-desc">
                        Create tuition batches, approve student enrollments, download registration sheets, or close batches.
                    </p>
                    <div class="box-actions">
                        <a href="tut/admin_tuitions.php" class="btn-rtx-primary">
                            <i class="fas fa-plus-circle"></i> Add &amp; Approve Tuitions
                        </a>
                        <div class="action-row-2">
                            <a href="tut/viewtut.php" class="btn-rtx-ghost">
                                <i class="fas fa-list"></i> Active List
                            </a>
                            <a href="tut/viewanddowntut.php" class="btn-rtx-ghost">
                                <i class="fas fa-download"></i> Registrations
                            </a>
                        </div>
                        <div class="action-row-2">
                            <a href="tut/deletetut.php" class="btn-rtx-danger">
                                <i class="fas fa-times-circle"></i> Close / Delete
                            </a>
                            <a href="../all_tut.php" target="_blank" class="btn-rtx-ghost">
                                <i class="fas fa-external-link-alt"></i> Public Page
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
