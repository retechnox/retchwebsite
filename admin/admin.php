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
    <title>Retechnox Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" media="print" onload="this.media='all'">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    </noscript>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f8fc;
            color: #0c1d33;
            min-height: 100vh;
        }

        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #dbe7f3;
            box-shadow: 0 2px 10px rgba(12, 29, 51, 0.04);
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #0c1d33;
        }

        .brand-wrap img {
            height: 30px;
            width: auto;
        }

        .brand-title {
            font-weight: 700;
            font-size: 1.05rem;
            line-height: 1.1;
        }

        .brand-sub {
            display: block;
            font-size: 0.65rem;
            color: #0284c7;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .welcome-box {
            background: #ffffff;
            border: 1px solid #dbe7f3;
            border-radius: 14px;
            padding: 20px 22px;
            margin-bottom: 22px;
            box-shadow: 0 4px 14px rgba(12, 29, 51, 0.04);
        }

        .admin-box {
            background: #ffffff;
            border: 1px solid #dbe7f3;
            border-radius: 14px;
            padding: 20px;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: 0 6px 18px rgba(12, 29, 51, 0.05);
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .admin-box:hover {
            transform: translateY(-2px);
            border-color: #38bdf8;
        }

        .box-head {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
        }

        .box-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #e0f2fe;
            color: #0284c7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .box-title {
            font-size: 1rem;
            font-weight: 700;
            margin: 0;
            color: #0c1d33;
        }

        .box-desc {
            font-size: 0.82rem;
            color: #475569;
            line-height: 1.5;
            margin-bottom: 16px;
        }

        .box-actions {
            margin-top: auto;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .btn-rtx-primary {
            background: #0ea5e9;
            border: 1px solid #0ea5e9;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.84rem;
            padding: 8px 14px;
            border-radius: 9px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .btn-rtx-primary:hover {
            background: #0284c7;
            border-color: #0284c7;
            color: #ffffff;
        }

        .btn-rtx-light {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #0c1d33;
            font-weight: 500;
            font-size: 0.8rem;
            padding: 7px 11px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-rtx-light:hover {
            background: #e2e8f0;
            color: #0c1d33;
        }

        .btn-rtx-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            font-weight: 500;
            font-size: 0.8rem;
            padding: 7px 11px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-rtx-danger:hover {
            background: #fee2e2;
            color: #991b1b;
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
                <img src="../img/rtx.png?v=2" alt="Retechnox Logo">
                <div>
                    <div class="brand-title">RETECHNOX</div>
                    <span class="brand-sub">Admin Panel</span>
                </div>
            </a>
            <div class="d-flex align-items-center gap-2">
                <a href="../index.php" target="_blank" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-globe me-1"></i> View Website
                </a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="welcome-box d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h4 class="fw-bold mb-1">Admin Dashboard</h4>
                <p class="text-secondary mb-0 small">
                    Simple control panel for events, scrolling logos, gallery photos, internships, workshops, and tuitions.
                </p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="admin_internships_v2.php" class="btn-rtx-primary">
                    <i class="fas fa-file-excel"></i> Internship Reg &amp; Excel Sync
                </a>
                <a href="admin_summer_prereg.php" class="btn-rtx-primary">
                    <i class="fas fa-sun"></i> Summer Pre-Reg Excel
                </a>
                <a href="admin_tuitions_v2.php" class="btn-rtx-primary">
                    <i class="fas fa-chalkboard-teacher"></i> Tuition Reg &amp; Excel Sync
                </a>
                <a href="admin_events.php" class="btn-rtx-light">
                    <i class="fas fa-plus-circle"></i> Post Event
                </a>
                <a href="admin_partners.php" class="btn-rtx-light">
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
                        Add events, upload posters, set custom URL hash links, update seats, or close registrations.
                    </p>
                    <div class="box-actions">
                        <a href="admin_events.php" class="btn-rtx-primary">
                            <i class="fas fa-sliders-h"></i> Manage Events &amp; Posters
                        </a>
                        <a href="../upcoming_events.php" target="_blank" class="btn-rtx-light">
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
                        Upload logos for Left Side (Associated Institutes &amp; Events) and Right Side (Certified &amp; Registered).
                    </p>
                    <div class="box-actions">
                        <a href="admin_partners.php" class="btn-rtx-primary">
                            <i class="fas fa-cloud-upload-alt"></i> Upload Left &amp; Right Logos
                        </a>
                        <a href="../index.php#partnersShowcase" target="_blank" class="btn-rtx-light">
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
                        Upload student event photos, hide/show items, or delete photos from the scrolling gallery.
                    </p>
                    <div class="box-actions">
                        <a href="admin_gallery.php" class="btn-rtx-primary">
                            <i class="fas fa-photo-video"></i> Upload &amp; Manage Photos
                        </a>
                        <a href="../index.php#studentGallery" target="_blank" class="btn-rtx-light">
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
                        Edit upcoming/open internship topics, approve student registrations, or download registration lists.
                    </p>
                    <div class="box-actions">
                        <a href="admin_internships_v2.php" class="btn-rtx-primary">
                            <i class="fas fa-sliders-h"></i> 3-Page Form, Batches &amp; Excel Sync
                        </a>
                        <div class="action-row-2">
                            <a href="../internship_register.php" target="_blank" class="btn-rtx-light">
                                <i class="fas fa-external-link-alt"></i> Open 3-Page Form
                            </a>
                            <a href="intern/admin_internship.php" class="btn-rtx-light">
                                <i class="fas fa-edit"></i> Catalog Topics
                            </a>
                        </div>
                        <div class="action-row-2">
                            <a href="intern/view_internships.php" class="btn-rtx-light">
                                <i class="fas fa-list"></i> Active List
                            </a>
                            <a href="intern/viewanddown.php" class="btn-rtx-light">
                                <i class="fas fa-download"></i> Old CSV
                            </a>
                        </div>
                        <div class="action-row-2">
                            <a href="intern/delete_internship.php" class="btn-rtx-danger">
                                <i class="fas fa-times-circle"></i> Close / Delete
                            </a>
                            <a href="../all_internship.php" target="_blank" class="btn-rtx-light">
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
                        Edit upcoming/open workshop topics, approve registrations, or download participant lists.
                    </p>
                    <div class="box-actions">
                        <a href="workshop/admin_workshop.php" class="btn-rtx-primary">
                            <i class="fas fa-edit"></i> Manage &amp; Edit Workshops
                        </a>
                        <div class="action-row-2">
                            <a href="workshop/viewanddown.php" class="btn-rtx-light">
                                <i class="fas fa-download"></i> Registrations
                            </a>
                            <a href="workshop/delete_workshop.php" class="btn-rtx-danger">
                                <i class="fas fa-times-circle"></i> Close / Delete
                            </a>
                        </div>
                        <a href="../all_work.php" target="_blank" class="btn-rtx-light">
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
                        Add tuition batches, approve student enrollments, download registration sheets, or close batches.
                    </p>
                    <div class="box-actions">
                        <a href="admin_tuitions_v2.php" class="btn-rtx-primary">
                            <i class="fas fa-file-excel"></i> Tuition Reg, Details &amp; Drive Sync
                        </a>
                        <div class="action-row-2">
                            <a href="../tuition_register.php" target="_blank" class="btn-rtx-light">
                                <i class="fas fa-external-link-alt"></i> Tuition Reg Form
                            </a>
                            <a href="tut/admin_tuitions.php" class="btn-rtx-light">
                                <i class="fas fa-plus-circle"></i> Legacy Tuitions
                            </a>
                        </div>
                        <div class="action-row-2">
                            <a href="tut/viewtut.php" class="btn-rtx-light">
                                <i class="fas fa-list"></i> Active List
                            </a>
                            <a href="tut/viewanddowntut.php" class="btn-rtx-light">
                                <i class="fas fa-download"></i> Legacy Sheets
                            </a>
                        </div>
                        <div class="action-row-2">
                            <a href="tut/deletetut.php" class="btn-rtx-danger">
                                <i class="fas fa-times-circle"></i> Close / Delete
                            </a>
                            <a href="../all_tut.php" target="_blank" class="btn-rtx-light">
                                <i class="fas fa-external-link-alt"></i> Public Page
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 7. Summer Internship Pre-Registration -->
            <div class="col-md-6 col-lg-4">
                <div class="admin-box">
                    <div class="box-head">
                        <div class="box-icon"><i class="fas fa-sun"></i></div>
                        <h3 class="box-title">2027 Mega Summer Series &amp; Pre-Reg</h3>
                    </div>
                    <p class="box-desc">
                        Manage 2027 South India's Mega Summer Internship Series pre-registrations (Students, Campus Ambassadors &amp; BDE Team) synced to "Summer Internship Pre Reg" Drive Excel.
                    </p>
                    <div class="box-actions">
                        <a href="admin_summer_prereg.php" class="btn-rtx-primary">
                            <i class="fas fa-file-excel"></i> Manage Pre-Reg &amp; Drive Excel
                        </a>
                        <div class="action-row-2">
                            <a href="../summer_internship_2027.php" target="_blank" class="btn-rtx-light">
                                <i class="fas fa-external-link-alt"></i> 2027 Mega Page
                            </a>
                            <a href="../index.php" target="_blank" class="btn-rtx-light">
                                <i class="fas fa-window-restore"></i> Homepage Popup
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 8. Official Brochure & Share Link -->
            <div class="col-md-6 col-lg-4">
                <div class="admin-box">
                    <div class="box-head">
                        <div class="box-icon"><i class="fas fa-file-pdf"></i></div>
                        <h3 class="box-title">Official Brochure &amp; Share Link</h3>
                    </div>
                    <p class="box-desc">
                        Upload your PDF/Image brochure or external link and share <strong>retechnox.in/brochure</strong> across About Us, Summer 2027, Internships &amp; Footer.
                    </p>
                    <div class="box-actions">
                        <a href="admin_brochure.php" class="btn-rtx-primary">
                            <i class="fas fa-cloud-upload-alt"></i> Upload / Manage Brochure
                        </a>
                        <a href="../brochure" target="_blank" class="btn-rtx-light">
                            <i class="fas fa-share-alt"></i> Open Shareable Brochure Link
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="rtxAdminLoader" style="position:fixed;inset:0;z-index:9999;background:rgba(255,255,255,0.9);backdrop-filter:blur(4px);display:none;flex-direction:column;align-items:center;justify-content:center;">
        <div class="spinner-border text-primary mb-2" style="width:2.8rem;height:2.8rem;" role="status"></div>
        <div class="fw-bold text-dark">Opening Management Console...</div>
        <div class="small text-secondary mt-1">Loading schedule &amp; registration data</div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
    <script>
        (function () {
            const loader = document.getElementById('rtxAdminLoader');
            window.addEventListener('pageshow', () => { if (loader) loader.style.display = 'none'; });
            document.addEventListener('click', function (e) {
                const a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
                if (!a || a.target === '_blank') return;
                const href = a.getAttribute('href') || '';
                if (href && !href.startsWith('#') && !href.startsWith('http')) {
                    if (loader) loader.style.display = 'flex';
                }
            });
            window.addEventListener('load', function () {
                setTimeout(function () {
                    fetch('admin_internships_v2.php?warm=1', { credentials: 'same-origin' }).catch(() => {});
                }, 250);
            });
        })();
    </script>
</body>

</html>
