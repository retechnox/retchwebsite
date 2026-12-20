<?php
/**
 * One-time idempotent seeder for the 18 standard Internship and Workshop & Event topics.
 * Records completion in `rtx_seed_flags` so admin edits/deletions are always preserved.
 */

function getStandardProgramTopics(): array
{
    return [
        [
            'title' => 'Web Development',
            'intern_desc' => "Hands-on Web Development Internship covering HTML5, CSS3, JavaScript, responsive UI layouts, and live website deployment.\n\n• Duration: 1 Week to 1 Month\n• Mode: Offline & Online (Live Interactive Sessions)\n• Includes practical mini-projects and verified ISO & MSME certificates.",
            'work_desc' => "Practical Web Development Workshop & Event focused on building and deploying modern responsive web pages from scratch.\n\n• Format: 1 to 5-Day Hands-On Workshop\n• Mode: Offline & Online\n• Includes live demonstrations and verified participation certificate."
        ],
        [
            'title' => 'Python Programming',
            'intern_desc' => "Structured Python Programming Internship covering core syntax, data structures, OOP, automation scripts, and real-world mini-projects.\n\n• Duration: 1 Week to 1 Month\n• Mode: Offline & Online (Live Interactive Sessions)\n• Includes guided debugging and verified ISO & MSME certificates.",
            'work_desc' => "Interactive Python Programming Workshop & Event introducing problem-solving, scripting, and practical coding workflows.\n\n• Format: 1 to 5-Day Hands-On Workshop\n• Mode: Offline & Online\n• Includes live coding demos and verified certificate."
        ],
        [
            'title' => 'Artificial Intelligence',
            'intern_desc' => "Industry-oriented Artificial Intelligence Internship covering AI fundamentals, prompt engineering, intelligent agents, and applied AI project workflows.\n\n• Duration: 1 Week to 1 Month\n• Mode: Offline & Online (Live Interactive Sessions)\n• Includes real-world demos and verified ISO & MSME certificates.",
            'work_desc' => "Hands-on Artificial Intelligence Workshop & Event exploring modern AI tools, automation workflows, and practical AI applications.\n\n• Format: 1 to 5-Day Hands-On Workshop\n• Mode: Offline & Online\n• Includes live project walkthroughs and verified certificate."
        ],
        [
            'title' => 'Machine Learning',
            'intern_desc' => "Practical Machine Learning Internship covering data preprocessing, supervised & unsupervised models, model evaluation, and deployment basics.\n\n• Duration: 1 Week to 1 Month\n• Mode: Offline & Online (Live Interactive Sessions)\n• Includes dataset projects and verified ISO & MSME certificates.",
            'work_desc' => "Applied Machine Learning Workshop & Event demonstrating predictive modeling, scikit-learn workflows, and real dataset training.\n\n• Format: 1 to 5-Day Hands-On Workshop\n• Mode: Offline & Online\n• Includes live model demos and verified certificate."
        ],
        [
            'title' => 'Cybersecurity & Ethical Hacking',
            'intern_desc' => "Practical Cybersecurity & Ethical Hacking Internship covering network scanning, vulnerability assessment, OWASP security basics, and defense workflows.\n\n• Duration: 1 Week to 1 Month\n• Mode: Offline & Online (Live Interactive Sessions)\n• Includes guided security labs and verified ISO & MSME certificates.",
            'work_desc' => "Hands-on Cybersecurity & Ethical Hacking Workshop & Event covering ethical recon, web security awareness, and live defense demonstrations.\n\n• Format: 1 to 5-Day Hands-On Workshop\n• Mode: Offline & Online\n• Includes practical security demos and verified certificate."
        ],
        [
            'title' => 'Data Science',
            'intern_desc' => "Comprehensive Data Science Internship covering Python data analysis, Pandas, NumPy, visualization dashboards, and predictive insights.\n\n• Duration: 1 Week to 1 Month\n• Mode: Offline & Online (Live Interactive Sessions)\n• Includes analytics projects and verified ISO & MSME certificates.",
            'work_desc' => "Practical Data Science Workshop & Event covering data cleaning, exploratory analysis, and visual storytelling with real datasets.\n\n• Format: 1 to 5-Day Hands-On Workshop\n• Mode: Offline & Online\n• Includes live analysis demos and verified certificate."
        ],
        [
            'title' => 'Flutter – App Development',
            'intern_desc' => "Cross-platform Flutter App Development Internship covering Dart, custom UI widgets, state management, API integration, and mobile builds.\n\n• Duration: 1 Week to 1 Month\n• Mode: Offline & Online (Live Interactive Sessions)\n• Includes mobile app projects and verified ISO & MSME certificates.",
            'work_desc' => "Hands-on Flutter App Development Workshop & Event for building sleek Android & iOS mobile interfaces from a single codebase.\n\n• Format: 1 to 5-Day Hands-On Workshop\n• Mode: Offline & Online\n• Includes live app building and verified certificate."
        ],
        [
            'title' => 'AutoCAD & BIM',
            'intern_desc' => "Engineering AutoCAD & BIM Internship covering 2D drafting, layers, architectural plans, 3D BIM modeling concepts, and technical blueprints.\n\n• Duration: 1 Week to 1 Month\n• Mode: Offline & Online (Live Interactive Sessions)\n• Includes drafting projects and verified ISO & MSME certificates.",
            'work_desc' => "Practical AutoCAD & BIM Workshop & Event focused on precision 2D CAD drafting, layouts, and modern Building Information Modeling.\n\n• Format: 1 to 5-Day Hands-On Workshop\n• Mode: Offline & Online\n• Includes guided CAD exercises and verified certificate."
        ],
        [
            'title' => 'Full Stack Development',
            'intern_desc' => "End-to-end Full Stack Development Internship covering frontend interfaces, backend APIs, database design, authentication, and hosting.\n\n• Duration: 1 Week to 1 Month\n• Mode: Offline & Online (Live Interactive Sessions)\n• Includes live full-stack projects and verified ISO & MSME certificates.",
            'work_desc' => "Hands-on Full Stack Development Workshop & Event connecting frontend UI, backend server logic, and live database integration.\n\n• Format: 1 to 5-Day Hands-On Workshop\n• Mode: Offline & Online\n• Includes live build sessions and verified certificate."
        ],
        [
            'title' => 'Game Development',
            'intern_desc' => "Interactive Game Development Internship covering 2D/3D game mechanics, physics, player controls, level design, and playable builds.\n\n• Duration: 1 Week to 1 Month\n• Mode: Offline & Online (Live Interactive Sessions)\n• Includes playable game demos and verified ISO & MSME certificates.",
            'work_desc' => "Creative Game Development Workshop & Event introducing game engines, scene design, physics scripting, and rapid prototyping.\n\n• Format: 1 to 5-Day Hands-On Workshop\n• Mode: Offline & Online\n• Includes live game demos and verified certificate."
        ],
        [
            'title' => 'VR (Virtual Reality)',
            'intern_desc' => "Immersive VR (Virtual Reality) Internship covering 3D virtual environments, spatial interaction design, headsets/simulation workflows, and rendering.\n\n• Duration: 1 Week to 1 Month\n• Mode: Offline & Online (Live Interactive Sessions)\n• Includes VR scene builds and verified ISO & MSME certificates.",
            'work_desc' => "Hands-on VR (Virtual Reality) Workshop & Event exploring immersive 3D worlds, virtual camera navigation, and interactive spatial experiences.\n\n• Format: 1 to 5-Day Hands-On Workshop\n• Mode: Offline & Online\n• Includes live VR demonstrations and verified certificate."
        ],
        [
            'title' => 'AR (Augmented Reality)',
            'intern_desc' => "Applied AR (Augmented Reality) Internship covering marker & surface tracking, 3D overlays, mobile AR experiences, and interactive deployment.\n\n• Duration: 1 Week to 1 Month\n• Mode: Offline & Online (Live Interactive Sessions)\n• Includes AR prototype projects and verified ISO & MSME certificates.",
            'work_desc' => "Interactive AR (Augmented Reality) Workshop & Event demonstrating real-world camera overlays, 3D object placement, and mobile AR creation.\n\n• Format: 1 to 5-Day Hands-On Workshop\n• Mode: Offline & Online\n• Includes live AR demos and verified certificate."
        ],
        [
            'title' => 'UI/UX Design',
            'intern_desc' => "Creative UI/UX Design Internship covering user research, wireframing, Figma design systems, interactive prototypes, and usability testing.\n\n• Duration: 1 Week to 1 Month\n• Mode: Offline & Online (Live Interactive Sessions)\n• Includes portfolio case studies and verified ISO & MSME certificates.",
            'work_desc' => "Practical UI/UX Design Workshop & Event focused on Figma prototyping, clean visual hierarchy, and modern web/app interface design.\n\n• Format: 1 to 5-Day Hands-On Workshop\n• Mode: Offline & Online\n• Includes live design sprints and verified certificate."
        ],
        [
            'title' => 'Graphic Design',
            'intern_desc' => "Hands-on Graphic Design Internship covering brand identity, poster & social media creatives, typography, color theory, and export workflows.\n\n• Duration: 1 Week to 1 Month\n• Mode: Offline & Online (Live Interactive Sessions)\n• Includes design portfolio pieces and verified ISO & MSME certificates.",
            'work_desc' => "Creative Graphic Design Workshop & Event covering layout composition, visual branding, and modern digital poster design techniques.\n\n• Format: 1 to 5-Day Hands-On Workshop\n• Mode: Offline & Online\n• Includes live design demos and verified certificate."
        ],
        [
            'title' => 'Embedded System',
            'intern_desc' => "Practical Embedded System Internship covering microcontrollers, GPIO interfacing, sensors, actuators, firmware logic, and hardware debugging.\n\n• Duration: 1 Week to 1 Month\n• Mode: Offline & Online (Live Interactive Sessions)\n• Includes hardware circuit demos and verified ISO & MSME certificates.",
            'work_desc' => "Hands-on Embedded System Workshop & Event introducing microcontroller programming, sensor interfacing, and real-time hardware control.\n\n• Format: 1 to 5-Day Hands-On Workshop\n• Mode: Offline & Online\n• Includes live hardware demos and verified certificate."
        ],
        [
            'title' => 'Robotics',
            'intern_desc' => "Hands-on Robotics Internship covering robot chassis assembly, motor drivers, sensor integration, control logic, and autonomous navigation basics.\n\n• Duration: 1 Week to 1 Month\n• Mode: Offline & Online (Live Interactive Sessions)\n• Includes working robot builds and verified ISO & MSME certificates.",
            'work_desc' => "Interactive Robotics Workshop & Event focused on bot wiring, sensor-guided motion, motor control, and practical hardware builds.\n\n• Format: 1 to 5-Day Hands-On Workshop\n• Mode: Offline & Online\n• Includes live robotics demonstrations and verified certificate."
        ],
        [
            'title' => 'IoT',
            'intern_desc' => "Practical IoT (Internet of Things) Internship covering ESP32/NodeMCU, cloud telemetry, smart sensors, MQTT/HTTP dashboards, and automation.\n\n• Duration: 1 Week to 1 Month\n• Mode: Offline & Online (Live Interactive Sessions)\n• Includes live connected-device projects and verified ISO & MSME certificates.",
            'work_desc' => "Hands-on IoT (Internet of Things) Workshop & Event connecting smart sensors to live cloud dashboards and automated alerts.\n\n• Format: 1 to 5-Day Hands-On Workshop\n• Mode: Offline & Online\n• Includes live IoT device demos and verified certificate."
        ],
        [
            'title' => 'MERN Stack',
            'intern_desc' => "Industry-focused MERN Stack Internship covering MongoDB, Express.js, React, and Node.js with REST APIs, state management, and deployment.\n\n• Duration: 1 Week to 1 Month\n• Mode: Offline & Online (Live Interactive Sessions)\n• Includes full-stack web apps and verified ISO & MSME certificates.",
            'work_desc' => "Practical MERN Stack Workshop & Event demonstrating React UI components, Node/Express APIs, and MongoDB database workflows.\n\n• Format: 1 to 5-Day Hands-On Workshop\n• Mode: Offline & Online\n• Includes live full-stack demos and verified certificate."
        ],
    ];
}

