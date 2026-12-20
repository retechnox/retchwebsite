<?php
/**
 * Shared dynamic renderer for live Registration Topics (`reg_topics` + `reg_fee_packages`).
 * Displays screenshot-style compact dark-blue cards with topic icon, modes, fee boxes,
 * and a prominent red LIVE OPEN badge on both Internship and Upcoming Events pages,
 * placed immediately after uploaded poster cards.
 */

require_once __DIR__ . '/reg_system.php';
require_once __DIR__ . '/tut_system.php';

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
            gap: 4px;
            margin-bottom: 8px;
        }

        .rtx-mode-pill {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            background: rgba(19, 47, 81, 0.55);
            border: 1px solid rgba(56, 189, 248, 0.25);
            border-radius: 7px;
            padding: 4px 9px;
            font-size: 0.72rem;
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
            min-height: 2.5em;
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
            padding: 10px 13px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topic-mini-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.25), rgba(56, 189, 248, 0.12));
            border: 1px solid rgba(56, 189, 248, 0.45);
            color: #38bdf8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
            box-shadow: 0 5px 14px rgba(14, 165, 233, 0.24);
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

        .rtx-topic-card .countdown-box {
            margin-bottom: 10px;
        }

        .countdown-box.is-ongoing {
            border-color: rgba(16, 185, 129, 0.5);
            background-color: rgba(6, 32, 26, 0.72);
        }

        .countdown-box.is-ongoing .countdown-label {
            color: #34d399;
        }

        .countdown-box.is-ongoing .time-unit {
            border-color: rgba(16, 185, 129, 0.3);
        }

        .countdown-box.is-ended {
            border-color: rgba(148, 163, 184, 0.3);
            background-color: rgba(15, 23, 42, 0.75);
        }

        .countdown-box.is-ended .countdown-label {
            color: #94a3b8;
        }

        .countdown-box.is-ended .time-unit {
            opacity: 0.65;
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

if (!function_exists('rtxParseMonthToken')) {
    function rtxParseMonthToken(string $token): ?int
    {
        static $months = [
            'jan' => 1, 'january' => 1,
            'feb' => 2, 'february' => 2,
            'mar' => 3, 'march' => 3,
            'apr' => 4, 'april' => 4,
            'may' => 5,
            'jun' => 6, 'june' => 6,
            'jul' => 7, 'july' => 7,
            'aug' => 8, 'august' => 8,
            'sep' => 9, 'sept' => 9, 'september' => 9,
            'oct' => 10, 'october' => 10,
            'nov' => 11, 'november' => 11,
            'dec' => 12, 'december' => 12,
        ];
        $key = strtolower(trim($token));
        return $months[$key] ?? null;
    }
}

if (!function_exists('rtxExtractDateRangeTokens')) {
    /**
     * Extracts start/end month-day (and optional explicit year) pairs from human date text
     * such as "Dec 20–24", "Jan 1–5", "December 20, 2026 – January 11, 2027", "20–24 Dec".
     */
    function rtxExtractDateRangeTokens(string $raw): ?array
    {
        $clean = trim((string)preg_replace('/\([^)]*\)/', ' ', trim($raw)));
        $clean = str_replace(["\xE2\x80\x93", "\xE2\x80\x94", "\xE2\x88\x92", '–', '—', '−'], '-', $clean);
        $clean = preg_replace('/\b(?:to|and)\b/i', '-', $clean);
        $clean = str_replace('&', '-', (string)$clean);
        // Convert comma-separated day lists like "Jan 11, 12, 13, 14" (without eating ", 2027" year)
        $clean = preg_replace('/(\d{1,2})\s*,\s*(?=\d{1,2}(?:\D|$))/', '$1-', (string)$clean);
        $clean = preg_replace('/\s+/', ' ', (string)$clean);
        $clean = trim((string)$clean);
        if ($clean === '') {
            return null;
        }

        // ISO format: YYYY-MM-DD [ - YYYY-MM-DD ]
        if (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})(?:\s*-\s*(\d{4})-(\d{1,2})-(\d{1,2}))?$/', $clean, $m)) {
            $sy = (int)$m[1];
            $sm = (int)$m[2];
            $sd = (int)$m[3];
            $ey = isset($m[4]) && $m[4] !== '' ? (int)$m[4] : $sy;
            $em = isset($m[5]) && $m[5] !== '' ? (int)$m[5] : $sm;
            $ed = isset($m[6]) && $m[6] !== '' ? (int)$m[6] : $sd;
            if (checkdate($sm, $sd, $sy) && checkdate($em, $ed, $ey)) {
                return [
                    'startMonth' => $sm, 'startDay' => $sd, 'startYear' => $sy,
                    'endMonth' => $em, 'endDay' => $ed, 'endYear' => $ey,
                ];
            }
            return null;
        }

        $mRe = '(Jan(?:uary)?|Feb(?:ruary)?|Mar(?:ch)?|Apr(?:il)?|May|Jun(?:e)?|Jul(?:y)?|Aug(?:ust)?|Sep(?:t|tember)?|Oct(?:ober)?|Nov(?:ember)?|Dec(?:ember)?)';

        // Month Day [, Year] - Month Day [, Year]
        if (preg_match('/^' . $mRe . '\s+(\d{1,2})(?:st|nd|rd|th)?(?:\s*,?\s*(\d{4}))?\s*-\s*' . $mRe . '\s+(\d{1,2})(?:st|nd|rd|th)?(?:\s*,?\s*(\d{4}))?$/i', $clean, $m)) {
            $sm = rtxParseMonthToken($m[1]);
            $em = rtxParseMonthToken($m[4]);
            if ($sm !== null && $em !== null) {
                $sy = !empty($m[3]) ? (int)$m[3] : null;
                $ey = !empty($m[6]) ? (int)$m[6] : null;
                return [
                    'startMonth' => $sm, 'startDay' => (int)$m[2], 'startYear' => $sy,
                    'endMonth' => $em, 'endDay' => (int)$m[5], 'endYear' => $ey,
                ];
            }
        }

        // Month Day [ - Day ... ] - Day [, Year]
        if (preg_match('/^' . $mRe . '\s+(\d{1,2})(?:st|nd|rd|th)?(?:\s*-\s*\d{1,2}(?:st|nd|rd|th)?)*\s*-\s*(\d{1,2})(?:st|nd|rd|th)?(?:\s*,?\s*(\d{4}))?$/i', $clean, $m)) {
            $sm = rtxParseMonthToken($m[1]);
            if ($sm !== null) {
                $yr = !empty($m[4]) ? (int)$m[4] : null;
                return [
                    'startMonth' => $sm, 'startDay' => (int)$m[2], 'startYear' => $yr,
                    'endMonth' => $sm, 'endDay' => (int)$m[3], 'endYear' => $yr,
                ];
            }
        }

        // Day [ - Day ... ] - Day Month [, Year]
        if (preg_match('/^(\d{1,2})(?:st|nd|rd|th)?(?:\s*-\s*\d{1,2}(?:st|nd|rd|th)?)*\s*-\s*(\d{1,2})(?:st|nd|rd|th)?\s+' . $mRe . '(?:\s*,?\s*(\d{4}))?$/i', $clean, $m)) {
            $sm = rtxParseMonthToken($m[3]);
            if ($sm !== null) {
                $yr = !empty($m[4]) ? (int)$m[4] : null;
                return [
                    'startMonth' => $sm, 'startDay' => (int)$m[1], 'startYear' => $yr,
                    'endMonth' => $sm, 'endDay' => (int)$m[2], 'endYear' => $yr,
                ];
            }
        }

        // Day Month [, Year] - Day Month [, Year]
        if (preg_match('/^(\d{1,2})(?:st|nd|rd|th)?\s+' . $mRe . '(?:\s*,?\s*(\d{4}))?\s*-\s*(\d{1,2})(?:st|nd|rd|th)?\s+' . $mRe . '(?:\s*,?\s*(\d{4}))?$/i', $clean, $m)) {
            $sm = rtxParseMonthToken($m[2]);
            $em = rtxParseMonthToken($m[5]);
            if ($sm !== null && $em !== null) {
                $sy = !empty($m[3]) ? (int)$m[3] : null;
                $ey = !empty($m[6]) ? (int)$m[6] : null;
                return [
                    'startMonth' => $sm, 'startDay' => (int)$m[1], 'startYear' => $sy,
                    'endMonth' => $em, 'endDay' => (int)$m[4], 'endYear' => $ey,
                ];
            }
        }

        // Single date: Month Day [, Year]
        if (preg_match('/^' . $mRe . '\s+(\d{1,2})(?:st|nd|rd|th)?(?:\s*,?\s*(\d{4}))?$/i', $clean, $m)) {
            $sm = rtxParseMonthToken($m[1]);
            if ($sm !== null) {
                $yr = !empty($m[3]) ? (int)$m[3] : null;
                return [
                    'startMonth' => $sm, 'startDay' => (int)$m[2], 'startYear' => $yr,
                    'endMonth' => $sm, 'endDay' => (int)$m[2], 'endYear' => $yr,
                ];
            }
        }

        // Single date: Day Month [, Year]
        if (preg_match('/^(\d{1,2})(?:st|nd|rd|th)?\s+' . $mRe . '(?:\s*,?\s*(\d{4}))?$/i', $clean, $m)) {
            $sm = rtxParseMonthToken($m[2]);
            if ($sm !== null) {
                $yr = !empty($m[3]) ? (int)$m[3] : null;
                return [
                    'startMonth' => $sm, 'startDay' => (int)$m[1], 'startYear' => $yr,
                    'endMonth' => $sm, 'endDay' => (int)$m[1], 'endYear' => $yr,
                ];
            }
        }

        return null;
    }
}

