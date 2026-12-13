<?php
/**
 * Shared dynamic renderer for live Registration Topics (`reg_topics` + `reg_fee_packages`).
 * Displays screenshot-style compact dark-blue cards with topic icon, modes, fee boxes,
 * and a prominent red LIVE OPEN badge on both Internship and Upcoming Events pages,
 * placed immediately after uploaded poster cards.
 */

require_once __DIR__ . '/reg_system.php';

if (!function_exists('getProgramTopicVisual')) {
    function getProgramTopicVisual(string $title): array
    {
        $t = strtolower($title);
        if (strpos($t, 'flutter') !== false || strpos($t, 'app') !== false) {
            return ['fas fa-mobile-alt', 'Mobile Apps'];
        }
        if (strpos($t, 'mern') !== false) {
            return ['fas fa-layer-group', 'MongoDB • Express • React • Node'];
        }
        if (strpos($t, 'full stack') !== false) {
            return ['fas fa-server', 'Frontend + Backend + DB'];
        }
        if (strpos($t, 'ui/ux') !== false || strpos($t, 'ui / ux') !== false) {
            return ['fas fa-pencil-ruler', 'Figma & Prototyping'];
        }
        if (strpos($t, 'web') !== false) {
            return ['fas fa-code', 'HTML • CSS • JavaScript'];
        }
        if (strpos($t, 'c programming') !== false || strpos($t, 'python') !== false) {
            return ['fab fa-python', 'Core Coding & Projects'];
        }
        if (strpos($t, 'robot') !== false) {
            return ['fas fa-robot', 'Bot Design & Automation'];
        }
        if (strpos($t, 'artificial intelligence') !== false || preg_match('/\bai\b/', $t)) {
            return ['fas fa-brain', 'Smart AI & Automation'];
        }
        if (strpos($t, 'machine learning') !== false || preg_match('/\bml\b/', $t)) {
            return ['fas fa-project-diagram', 'ML Models & Training'];
        }
        if (strpos($t, 'cyber') !== false || strpos($t, 'hack') !== false) {
            return ['fas fa-shield-alt', 'Ethical Security & Defense'];
        }
        if (strpos($t, 'data science') !== false || strpos($t, 'data') !== false) {
            return ['fas fa-chart-line', 'Analytics & Data Insights'];
        }
        if (strpos($t, 'autocad') !== false || strpos($t, 'bim') !== false || strpos($t, 'cad') !== false) {
            return ['fas fa-drafting-compass', '2D Drafting & 3D BIM'];
        }
        if (strpos($t, 'game') !== false) {
            return ['fas fa-gamepad', '2D / 3D Game Worlds'];
        }
        if (strpos($t, 'vr') !== false || strpos($t, 'virtual reality') !== false) {
            return ['fas fa-vr-cardboard', 'Immersive 3D VR'];
        }
        if (strpos($t, 'ar') !== false || strpos($t, 'augmented reality') !== false) {
            return ['fas fa-cube', 'Interactive AR Overlays'];
        }
        if (strpos($t, 'graphic') !== false) {
            return ['fas fa-palette', 'Branding & Visual Design'];
        }
        if (strpos($t, 'iot') !== false) {
            return ['fas fa-wifi', 'Smart Connected Devices'];
        }
        if (strpos($t, 'embedded') !== false) {
            return ['fas fa-microchip', 'Microcontrollers & Sensors'];
        }
        return ['fas fa-laptop-code', 'Hands-On Tech Track'];
    }
}