function ensureProgramTablesAndSeed(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS rtx_seed_flags (
            seed_key VARCHAR(100) PRIMARY KEY,
            seeded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $hasPosterColFlag = $pdo->query("SELECT 1 FROM rtx_seed_flags WHERE seed_key = 'poster_data_v1' LIMIT 1")->fetchColumn();
    if (!$hasPosterColFlag) {
        try {
            if (!$pdo->query("SHOW COLUMNS FROM internships LIKE 'poster_data'")->fetch()) {
                $pdo->exec("ALTER TABLE internships ADD COLUMN poster_data MEDIUMTEXT DEFAULT NULL AFTER display_image");
            }
        } catch (PDOException $e) {}
        try {
            if (!$pdo->query("SHOW COLUMNS FROM workshops LIKE 'poster_data'")->fetch()) {
                $pdo->exec("ALTER TABLE workshops ADD COLUMN poster_data MEDIUMTEXT DEFAULT NULL AFTER display_image");
            }
        } catch (PDOException $e) {}
        $pdo->prepare("INSERT IGNORE INTO rtx_seed_flags (seed_key) VALUES ('poster_data_v1')")->execute();
    }

    $hasInternDtFlag = $pdo->query("SELECT 1 FROM rtx_seed_flags WHERE seed_key = 'intern_dt_v1' LIMIT 1")->fetchColumn();
    if (!$hasInternDtFlag) {
        try {
            if (!$pdo->query("SHOW COLUMNS FROM internships LIKE 'event_datetime'")->fetch()) {
                $pdo->exec("ALTER TABLE internships ADD COLUMN event_datetime DATETIME DEFAULT NULL");
            }
        } catch (PDOException $e) {}
        $pdo->prepare("INSERT IGNORE INTO rtx_seed_flags (seed_key) VALUES ('intern_dt_v1')")->execute();
    }

    $hasPinColFlag = $pdo->query("SELECT 1 FROM rtx_seed_flags WHERE seed_key = 'pin_col_v1' LIMIT 1")->fetchColumn();
    if (!$hasPinColFlag) {
        foreach (['internships', 'workshops', 'upcoming_events'] as $tbl) {
            try {
                if (!$pdo->query("SHOW COLUMNS FROM {$tbl} LIKE 'is_pinned'")->fetch()) {
                    $pdo->exec("ALTER TABLE {$tbl} ADD COLUMN is_pinned TINYINT(1) NOT NULL DEFAULT 0");
                }
            } catch (PDOException $e) {}
        }
        try {
            $pdo->exec("UPDATE internships SET is_pinned = 1 WHERE UPPER(title) LIKE '%CHRISTMAS INTERNSHIP%'");
            $pdo->exec("UPDATE upcoming_events SET is_pinned = 1 WHERE UPPER(title) LIKE '%CHRISTMAS INTERNSHIP%'");
        } catch (PDOException $e) {}
        $pdo->prepare("INSERT IGNORE INTO rtx_seed_flags (seed_key) VALUES ('pin_col_v1')")->execute();
        if (function_exists('rtxCacheInvalidate')) {
            rtxCacheInvalidate('all_internships', 'all_workshops', 'upcoming_events', 'index_internships');
        }
    }

    $alreadySeeded = $pdo->query("SELECT 1 FROM rtx_seed_flags WHERE seed_key = 'catalog_topics_v1' LIMIT 1")->fetchColumn();
    if ($alreadySeeded) {
        return;
    }

    // Ensure workshops table exists & both tables support 'upcoming' status + payment_plans
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS workshops (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT NOT NULL,
            gpay_link VARCHAR(500) DEFAULT NULL,
            qr_code VARCHAR(255) DEFAULT NULL,
            amount DECIMAL(10,2) DEFAULT 0.00,
            payment_plans TEXT DEFAULT NULL,
            whatsapp_message TEXT DEFAULT NULL,
            display_image VARCHAR(255) DEFAULT NULL,
            status ENUM('open', 'upcoming', 'closed') NOT NULL DEFAULT 'open',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    try {
        $pdo->exec("ALTER TABLE workshops MODIFY COLUMN status ENUM('open', 'upcoming', 'closed') NOT NULL DEFAULT 'open'");
    } catch (PDOException $e) {
    }
    try {
        $hasWorkPlans = $pdo->query("SHOW COLUMNS FROM workshops LIKE 'payment_plans'")->fetch();
        if (!$hasWorkPlans) {
            $pdo->exec("ALTER TABLE workshops ADD COLUMN payment_plans TEXT DEFAULT NULL AFTER amount");
        }
    } catch (PDOException $e) {
    }

    try {
        $pdo->exec("ALTER TABLE internships MODIFY COLUMN status ENUM('open', 'upcoming', 'closed') NOT NULL DEFAULT 'open'");
    } catch (PDOException $e) {
    }
    try {
        $hasInternPlans = $pdo->query("SHOW COLUMNS FROM internships LIKE 'payment_plans'")->fetch();
        if (!$hasInternPlans) {
            $pdo->exec("ALTER TABLE internships ADD COLUMN payment_plans TEXT DEFAULT NULL");
        }
    } catch (PDOException $e) {
    }

    $topics = getStandardProgramTopics();

    // Existing titles (case-insensitive) so we never create duplicates
    $existingInternTitles = [];
    try {
        foreach ($pdo->query("SELECT title FROM internships")->fetchAll(PDO::FETCH_COLUMN) as $t) {
            $existingInternTitles[strtolower(trim((string)$t))] = true;
        }
        $insIntern = $pdo->prepare("
            INSERT INTO internships (title, description, gpay_link, qr_code_image, amount, payment_plans, whatsapp_message, display_image, status)
            VALUES (?, ?, '', '', 0, NULL, ?, '', 'upcoming')
        ");
        foreach ($topics as $topic) {
            $key = strtolower(trim($topic['title']));
            if (!isset($existingInternTitles[$key])) {
                $waMsg = "Hi Retechnox, I want to enquire about the upcoming " . $topic['title'] . " Internship (1 Week to 1 Month, Online/Offline).";
                $insIntern->execute([$topic['title'], $topic['intern_desc'], $waMsg]);
            }
        }
    } catch (PDOException $e) {
    }

    $existingWorkTitles = [];
    try {
        foreach ($pdo->query("SELECT title FROM workshops")->fetchAll(PDO::FETCH_COLUMN) as $t) {
            $existingWorkTitles[strtolower(trim((string)$t))] = true;
        }
        $insWork = $pdo->prepare("
            INSERT INTO workshops (title, description, gpay_link, qr_code, amount, payment_plans, whatsapp_message, display_image, status)
            VALUES (?, ?, '', '', 0, NULL, ?, '', 'upcoming')
        ");
        foreach ($topics as $topic) {
            $key = strtolower(trim($topic['title']));
            if (!isset($existingWorkTitles[$key])) {
                $waMsg = "Hi Retechnox, I want to enquire about the upcoming " . $topic['title'] . " Workshop & Event.";
                $insWork->execute([$topic['title'], $topic['work_desc'], $waMsg]);
            }
        }
    } catch (PDOException $e) {
    }

    $pdo->prepare("INSERT IGNORE INTO rtx_seed_flags (seed_key) VALUES ('catalog_topics_v1')")->execute();

    if (function_exists('rtxCacheInvalidate')) {
        rtxCacheInvalidate('all_internships', 'all_workshops', 'index_internships');
    }
}