if (!function_exists('rtxParseTopicDateWindow')) {
    /**
     * Parses a topic's date string into IST start & end Unix timestamps,
     * comparing against the configured schedule range and current timestamp to resolve years.
     */
    function rtxParseTopicDateWindow(
        string $dateText,
        string $scheduleRange = '',
        string $startTime = '09:00:00',
        string $endTime = '23:59:59',
        ?int $nowTs = null
    ): ?array {
        $tokens = rtxExtractDateRangeTokens($dateText);
        if ($tokens === null) {
            return null;
        }

        $tz = new DateTimeZone('Asia/Kolkata');
        $now = $nowTs ?? time();
        $currentYear = (int)(new DateTimeImmutable('@' . $now))->setTimezone($tz)->format('Y');

        $rangeTokens = $scheduleRange !== '' ? rtxExtractDateRangeTokens($scheduleRange) : null;
        $rangeStartTs = null;
        $rangeEndTs = null;
        $rangeYears = [];
        if (preg_match_all('/\b(20\d{2})\b/', $scheduleRange, $ym)) {
            $rangeYears = array_values(array_unique(array_map('intval', $ym[1])));
        }
        if ($rangeTokens !== null) {
            $rSy = $rangeTokens['startYear'] ?? ($rangeTokens['endYear'] ?? $currentYear);
            $rEy = $rangeTokens['endYear'] ?? $rSy;
            if ($rangeTokens['endYear'] === null && $rangeTokens['endMonth'] < $rangeTokens['startMonth']) {
                $rEy = $rSy + 1;
            }
            if (checkdate($rangeTokens['startMonth'], $rangeTokens['startDay'], $rSy)
                && checkdate($rangeTokens['endMonth'], $rangeTokens['endDay'], $rEy)) {
                $rangeStartTs = (new DateTimeImmutable(sprintf('%04d-%02d-%02d 00:00:00', $rSy, $rangeTokens['startMonth'], $rangeTokens['startDay']), $tz))->getTimestamp();
                $rangeEndTs = (new DateTimeImmutable(sprintf('%04d-%02d-%02d 23:59:59', $rEy, $rangeTokens['endMonth'], $rangeTokens['endDay']), $tz))->getTimestamp();
            }
        }

        $startYear = $tokens['startYear'];
        $endYear = $tokens['endYear'];

        if ($startYear === null) {
            if ($endYear !== null) {
                $startYear = ($tokens['endMonth'] < $tokens['startMonth']) ? ($endYear - 1) : $endYear;
            } elseif ($rangeStartTs !== null && $rangeEndTs !== null) {
                $candidates = array_values(array_unique(array_merge($rangeYears, [$currentYear, $currentYear + 1, $currentYear - 1])));
                foreach ($candidates as $cy) {
                    if (!checkdate($tokens['startMonth'], $tokens['startDay'], $cy)) {
                        continue;
                    }
                    $candTs = (new DateTimeImmutable(sprintf('%04d-%02d-%02d 12:00:00', $cy, $tokens['startMonth'], $tokens['startDay']), $tz))->getTimestamp();
                    if ($candTs >= $rangeStartTs && $candTs <= $rangeEndTs) {
                        $startYear = $cy;
                        break;
                    }
                }
                if ($startYear === null) {
                    foreach ($candidates as $cy) {
                        if (!checkdate($tokens['startMonth'], $tokens['startDay'], $cy)) {
                            continue;
                        }
                        $candTs = (new DateTimeImmutable(sprintf('%04d-%02d-%02d 12:00:00', $cy, $tokens['startMonth'], $tokens['startDay']), $tz))->getTimestamp();
                        if ($candTs >= ($rangeStartTs - 31 * 86400) && $candTs <= ($rangeEndTs + 31 * 86400)) {
                            $startYear = $cy;
                            break;
                        }
                    }
                }
            }

            if ($startYear === null) {
                $startYear = $currentYear;
                $probeEndYear = ($tokens['endMonth'] < $tokens['startMonth']) ? ($currentYear + 1) : $currentYear;
                if (checkdate($tokens['endMonth'], $tokens['endDay'], $probeEndYear)) {
                    $probeEndTs = (new DateTimeImmutable(sprintf('%04d-%02d-%02d 23:59:59', $probeEndYear, $tokens['endMonth'], $tokens['endDay']), $tz))->getTimestamp();
                    if ($probeEndTs < ($now - 45 * 86400)) {
                        $startYear = $currentYear + 1;
                    }
                }
            }
        }

        if ($endYear === null) {
            $endYear = ($tokens['endMonth'] < $tokens['startMonth']) ? ($startYear + 1) : $startYear;
        }

        if (!checkdate($tokens['startMonth'], $tokens['startDay'], $startYear)
            || !checkdate($tokens['endMonth'], $tokens['endDay'], $endYear)) {
            return null;
        }

        $startDt = new DateTimeImmutable(sprintf('%04d-%02d-%02d %s', $startYear, $tokens['startMonth'], $tokens['startDay'], $startTime), $tz);
        $endDt = new DateTimeImmutable(sprintf('%04d-%02d-%02d %s', $endYear, $tokens['endMonth'], $tokens['endDay'], $endTime), $tz);
        if ($endDt->getTimestamp() < $startDt->getTimestamp()) {
            $endDt = $startDt->setTime(23, 59, 59);
        }

        return [
            'startTs' => $startDt->getTimestamp(),
            'endTs' => $endDt->getTimestamp(),
        ];
    }
}