if (!function_exists('rtxRegTopicCardStyles')) {
    function rtxRegTopicCardStyles(): string
    {
        return <<<CSS
        .rtx-badge-live-open {
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
            color: #ffffff;
            border: 1px solid rgba(254, 202, 202, 0.55);
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.45px;
            text-transform: uppercase;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 3px 10px rgba(220, 38, 38, 0.38);
        }

        .rtx-live-pulse {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #ffffff;
            display: inline-block;
            animation: rtxLiveDot 1.5s infinite;
        }

        @keyframes rtxLiveDot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.45; transform: scale(0.72); }
        }

        .rtx-topic-modes-wrap {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-bottom: 10px;
        }

        .rtx-mode-pill {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            background: rgba(19, 47, 81, 0.55);
            border: 1px solid rgba(56, 189, 248, 0.25);
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 0.75rem;
            color: #e2e8f0;
        }

        .rtx-mode-pill strong {
            color: #7dd3fc;
            font-weight: 600;
        }

        .rtx-mode-seats-open {
            color: #fca5a5;
            font-weight: 700;
            white-space: nowrap;
        }

        .rtx-mode-seats-closed {
            color: #94a3b8;
            font-weight: 600;
            white-space: nowrap;
        }

        .rtx-topic-card .event-title {
            min-height: 2.7em;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .rtx-topic-card .payment-mini-grid {
            min-height: 0;
        }

        .topic-mini-banner {
            background: linear-gradient(135deg, #071629 0%, #0d2544 100%);
            border-bottom: 1px solid rgba(56, 189, 248, 0.16);
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topic-mini-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.25), rgba(56, 189, 248, 0.12));
            border: 1px solid rgba(56, 189, 248, 0.45);
            color: #38bdf8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(14, 165, 233, 0.26);
        }

        .topic-mini-meta {
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .topic-mini-sub {
            font-size: 0.78rem;
            font-weight: 600;
            color: #bae6fd;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .topic-mini-mode {
            font-size: 0.69rem;
            color: #94a3b8;
            font-weight: 500;
        }

        .details-topic-card {
            background:
                radial-gradient(circle at 50% 20%, rgba(56, 189, 248, 0.2) 0%, transparent 65%),
                linear-gradient(160deg, #0c1d33 0%, #071222 100%);
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-radius: 16px;
            padding: 36px 22px;
            text-align: center;
        }

        .details-topic-icon {
            width: 78px;
            height: 78px;
            border-radius: 20px;
            background: linear-gradient(135deg, #0ea5e9, #132f51);
            border: 2px solid rgba(125, 211, 252, 0.7);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2.1rem;
            margin-bottom: 14px;
            box-shadow: 0 12px 26px rgba(14, 165, 233, 0.3);
        }

        .payment-mini-more {
            background: rgba(14, 165, 233, 0.14);
            border: 1px dashed rgba(56, 189, 248, 0.45);
            border-radius: 10px;
            padding: 6px 12px;
            color: var(--rtx-light-blue);
            font-size: 0.76rem;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            transition: background 0.2s ease, border-color 0.2s ease;
        }

        .payment-mini-more:hover {
            background: rgba(14, 165, 233, 0.25);
            border-color: var(--rtx-light-blue);
            color: #ffffff;
        }

        @media (max-width: 767px) {
            .rtx-badge-live-open {
                font-size: 0.63rem;
                padding: 3px 9px;
            }
            .rtx-mode-pill {
                font-size: 0.7rem;
                padding: 4px 8px;
            }
        }
CSS;
    }
}

if (!function_exists('rtxBuildRegTopicCards')) {
    function rtxBuildRegTopicCards(?PDO $pdo = null): array
    {
        $bundle = rtxRegGetPublicData($pdo);
        $topics = $bundle['topics'] ?? [];
        $packages = $bundle['packages'] ?? [];
        $settings = $bundle['settings'] ?? [];
        $offlineLoc = trim((string)($settings['offline_location'] ?? 'Ernakulam')) ?: 'Ernakulam';

        $onlinePkgs = [];
        $offlinePkgs = [];
        foreach ($packages as $pkg) {
            if (($pkg['mode'] ?? '') === 'offline') {
                $offlinePkgs[] = [
                    'label' => (string)$pkg['label'],
                    'amount' => (string)$pkg['amount'],
                    'mode' => 'offline',
                ];
            } else {
                $onlinePkgs[] = [
                    'label' => (string)$pkg['label'],
                    'amount' => (string)$pkg['amount'],
                    'mode' => 'online',
                ];
            }
        }

        $cards = [];
        foreach ($topics as $tp) {
            $topicId = (int)($tp['id'] ?? 0);
            $topicName = trim((string)($tp['topic_name'] ?? ''));
            if ($topicId <= 0 || $topicName === '') {
                continue;
            }

            $onEnabled = ((int)($tp['online_enabled'] ?? 0) === 1);
            $onDates = trim((string)($tp['online_dates'] ?? ''));
            $onSeats = max(0, (int)($tp['online_seats'] ?? 0));
            $onOpen = $onEnabled && (($tp['online_status'] ?? 'closed') === 'open') && ($onSeats > 0);

            $offEnabled = ((int)($tp['offline_enabled'] ?? 0) === 1);
            $offDates = trim((string)($tp['offline_dates'] ?? ''));
            $b1Seats = max(0, (int)($tp['offline_batch1_seats'] ?? 0));
            $b2Seats = max(0, (int)($tp['offline_batch2_seats'] ?? 0));
            $b1Open = $offEnabled && (($tp['offline_batch1_status'] ?? 'closed') === 'open') && ($b1Seats > 0);
            $b2Open = $offEnabled && (($tp['offline_batch2_status'] ?? 'closed') === 'open') && ($b2Seats > 0);
            $offOpen = ($b1Open || $b2Open);

            $isOpen = ($onOpen || $offOpen);
            $totalSeats = ($onOpen ? $onSeats : 0) + ($b1Open ? $b1Seats : 0) + ($b2Open ? $b2Seats : 0);

            [$iconClass, $subTag] = getProgramTopicVisual($topicName);

            if ($onEnabled && $offEnabled) {
                $modeLabel = 'Online & Offline (' . $offlineLoc . ')';
            } elseif ($offEnabled) {
                $modeLabel = 'Offline (' . $offlineLoc . ')';
            } else {
                $modeLabel = 'Online Live Meet (After 7 PM)';
            }

            $dateParts = array_values(array_unique(array_filter([$onDates, $offDates], static fn($d) => $d !== '')));
            $dateSummary = !empty($dateParts) ? implode(' • ', $dateParts) : 'Dec 2026 – Jan 2027';

            $modeRows = [];
            $descLines = [];
            if ($onEnabled) {
                $onStatusStr = $onOpen ? ($onSeats . ' Seats Open') : 'Closed';
                $modeRows[] = [
                    'mode' => 'Online',
                    'dates' => $onDates ?: 'Live Meet',
                    'seatsText' => $onStatusStr,
                    'open' => $onOpen,
                ];
                $descLines[] = '• Online Mode (Live after 7:00 PM): ' . ($onDates ?: 'Upcoming') . ' — ' . $onStatusStr;
            }
            if ($offEnabled) {
                $offSeatsStr = $offOpen
                    ? ('B1: ' . ($b1Open ? $b1Seats : 'Full') . ' | B2: ' . ($b2Open ? $b2Seats : 'Full'))
                    : 'Closed';
                $modeRows[] = [
                    'mode' => 'Offline',
                    'dates' => $offDates ?: $offlineLoc,
                    'seatsText' => $offSeatsStr,
                    'open' => $offOpen,
                ];
                $descLines[] = '• Offline Mode (' . $offlineLoc . '): ' . ($offDates ?: 'Upcoming') . ' — Batch 1: ' . ($b1Open ? $b1Seats . ' seats' : 'Closed') . ', Batch 2: ' . ($b2Open ? $b2Seats . ' seats' : 'Closed');
            }

            $plans = array_merge(
                $onEnabled ? $onlinePkgs : [],
                $offEnabled ? $offlinePkgs : []
            );

            // Pick up to 2 representative fee boxes for the card preview (1 Online + 1 Offline when both enabled)
            $previewPlans = [];
            if ($onEnabled && $offEnabled) {
                if (!empty($onlinePkgs)) {
                    $previewPlans[] = $onlinePkgs[0];
                }
                if (!empty($offlinePkgs)) {
                    $previewPlans[] = $offlinePkgs[0];
                }
            } else {
                $previewPlans = array_slice($plans, 0, 2);
            }

            $defaultMode = $onOpen ? 'online' : ($offOpen ? 'offline' : ($onEnabled ? 'online' : 'offline'));
            $regHref = 'internship_register.php?topic_id=' . $topicId . '&mode=' . $defaultMode;

            $descText = "Live Registration Track: {$topicName}\n\n"
                . implode("\n", $descLines)
                . "\n\n• Verified Certificates & Direct WhatsApp Topic Group included upon registration.";

            $cards[] = [
                'topic_id' => $topicId,
                'anchor' => 'REG-TOPIC-' . $topicId,
                'title' => $topicName,
                'iconClass' => $iconClass,
                'subTag' => $subTag,
                'dateSummary' => $dateSummary,
                'modeLabel' => $modeLabel,
                'modeRows' => $modeRows,
                'isOpen' => $isOpen,
                'totalSeats' => $totalSeats,
                'plans' => $plans,
                'previewPlans' => $previewPlans,
                'regHref' => $regHref,
                'description' => $descText,
                'sortOrder' => (int)($tp['sort_order'] ?? 100),
            ];
        }

        // Open topics first in admin sort order, closed topics below
        usort($cards, static function (array $a, array $b): int {
            if ($a['isOpen'] !== $b['isOpen']) {
                return $a['isOpen'] ? -1 : 1;
            }
            if ($a['sortOrder'] !== $b['sortOrder']) {
                return $a['sortOrder'] <=> $b['sortOrder'];
            }
            return $a['topic_id'] <=> $b['topic_id'];
        });

        return $cards;
    }
}

if (!function_exists('rtxRenderRegTopicCards')) {
    /**
     * Renders dynamic registration topic cards.
     *
     * @param string $context 'program' (all_internship.php) or 'event' (upcoming_events.php)
     */
    function rtxRenderRegTopicCards(string $context = 'program', ?PDO $pdo = null, ?array $preloadedCards = null): void
    {
        $cards = $preloadedCards !== null ? $preloadedCards : rtxBuildRegTopicCards($pdo);
        foreach ($cards as $card) {
            $isOpen = $card['isOpen'];
            $plans = $card['plans'];
            $previewPlans = $card['previewPlans'];
            $extraCount = max(0, count($plans) - count($previewPlans));
            $anchor = $card['anchor'];
            $statusLabel = $isOpen ? 'LIVE OPEN' : 'Closed';

            if ($context === 'event') {
                $payloadArr = [
                    'id' => 200000 + $card['topic_id'],
                    'anchor' => $anchor,
                    'title' => $card['title'],
                    'category' => 'Internship',
                    'date' => $card['dateSummary'],
                    'dateLabel' => 'Dates',
                    'isoDate' => '',
                    'venue' => $card['modeLabel'],
                    'seats' => $card['totalSeats'],
                    'seatLabel' => $statusLabel,
                    'seatClass' => $isOpen ? 'rtx-badge-live-open' : 'seats-closed',
                    'isClosed' => !$isOpen,
                    'isTopicCard' => true,
                    'topicIcon' => $card['iconClass'],
                    'topicSub' => $card['subTag'] . ' • ' . $card['modeLabel'],
                    'poster' => '',
                    'description' => $card['description'],
                    'regUrl' => $card['regHref'],
                    'isDirectSiteForm' => true,
                    'isDefaultWa' => false,
                    'plans' => $plans,
                ];
                $payloadJson = htmlspecialchars(json_encode($payloadArr, JSON_UNESCAPED_UNICODE), ENT_QUOTES);
                $wrapAttrs = 'class="col-12 col-md-6 col-lg-4 event-item" id="' . htmlspecialchars($anchor) . '" data-category="Internship"';
                $detailAttr = 'data-event="' . $payloadJson . '"';
                $shareCall = "shareEvent('" . htmlspecialchars($anchor, ENT_QUOTES) . "', '" . htmlspecialchars($card['title'], ENT_QUOTES) . "', '" . htmlspecialchars($card['dateSummary'], ENT_QUOTES) . "', " . (int)$card['totalSeats'] . ")";
            } else {
                $payloadArr = [
                    'id' => 200000 + $card['topic_id'],
                    'anchor' => $anchor,
                    'type' => 'Internship',
                    'title' => $card['title'],
                    'description' => $card['description'],
                    'status' => $statusLabel,
                    'statusClass' => $isOpen ? 'rtx-badge-live-open' : 'seats-closed',
                    'isOpen' => $isOpen,
                    'isoDate' => '',
                    'hasPoster' => false,
                    'poster' => '',
                    'topicIcon' => $card['iconClass'],
                    'topicSub' => $card['subTag'] . ' • ' . $card['modeLabel'],
                    'regHref' => $card['regHref'],
                    'regText' => $isOpen ? 'Register Now' : 'Registration Closed',
                    'plans' => $plans,
                ];
                $payloadJson = htmlspecialchars(json_encode($payloadArr, JSON_UNESCAPED_UNICODE), ENT_QUOTES);
                $wrapAttrs = 'class="col-12 col-md-6 col-lg-4 program-item" id="' . htmlspecialchars($anchor) . '" data-status="' . ($isOpen ? 'open' : 'closed') . '"';
                $detailAttr = 'data-program="' . $payloadJson . '"';
                $shareCall = "shareProgram('" . htmlspecialchars($anchor, ENT_QUOTES) . "', '" . htmlspecialchars($card['title'], ENT_QUOTES) . "', '" . htmlspecialchars($statusLabel, ENT_QUOTES) . "')";
            }
            ?>
            <div <?php echo $wrapAttrs; ?>>
                <article class="event-card rtx-topic-card">
                    <div class="event-card-top">
                        <span class="event-badge-cat">Internship</span>
                        <?php if ($isOpen): ?>
                            <span class="rtx-badge-live-open"><span class="rtx-live-pulse"></span> Live Open</span>
                        <?php else: ?>
                            <span class="event-badge-seats seats-closed">Closed</span>
                        <?php endif; ?>
                    </div>

                    <div class="topic-mini-banner">
                        <div class="topic-mini-icon"><i class="<?php echo htmlspecialchars($card['iconClass']); ?>"></i></div>
                        <div class="topic-mini-meta">
                            <span class="topic-mini-sub"><?php echo htmlspecialchars($card['dateSummary']); ?></span>
                            <span class="topic-mini-mode"><i class="fas fa-laptop-house me-1 text-info"></i> <?php echo htmlspecialchars($card['modeLabel']); ?></span>
                        </div>
                    </div>

                    <div class="event-body">
                        <h2 class="event-title"><?php echo htmlspecialchars($card['title']); ?></h2>

                        <div class="rtx-topic-modes-wrap">
                            <?php foreach ($card['modeRows'] as $mr): ?>
                                <div class="rtx-mode-pill">
                                    <span><strong><?php echo htmlspecialchars($mr['mode']); ?>:</strong> <?php echo htmlspecialchars($mr['dates']); ?></span>
                                    <span class="<?php echo $mr['open'] ? 'rtx-mode-seats-open' : 'rtx-mode-seats-closed'; ?>">
                                        <?php echo htmlspecialchars($mr['seatsText']); ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php if (!empty($previewPlans)): ?>
                            <div class="payment-mini-grid">
                                <?php foreach ($previewPlans as $pp): ?>
                                    <div class="payment-mini-box">
                                        <span class="payment-mini-label" title="<?php echo htmlspecialchars($pp['label']); ?>"><?php echo htmlspecialchars($pp['label']); ?></span>
                                        <span class="payment-mini-price">₹<?php echo htmlspecialchars(ltrim($pp['amount'], '₹Rs. ')); ?></span>
                                    </div>
                                <?php endforeach; ?>
                                <?php if ($extraCount > 0): ?>
                                    <button type="button" class="payment-mini-more" onclick="openDetailsModal(this)" <?php echo $detailAttr; ?>>
                                        +<?php echo $extraCount; ?> More Package<?php echo $extraCount > 1 ? 's' : ''; ?> &mdash; View All
                                    </button>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <div class="event-actions">
                            <button type="button" class="btn-details" onclick="openDetailsModal(this)" <?php echo $detailAttr; ?>>
                                <i class="fas fa-info-circle me-1"></i> More Details
                            </button>

                            <?php if ($isOpen): ?>
                                <a href="<?php echo htmlspecialchars($card['regHref']); ?>" class="btn-register">
                                    <i class="fas fa-ticket-alt me-1"></i> Register Now
                                </a>
                            <?php else: ?>
                                <a href="#" class="btn-register disabled">Closed</a>
                            <?php endif; ?>

                            <button type="button" class="btn-share" onclick="<?php echo $shareCall; ?>">
                                <i class="fas fa-share-alt"></i> Share
                            </button>
                        </div>
                    </div>
                </article>
            </div>
            <?php
        }
    }
}