if (!function_exists('rtxResolveTopicCountdown')) {
    /**
     * Compares a topic's online/offline batch dates against the current timestamp
     * and returns the active countdown state, target ISO date, and initial digits.
     */
    function rtxResolveTopicCountdown(
        bool $onEnabled,
        string $onDates,
        bool $onOpen,
        bool $offEnabled,
        string $offDates,
        bool $offOpen,
        bool $isOpen,
        array $settings,
        ?int $nowTs = null
    ): array {
        $now = $nowTs ?? time();
        $windows = [];

        $onSchedule = (string)($settings['online_schedule_range'] ?? '');
        $offSchedule = (string)($settings['offline_schedule_range'] ?? '');

        $includeOnline = $onEnabled && $onDates !== '' && (!$isOpen || $onOpen);
        $includeOffline = $offEnabled && $offDates !== '' && (!$isOpen || $offOpen);
        if (!$includeOnline && !$includeOffline) {
            $includeOnline = $onEnabled && $onDates !== '';
            $includeOffline = $offEnabled && $offDates !== '';
        }

        if ($includeOffline) {
            $win = rtxParseTopicDateWindow($offDates, $offSchedule ?: $onSchedule, '09:00:00', '18:00:00', $now);
            if ($win !== null) {
                $windows[] = $win + ['mode' => 'Offline'];
            }
        }
        if ($includeOnline) {
            $win = rtxParseTopicDateWindow($onDates, $onSchedule ?: $offSchedule, '19:00:00', '23:59:59', $now);
            if ($win !== null) {
                $windows[] = $win + ['mode' => 'Online'];
            }
        }

        if (empty($windows)) {
            return [
                'state' => 'none',
                'isoDate' => '',
                'endIsoDate' => '',
                'label' => '',
                'diff' => 0,
            ];
        }

        $upcoming = array_values(array_filter($windows, static fn(array $w): bool => $w['startTs'] > $now));
        $ongoing = array_values(array_filter($windows, static fn(array $w): bool => $w['startTs'] <= $now && $now <= $w['endTs']));

        $hasDifferentDates = ($onEnabled && $offEnabled && $onDates !== '' && $offDates !== '' && strcasecmp($onDates, $offDates) !== 0);

        if (!empty($upcoming)) {
            usort($upcoming, static fn(array $a, array $b): int => $a['startTs'] <=> $b['startTs']);
            $chosen = $upcoming[0];
            $label = $hasDifferentDates ? ($chosen['mode'] . ' Starts In') : ($isOpen ? 'Starts In' : 'Batch Starts In');
            return [
                'state' => 'upcoming',
                'isoDate' => date('c', $chosen['startTs']),
                'endIsoDate' => date('c', $chosen['endTs']),
                'label' => $label,
                'diff' => max(0, $chosen['startTs'] - $now),
            ];
        }

        if (!empty($ongoing)) {
            usort($ongoing, static fn(array $a, array $b): int => $b['endTs'] <=> $a['endTs']);
            $chosen = $ongoing[0];
            $label = $hasDifferentDates ? ($chosen['mode'] . ' Live • Ends In') : 'Live Now • Ends In';
            return [
                'state' => 'ongoing',
                'isoDate' => date('c', $chosen['startTs']),
                'endIsoDate' => date('c', $chosen['endTs']),
                'label' => $label,
                'diff' => max(0, $chosen['endTs'] - $now),
            ];
        }

        usort($windows, static fn(array $a, array $b): int => $b['endTs'] <=> $a['endTs']);
        $chosen = $windows[0];
        return [
            'state' => 'ended',
            'isoDate' => date('c', $chosen['startTs']),
            'endIsoDate' => date('c', $chosen['endTs']),
            'label' => 'Batch Completed',
            'diff' => 0,
        ];
    }
}

if (!function_exists('rtxTutShortTopicLabel')) {
    function rtxTutShortTopicLabel(string $name): string
    {
        $low = strtolower($name);
        if (strpos($low, 'graphics') !== false || strpos($low, 'gmest103') !== false) {
            return 'Graphics';
        }
        if (strpos($low, 'ieee') !== false || strpos($low, 'electrical') !== false || strpos($low, 'gxest104') !== false) {
            return 'IEEE';
        }
        if (strpos($low, 'python') !== false || strpos($low, 'ucest105') !== false) {
            return 'Python';
        }
        if (strpos($low, 'programming in c') !== false || strpos($low, 'gxest204') !== false) {
            return 'Programming in C';
        }
        $clean = preg_replace('/^[A-Z]{2,}[0-9]{2,}\s*[-–—:]\s*/i', '', trim($name));
        $clean = preg_replace('/\([^)]*scheme[^)]*\)/i', '', (string)$clean);
        $clean = trim((string)$clean);
        if (strlen($clean) > 26) {
            $clean = rtrim(substr($clean, 0, 24)) . '…';
        }
        return $clean !== '' ? $clean : $name;
    }
}

if (!function_exists('rtxBuildRegTopicCards')) {
    function rtxBuildRegTopicCards(?PDO $pdo = null, array $options = []): array
    {
        $bundle = isset($options['bundle']) && is_array($options['bundle'])
            ? $options['bundle']
            : rtxRegGetPublicData($pdo);
        $regBase = (string)($options['regBase'] ?? 'internship_register.php');
        $typeLabel = (string)($options['typeLabel'] ?? 'Internship');
        $anchorPrefix = (string)($options['anchorPrefix'] ?? 'REG-TOPIC-');
        $defaultDateSummary = (string)($options['defaultDateSummary'] ?? 'Dec 2026 – Jan 2027');
        $trackPrefix = (string)($options['trackPrefix'] ?? 'Live Registration Track');
        $defaultModeSubtitle = (string)($options['onlineModeSubtitle'] ?? 'Online Live Meet (After 7 PM)');
        $benefitLine = (string)($options['benefitLine'] ?? '• Verified Certificates & Direct WhatsApp Topic Group included upon registration.');

        $topics = $bundle['topics'] ?? [];
        $packages = $bundle['packages'] ?? [];
        $settings = $bundle['settings'] ?? [];
        $offlineLoc = trim((string)($settings['offline_location'] ?? 'Ernakulam')) ?: 'Ernakulam';

        $onlinePkgs = [];
        $offlinePkgs = [];
        foreach ($packages as $pkg) {
            $item = [
                'label' => (string)$pkg['label'],
                'amount' => (string)$pkg['amount'],
                'mode' => (($pkg['mode'] ?? '') === 'offline') ? 'offline' : 'online',
                'includes_internship' => !empty($pkg['includes_internship']) ? 1 : 0,
            ];
            if ($item['mode'] === 'offline') {
                $offlinePkgs[] = $item;
            } else {
                $onlinePkgs[] = $item;
            }
        }

        $isTuitionRegBase = (strpos($regBase, 'tuition') !== false);
        $s1ShortList = [];
        foreach ($topics as $tpCheck) {
            if ($isTuitionRegBase || isset($tpCheck['allow_tuition_only'])) {
                $isS1 = function_exists('rtxTutClassifyTopicSection')
                    ? (rtxTutClassifyTopicSection($tpCheck) === 's1')
                    : true;
                if ($isS1 && !empty($tpCheck['topic_name'])) {
                    $lbl = rtxTutShortTopicLabel((string)$tpCheck['topic_name']);
                    if (!in_array($lbl, $s1ShortList, true)) {
                        $s1ShortList[] = $lbl;
                    }
                }
            }
        }
        $s1Pairs = [];
        for ($i = 0; $i < count($s1ShortList); $i++) {
            for ($j = $i + 1; $j < count($s1ShortList); $j++) {
                $s1Pairs[] = $s1ShortList[$i] . ' & ' . $s1ShortList[$j];
            }
        }
        $s1AnyTwoSuffix = !empty($s1Pairs)
            ? ' (' . implode(' / ', $s1Pairs) . ')'
            : ' (Graphics & IEEE / Graphics & Python / Python & IEEE)';
        $s1AllComboSuffix = '';
        if (count($s1ShortList) >= 2) {
            $last = $s1ShortList[count($s1ShortList) - 1];
            $rest = array_slice($s1ShortList, 0, -1);
            $s1AllComboSuffix = ' (' . implode(', ', $rest) . ' & ' . $last . ')';
        }

        $cards = [];
        foreach ($topics as $tp) {
            $topicId = (int)($tp['id'] ?? 0);
            $topicName = trim((string)($tp['topic_name'] ?? ''));
            $customDetails = trim((string)($tp['details'] ?? ''));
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
                $modeLabel = $defaultModeSubtitle;
            }

            $dateParts = array_values(array_unique(array_filter([$onDates, $offDates], static fn($d) => $d !== '')));
            $dateSummary = !empty($dateParts) ? implode(' • ', $dateParts) : $defaultDateSummary;

            $modeRows = [];
            $descLines = [];
            if ($customDetails !== '') {
                $descLines[] = $customDetails;
            }
            if ($onEnabled) {
                $onStatusStr = $onOpen ? ($onSeats . ' Seats Open') : 'Closed';
                $modeRows[] = [
                    'mode' => 'Online',
                    'dates' => $onDates ?: 'Live Meet',
                    'seatsText' => $onStatusStr,
                    'open' => $onOpen,
                ];
                $descLines[] = '• Online Mode: ' . ($onDates ?: 'Upcoming') . ' — ' . $onStatusStr;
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

            $tpAllowTuitionOnly = isset($tp['allow_tuition_only']) ? ((int)$tp['allow_tuition_only'] === 1) : true;
            $tpTuitionOnlyFee = (int)($tp['tuition_only_fee'] ?? 0);
            $tpAllowIntern = !empty($tp['allow_internship']);
            $tpInternFee = (int)($tp['tuition_internship_fee'] ?? 0);
            $isTuitionFlow = (strpos($regBase, 'tuition') !== false) || isset($tp['allow_tuition_only']);

            if ($isTuitionFlow) {
                $plans = [];
                $planMode = $onEnabled ? 'online' : 'offline';
                $isS1Topic = function_exists('rtxTutClassifyTopicSection')
                    ? (rtxTutClassifyTopicSection($tp) === 's1')
                    : true;

                $thisShort = rtxTutShortTopicLabel($topicName);

                if ($tpAllowTuitionOnly) {
                    if ($tpTuitionOnlyFee > 0) {
                        if ($isS1Topic && $tpTuitionOnlyFee === 199) {
                            $plans[] = ['label' => 'SINGLE SUBJECT (' . $thisShort . ')', 'amount' => '199', 'mode' => $planMode];
                            $plans[] = ['label' => 'ANY 2 SUBJECTS' . $s1AnyTwoSuffix, 'amount' => '399', 'mode' => $planMode];
                            $plans[] = ['label' => 'COMBO OFFER : ALL ' . max(3, count($s1ShortList)) . ' SUBJECTS' . $s1AllComboSuffix, 'amount' => '550', 'mode' => $planMode];
                        } else {
                            $plans[] = [
                                'label' => 'Basic Plan - Tuition Only (' . $thisShort . ')',
                                'amount' => (string)$tpTuitionOnlyFee,
                                'mode' => $planMode,
                            ];
                        }
                    } elseif ($isS1Topic) {
                        // S1 Admin auto pricing (0 = 199 / 399 / 550) — include topic names clearly
                        $plans[] = ['label' => 'SINGLE SUBJECT (' . $thisShort . ')', 'amount' => '199', 'mode' => $planMode];
                        $plans[] = ['label' => 'ANY 2 SUBJECTS' . $s1AnyTwoSuffix, 'amount' => '399', 'mode' => $planMode];
                        $plans[] = ['label' => 'COMBO OFFER : ALL ' . max(3, count($s1ShortList)) . ' SUBJECTS' . $s1AllComboSuffix, 'amount' => '550', 'mode' => $planMode];
                    }
                }
                if ($tpAllowIntern && $tpInternFee > 0) {
                    $plans[] = [
                        'label' => 'Offer Plan - ' . $thisShort . ' (Internship Certificate + 10 KTU Points)',
                        'amount' => (string)$tpInternFee,
                        'mode' => $planMode,
                    ];
                }
                $previewPlans = array_slice($plans, 0, 3);
            } else {
                $filterByFlags = static function (array $pkgList) use ($tpAllowTuitionOnly, $tpAllowIntern): array {
                    return array_values(array_filter($pkgList, static function (array $p) use ($tpAllowTuitionOnly, $tpAllowIntern): bool {
                        $isIntern = !empty($p['includes_internship']);
                        return $isIntern ? $tpAllowIntern : $tpAllowTuitionOnly;
                    }));
                };
                $filteredOn = $onEnabled ? $filterByFlags($onlinePkgs) : [];
                $filteredOff = $offEnabled ? $filterByFlags($offlinePkgs) : [];
                $plans = array_merge($filteredOn, $filteredOff);

                $previewPlans = [];
                if ($onEnabled && $offEnabled) {
                    if (!empty($filteredOn)) {
                        $previewPlans[] = $filteredOn[0];
                    }
                    if (!empty($filteredOff)) {
                        $previewPlans[] = $filteredOff[0];
                    }
                } else {
                    $previewPlans = array_slice($plans, 0, 2);
                }
            }

            $defaultMode = $onOpen ? 'online' : ($offOpen ? 'offline' : ($onEnabled ? 'online' : 'offline'));
            $regHref = ($isTuitionFlow && $topicId === 1 && $defaultMode === 'online')
                ? 'Tuition_RegisterNow'
                : ($regBase . '?topic_id=' . $topicId . '&mode=' . $defaultMode);

            $descText = "{$trackPrefix}: {$topicName}\n\n"
                . implode("\n", $descLines)
                . "\n\n" . $benefitLine;

            $countdown = rtxResolveTopicCountdown(
                $onEnabled,
                $onDates,
                $onOpen,
                $offEnabled,
                $offDates,
                $offOpen,
                $isOpen,
                $settings
            );

            $hasTopicPoster = ($isTuitionFlow && (!empty($tp['has_poster']) || !empty($tp['poster_data'])));
            $topicPosterVer = (int)($tp['poster_ver'] ?? 0);
            $topicPosterUrl = $hasTopicPoster
                ? (!empty($tp['poster_data']) ? (string)$tp['poster_data'] : ('poster.php?type=tuition_topic&id=' . $topicId . '&v=' . $topicPosterVer))
                : '';
            $topicPosterThumb = $hasTopicPoster
                ? (!empty($tp['poster_data']) ? (string)$tp['poster_data'] : ($topicPosterUrl . '&thumb=1'))
                : '';

            $cards[] = [
                'topic_id' => $topicId,
                'anchor' => $anchorPrefix . $topicId,
                'title' => $topicName,
                'details' => $customDetails,
                'typeLabel' => $typeLabel,
                'iconClass' => $iconClass,
                'subTag' => $subTag,
                'hasPoster' => $hasTopicPoster,
                'poster' => $topicPosterUrl,
                'posterThumb' => $topicPosterThumb,
                'dateSummary' => $dateSummary,
                'modeLabel' => $modeLabel,
                'modeRows' => $modeRows,
                'isOpen' => $isOpen,
                'totalSeats' => $totalSeats,
                'plans' => $plans,
                'previewPlans' => $previewPlans,
                'regHref' => $regHref,
                'description' => $descText,
                'isoDate' => $countdown['isoDate'],
                'endIsoDate' => $countdown['endIsoDate'],
                'countdownLabel' => $countdown['label'],
                'countdownState' => $countdown['state'],
                'countdownDiff' => $countdown['diff'],
                'sortOrder' => (int)($tp['sort_order'] ?? 100),
            ];
        }

        // Open topics first ordered by soonest timer (fewer days first, then increasing),
        // followed by items without an active timer, then closed items.
        usort($cards, static function (array $a, array $b): int {
            if ($a['isOpen'] !== $b['isOpen']) {
                return $a['isOpen'] ? -1 : 1;
            }
            $aActive = in_array((string)($a['countdownState'] ?? ''), ['upcoming', 'ongoing'], true) && (int)($a['countdownDiff'] ?? 0) > 0;
            $bActive = in_array((string)($b['countdownState'] ?? ''), ['upcoming', 'ongoing'], true) && (int)($b['countdownDiff'] ?? 0) > 0;
            if ($aActive !== $bActive) {
                return $aActive ? -1 : 1;
            }
            if ($aActive && $bActive && (int)$a['countdownDiff'] !== (int)$b['countdownDiff']) {
                return (int)$a['countdownDiff'] <=> (int)$b['countdownDiff'];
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
     * @param string $context 'program' (all_internship.php / all_tut.php) or 'event' (upcoming_events.php)
     */
    function rtxRenderRegTopicCards(string $context = 'program', ?PDO $pdo = null, ?array $preloadedCards = null, array $options = []): void
    {
        $cards = $preloadedCards !== null ? $preloadedCards : rtxBuildRegTopicCards($pdo, $options);
        foreach ($cards as $card) {
            $cardTypeLabel = (string)($card['typeLabel'] ?? ($options['typeLabel'] ?? 'Internship'));
            $isOpen = $card['isOpen'];
            $plans = $card['plans'];
            $previewPlans = $card['previewPlans'];
            $extraCount = max(0, count($plans) - count($previewPlans));
            $anchor = $card['anchor'];
            $statusLabel = $isOpen ? 'LIVE OPEN' : 'Closed';
            $cdState = (string)($card['countdownState'] ?? 'none');
            $cdStartIso = (string)($card['isoDate'] ?? '');
            $cdEndIso = (string)($card['endIsoDate'] ?? '');
            $cdLabel = (string)($card['countdownLabel'] ?? 'Starts In');
            $cdDiff = max(0, (int)($card['countdownDiff'] ?? 0));
            $cdTargetIso = ($cdState === 'ongoing') ? $cdEndIso : (($cdState === 'upcoming') ? $cdStartIso : '');
            $cdDays = str_pad((string)floor($cdDiff / 86400), 2, '0', STR_PAD_LEFT);
            $cdHours = str_pad((string)floor(($cdDiff % 86400) / 3600), 2, '0', STR_PAD_LEFT);
            $cdMins = str_pad((string)floor(($cdDiff % 3600) / 60), 2, '0', STR_PAD_LEFT);
            $cdSecs = str_pad((string)($cdDiff % 60), 2, '0', STR_PAD_LEFT);

            $cardHasPoster = !empty($card['hasPoster']) && !empty($card['poster']);
            $cardPoster = (string)($card['poster'] ?? '');
            $cardPosterThumb = (string)($card['posterThumb'] ?? $cardPoster);

            if ($context === 'event') {
                $payloadArr = [
                    'id' => 200000 + $card['topic_id'],
                    'anchor' => $anchor,
                    'title' => $card['title'],
                    'category' => $cardTypeLabel,
                    'date' => $card['dateSummary'],
                    'dateLabel' => 'Dates',
                    'isoDate' => $cdStartIso,
                    'endIsoDate' => $cdEndIso,
                    'countdownLabel' => $cdLabel,
                    'countdownState' => $cdState,
                    'venue' => $card['modeLabel'],
                    'seats' => $card['totalSeats'],
                    'seatLabel' => $statusLabel,
                    'seatClass' => $isOpen ? 'rtx-badge-live-open' : 'seats-closed',
                    'isClosed' => !$isOpen,
                    'isTopicCard' => !$cardHasPoster,
                    'topicIcon' => $card['iconClass'],
                    'topicSub' => $card['subTag'] . ' • ' . $card['modeLabel'],
                    'poster' => $cardPoster,
                    'description' => $card['description'],
                    'regUrl' => $card['regHref'],
                    'isDirectSiteForm' => true,
                    'isDefaultWa' => false,
                    'plans' => $plans,
                ];
                $payloadJson = htmlspecialchars(json_encode($payloadArr, JSON_UNESCAPED_UNICODE), ENT_QUOTES);
                $wrapAttrs = 'class="col-12 col-md-6 col-lg-4 event-item" id="' . htmlspecialchars($anchor) . '" data-category="' . htmlspecialchars($cardTypeLabel) . '" data-status="' . ($isOpen ? 'open' : 'closed') . '"';
                $detailAttr = 'data-event="' . $payloadJson . '"';
                $shareCall = "shareEvent('" . htmlspecialchars($anchor, ENT_QUOTES) . "', '" . htmlspecialchars($card['title'], ENT_QUOTES) . "', '" . htmlspecialchars($card['dateSummary'], ENT_QUOTES) . "', " . (int)$card['totalSeats'] . ")";
            } else {
                $payloadArr = [
                    'id' => 200000 + $card['topic_id'],
                    'anchor' => $anchor,
                    'type' => $cardTypeLabel,
                    'title' => $card['title'],
                    'description' => $card['description'],
                    'status' => $statusLabel,
                    'statusClass' => $isOpen ? 'rtx-badge-live-open' : 'seats-closed',
                    'isOpen' => $isOpen,
                    'isoDate' => $cdStartIso,
                    'endIsoDate' => $cdEndIso,
                    'countdownLabel' => $cdLabel,
                    'countdownState' => $cdState,
                    'hasPoster' => $cardHasPoster,
                    'poster' => $cardPoster,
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
                        <span class="event-badge-cat"><?php echo htmlspecialchars($cardTypeLabel); ?></span>
                        <?php if ($isOpen): ?>
                            <span class="rtx-badge-live-open"><span class="rtx-live-pulse"></span> Live Open</span>
                        <?php else: ?>
                            <span class="event-badge-seats seats-closed">Closed</span>
                        <?php endif; ?>
                    </div>

                    <?php if ($cardHasPoster): ?>
                        <div class="poster-wrap" onclick="openPosterModal('<?php echo htmlspecialchars($cardPoster, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($card['title'], ENT_QUOTES); ?>')" style="padding:8px 12px 3px;">
                            <img src="<?php echo htmlspecialchars($cardPosterThumb); ?>" alt="<?php echo htmlspecialchars($card['title']); ?> Poster" loading="lazy" decoding="async" style="max-height:195px;object-fit:contain;">
                            <span class="poster-zoom-hint"><i class="fas fa-expand-alt"></i> Full Poster</span>
                        </div>
                    <?php else: ?>
                        <div class="topic-mini-banner">
                            <div class="topic-mini-icon"><i class="<?php echo htmlspecialchars($card['iconClass']); ?>"></i></div>
                            <div class="topic-mini-meta">
                                <span class="topic-mini-sub"><?php echo htmlspecialchars($card['dateSummary']); ?></span>
                                <span class="topic-mini-mode"><i class="fas fa-laptop-house me-1 text-info"></i> <?php echo htmlspecialchars($card['modeLabel']); ?></span>
                            </div>
                        </div>
                    <?php endif; ?>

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

                        <?php if ($cdState !== 'none'): ?>
                            <?php
                                $cdExtraClass = $cdState === 'ongoing' ? ' is-ongoing' : ($cdState === 'ended' ? ' is-ended' : '');
                            ?>
                            <div class="countdown-box<?php echo $cdExtraClass; ?>"
                                data-countdown="<?php echo htmlspecialchars($cdTargetIso); ?>"
                                data-countdown-start="<?php echo htmlspecialchars($cdStartIso); ?>"
                                data-countdown-end="<?php echo htmlspecialchars($cdEndIso); ?>"
                                data-countdown-label="<?php echo htmlspecialchars($cdLabel); ?>">
                                <div class="countdown-label"><i class="far fa-clock me-1"></i> <span class="cd-label-text"><?php echo htmlspecialchars($cdLabel); ?></span></div>
                                <div class="countdown-grid">
                                    <div class="time-unit"><span class="num cd-days"><?php echo $cdDays; ?></span><span class="lbl">Days</span></div>
                                    <div class="time-unit"><span class="num cd-hours"><?php echo $cdHours; ?></span><span class="lbl">Hrs</span></div>
                                    <div class="time-unit"><span class="num cd-mins"><?php echo $cdMins; ?></span><span class="lbl">Min</span></div>
                                    <div class="time-unit"><span class="num cd-secs"><?php echo $cdSecs; ?></span><span class="lbl">Sec</span></div>
                                </div>
                            </div>
                        <?php endif; ?>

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
