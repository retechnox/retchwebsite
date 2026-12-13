<?php
require_once __DIR__ . '/data_cache.php';

$allPartnerLogos = rtxCacheGet('index_logos', 120);
if ($allPartnerLogos === null) {
    $logosSql = "SELECT id, section_type, title, image_path, LENGTH(image_data) AS image_len FROM partner_logos WHERE is_active = 1 ORDER BY id DESC";
    $getDb = static function () {
        if (function_exists('getHomePdo')) {
            return getHomePdo();
        }
        return include dirname(__DIR__) . '/db.php';
    };

    try {
        $lStmt = $getDb()->query($logosSql);
        $allPartnerLogos = $lStmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        try {
            $db = $getDb();
            $db->exec("
                CREATE TABLE IF NOT EXISTS partner_logos (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    section_type ENUM('institute', 'certification') NOT NULL DEFAULT 'institute',
                    title VARCHAR(150) DEFAULT NULL,
                    image_path VARCHAR(255) DEFAULT NULL,
                    image_data MEDIUMTEXT DEFAULT NULL,
                    is_active TINYINT(1) NOT NULL DEFAULT 1,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
            $logoCount = (int)$db->query("SELECT COUNT(*) FROM partner_logos")->fetchColumn();
            if ($logoCount === 0) {
                $seedLogoStmt = $db->prepare("INSERT INTO partner_logos (section_type, title, image_path, is_active) VALUES (?, ?, ?, 1)");
                $seedLogoStmt->execute(['institute', 'KTU Magic Academy', 'img/ktupori.png']);
            }
            $lStmt = $db->query($logosSql);
            $allPartnerLogos = $lStmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $innerEx) {
            $allPartnerLogos = [
                ['id' => 0, 'section_type' => 'institute', 'title' => 'KTU Magic Academy', 'image_path' => 'img/ktupori.png', 'image_len' => 0]
            ];
        }
    }
    rtxCacheSet('index_logos', $allPartnerLogos);
}

$leftInstitutes = [];
$rightCerts = [];
$rootDir = dirname(__DIR__);

foreach ($allPartnerLogos as $logoRow) {
    $src = null;
    if (!empty($logoRow['image_len']) && !empty($logoRow['id'])) {
        $src = 'poster.php?type=partner&id=' . (int)$logoRow['id'] . '&v=' . (int)$logoRow['image_len'] . '&trim=2';
    } elseif (!empty($logoRow['image_path']) && is_file($rootDir . '/' . $logoRow['image_path'])) {
        $src = $logoRow['image_path'];
    }
    if ($src === null) {
        continue;
    }
    $entry = ['src' => $src, 'title' => $logoRow['title'] ?: ''];
    if (($logoRow['section_type'] ?? 'institute') === 'certification') {
        $rightCerts[] = $entry;
    } else {
        $leftInstitutes[] = $entry;
    }
}
if (empty($leftInstitutes)) {
    $leftInstitutes[] = ['src' => 'img/ktupori.png', 'title' => 'KTU Magic Academy'];
}
?>
<style>
    .partner-section {
        background: linear-gradient(180deg, #e0f2fe 0%, #eef7ff 50%, #e0f2fe 100%);
        padding: 46px 0;
        border-top: 1px solid rgba(14, 165, 233, 0.25);
        position: relative;
        z-index: 2;
    }

    .partner-panel {
        background: rgba(255, 255, 255, 0.88);
        border: 1px solid rgba(14, 165, 233, 0.24);
        border-radius: 20px;
        padding: 20px 20px 18px;
        height: 100%;
        box-shadow: 0 12px 30px rgba(14, 165, 233, 0.1), 0 4px 12px rgba(12, 29, 51, 0.04);
        display: flex;
        flex-direction: column;
    }

    .partner-panel-head {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 10px;
        margin-bottom: 14px;
    }

    .partner-panel-title {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.84rem;
        font-weight: 800;
        letter-spacing: 1.1px;
        color: #0c1d33;
        text-transform: uppercase;
        margin: 0;
    }

    .partner-panel-title i {
        color: #0ea5e9;
        font-size: 0.95rem;
    }

    .partner-marquee-shell {
        position: relative;
    }

    .partner-marquee-stage {
        position: relative;
        display: flex;
        align-items: center;
    }

    .partner-marquee-viewport {
        overflow-x: auto;
        overflow-y: hidden;
        width: 100%;
        scrollbar-width: none;
        -ms-overflow-style: none;
        cursor: grab;
    }

    .partner-marquee-viewport::-webkit-scrollbar {
        display: none;
    }

    .partner-marquee-viewport.is-dragging {
        cursor: grabbing;
        user-select: none;
    }

    .partner-marquee-track {
        display: flex;
        align-items: center;
        gap: 20px;
        width: max-content;
        padding: 6px 4px;
    }

    .partner-logo-tile {
        flex: 0 0 auto;
        width: 140px;
        height: 98px;
        background: transparent;
        border: none;
        box-shadow: none;
        padding: 4px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        transition: transform 0.22s ease;
    }

    .partner-logo-tile:hover {
        transform: translateY(-2px) scale(1.04);
    }

    .partner-logo-img-wrap {
        width: 130px;
        height: 68px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .partner-logo-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
        pointer-events: none;
        mix-blend-mode: multiply;
    }

    .partner-logo-name {
        margin-top: 5px;
        height: 16px;
        line-height: 16px;
        font-size: 0.68rem;
        font-weight: 600;
        color: #0c1d33;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .partner-cert-fallback-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, #0c1d33, #0ea5e9);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        margin-bottom: 6px;
    }

    .partner-nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 4;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: 1px solid rgba(14, 165, 233, 0.35);
        background: rgba(255, 255, 255, 0.94);
        color: #0c1d33;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(12, 29, 51, 0.12);
        transition: background 0.2s ease, color 0.2s ease;
    }

    .partner-nav-btn:hover {
        background: #0ea5e9;
        color: #ffffff;
    }

    .partner-nav-btn.prev { left: -10px; }
    .partner-nav-btn.next { right: -10px; }

    @media (max-width: 768px) {
        .partner-section {
            padding: 28px 10px;
        }
        .partner-panel {
            padding: 16px 14px;
            border-radius: 16px;
        }
        .partner-marquee-track {
            gap: 14px;
        }
        .partner-logo-tile {
            width: 116px;
            height: 84px;
            padding: 2px;
        }
        .partner-logo-img-wrap {
            width: 108px;
            height: 56px;
        }
        .partner-nav-btn.prev { left: -4px; }
        .partner-nav-btn.next { right: -4px; }
    }

    @media (prefers-color-scheme: dark) {
        .partner-section {
            background: linear-gradient(180deg, #e0f2fe 0%, #eef7ff 50%, #e0f2fe 100%) !important;
        }
        .partner-panel {
            background: rgba(255, 255, 255, 0.88) !important;
        }
        .partner-panel-title,
        .partner-logo-name {
            color: #0c1d33 !important;
        }
    }
</style>

<section class="partner-section" id="partnersShowcase">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <!-- Left Side: Associated Institutes & Events -->
            <div class="col-12 col-lg-6">
                <div class="partner-panel">
                    <div class="partner-panel-head">
                        <h3 class="partner-panel-title"><i class="fas fa-university"></i> Associated Institutes &amp; Events</h3>
                    </div>
                    <div class="partner-marquee-shell" data-marquee-shell="institutes">
                        <div class="partner-marquee-stage">
                            <button type="button" class="partner-nav-btn prev" data-marquee-prev aria-label="Scroll associated institutes backward"><i class="fas fa-chevron-left"></i></button>
                            <div class="partner-marquee-viewport" id="institutesViewport" tabindex="0" aria-label="Associated institutes and events logos">
                                <div class="partner-marquee-track" id="institutesTrack">
                                    <?php foreach ($leftInstitutes as $item): ?>
                                        <div class="partner-logo-tile">
                                            <div class="partner-logo-img-wrap">
                                                <img src="<?php echo htmlspecialchars($item['src']); ?>" alt="<?php echo htmlspecialchars($item['title'] ?: 'Associated Institute Logo'); ?>" loading="lazy" decoding="async" draggable="false">
                                            </div>
                                            <?php if ($item['title'] !== ''): ?>
                                                <div class="partner-logo-name"><?php echo htmlspecialchars($item['title']); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <button type="button" class="partner-nav-btn next" data-marquee-next aria-label="Scroll associated institutes forward"><i class="fas fa-chevron-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Certified & Registered -->
            <div class="col-12 col-lg-6">
                <div class="partner-panel">
                    <div class="partner-panel-head">
                        <h3 class="partner-panel-title"><i class="fas fa-certificate"></i> Certified &amp; Registered</h3>
                    </div>
                    <div class="partner-marquee-shell" data-marquee-shell="certifications">
                        <div class="partner-marquee-stage">
                            <button type="button" class="partner-nav-btn prev" data-marquee-prev aria-label="Scroll certifications backward"><i class="fas fa-chevron-left"></i></button>
                            <div class="partner-marquee-viewport" id="certificationsViewport" tabindex="0" aria-label="Certified and registered logos">
                                <div class="partner-marquee-track" id="certificationsTrack">
                                    <?php if (!empty($rightCerts)): ?>
                                        <?php foreach ($rightCerts as $item): ?>
                                            <div class="partner-logo-tile">
                                                <div class="partner-logo-img-wrap">
                                                    <img src="<?php echo htmlspecialchars($item['src']); ?>" alt="<?php echo htmlspecialchars($item['title'] ?: 'Certification Logo'); ?>" loading="lazy" decoding="async" draggable="false">
                                                </div>
                                                <?php if ($item['title'] !== ''): ?>
                                                    <div class="partner-logo-name"><?php echo htmlspecialchars($item['title']); ?></div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <?php
                                        $defaultCertBadges = [
                                            ['icon' => 'fas fa-award', 'title' => 'ISO Certified'],
                                            ['icon' => 'fas fa-landmark', 'title' => 'MSME Registered'],
                                            ['icon' => 'fas fa-graduation-cap', 'title' => 'Activity Points'],
                                            ['icon' => 'fas fa-shield-alt', 'title' => 'Verified Certs'],
                                        ];
                                        foreach ($defaultCertBadges as $badge):
                                        ?>
                                            <div class="partner-logo-tile">
                                                <span class="partner-cert-fallback-icon"><i class="<?php echo $badge['icon']; ?>"></i></span>
                                                <div class="partner-logo-name"><?php echo htmlspecialchars($badge['title']); ?></div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <button type="button" class="partner-nav-btn next" data-marquee-next aria-label="Scroll certifications forward"><i class="fas fa-chevron-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function initPartnerStrip(shellSelector, viewportId, trackId, speedPxPerSec) {
        const shell = document.querySelector(shellSelector);
        const viewport = document.getElementById(viewportId);
        const track = document.getElementById(trackId);
        if (!shell || !viewport || !track || track.children.length === 0 || viewport.dataset.rtxMarqueeInit === '1') return;
        viewport.dataset.rtxMarqueeInit = '1';

        const origItems = Array.from(track.children);
        const minUnitWidth = Math.max((viewport.clientWidth || window.innerWidth) * 1.25, 760);
        let cloneGuard = 0;
        while (track.scrollWidth < minUnitWidth && cloneGuard++ < 12) {
            origItems.forEach(item => track.appendChild(item.cloneNode(true)));
        }
        const unitItems = Array.from(track.children);
        const unitCount = unitItems.length;
        for (let copy = 0; copy < 2; copy++) {
            unitItems.forEach(item => track.appendChild(item.cloneNode(true)));
        }

        function getLoopWidth() {
            const first = track.children[0];
            const secondUnit = track.children[unitCount];
            if (first && secondUnit) {
                const w = secondUnit.offsetLeft - first.offsetLeft;
                if (w > 0) return w;
            }
            return track.scrollWidth / 3;
        }

        function getItemStep() {
            const first = track.children[0];
            const second = track.children[1];
            if (first && second) {
                const s = second.offsetLeft - first.offsetLeft;
                if (s > 0) return s;
            }
            return 160;
        }

        let loopWidth = getLoopWidth();
        let virtualScrollLeft = loopWidth;
        viewport.scrollLeft = virtualScrollLeft;

        const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let isHoverPaused = false;
        let isDragging = false;
        let isTouchActive = false;
        let pointerActive = false;
        let dragStartX = 0;
        let dragStartScroll = 0;
        let manualCooldownUntil = 0;
        let stepAnim = null;
        let scrollSettleTimer = null;

        function wrapPosition() {
            if (loopWidth <= 0) return;
            if (virtualScrollLeft >= loopWidth * 2) {
                virtualScrollLeft -= loopWidth;
                viewport.scrollLeft = virtualScrollLeft;
            } else if (virtualScrollLeft < loopWidth * 0.45) {
                virtualScrollLeft += loopWidth;
                viewport.scrollLeft = virtualScrollLeft;
            }
        }

        function stepBy(direction) {
            loopWidth = getLoopWidth();
            if (loopWidth <= 0) return;
            let remaining = stepAnim ? (stepAnim.targetX - virtualScrollLeft) : 0;
            if (!stepAnim) virtualScrollLeft = viewport.scrollLeft;
            while (virtualScrollLeft >= loopWidth * 1.5) virtualScrollLeft -= loopWidth;
            while (virtualScrollLeft < loopWidth * 0.5) virtualScrollLeft += loopWidth;
            viewport.scrollLeft = virtualScrollLeft;
            const step = getItemStep();
            const clamped = Math.max(-step * 3, Math.min(step * 3, remaining));
            const maxSafe = Math.max(0, track.scrollWidth - viewport.clientWidth - 4);
            const targetX = Math.max(4, Math.min(maxSafe, virtualScrollLeft + clamped + direction * step));
            stepAnim = { startX: virtualScrollLeft, targetX, startTime: performance.now(), duration: 320 };
            manualCooldownUntil = performance.now() + 1600;
        }

        shell.querySelectorAll('[data-marquee-prev]').forEach(btn => btn.addEventListener('click', () => stepBy(-1)));
        shell.querySelectorAll('[data-marquee-next]').forEach(btn => btn.addEventListener('click', () => stepBy(1)));
        viewport.addEventListener('mouseenter', () => { isHoverPaused = true; });
        viewport.addEventListener('mouseleave', () => { isHoverPaused = false; });

        viewport.addEventListener('pointerdown', (e) => {
            if (e.pointerType !== 'mouse' || e.button !== 0) return;
            pointerActive = true;
            dragStartX = e.clientX;
            dragStartScroll = viewport.scrollLeft;
        });
        window.addEventListener('pointermove', (e) => {
            if (!pointerActive) return;
            const dx = e.clientX - dragStartX;
            if (!isDragging && Math.abs(dx) > 5) {
                isDragging = true;
                stepAnim = null;
                viewport.classList.add('is-dragging');
            }
            if (!isDragging) return;
            let nextX = dragStartScroll - dx;
            if (loopWidth > 0) {
                if (nextX < loopWidth * 0.35) { dragStartScroll += loopWidth; nextX += loopWidth; }
                else if (nextX > loopWidth * 1.65) { dragStartScroll -= loopWidth; nextX -= loopWidth; }
            }
            virtualScrollLeft = nextX;
            viewport.scrollLeft = nextX;
        });
        function endDrag() {
            if (!pointerActive) return;
            pointerActive = false;
            if (isDragging) {
                isDragging = false;
                viewport.classList.remove('is-dragging');
                manualCooldownUntil = performance.now() + 1600;
            }
        }
        window.addEventListener('pointerup', endDrag);
        window.addEventListener('pointercancel', endDrag);

        viewport.addEventListener('touchstart', () => { isTouchActive = true; stepAnim = null; clearTimeout(scrollSettleTimer); }, { passive: true });
        viewport.addEventListener('touchend', () => {
            isTouchActive = false;
            manualCooldownUntil = performance.now() + 1600;
            clearTimeout(scrollSettleTimer);
            scrollSettleTimer = setTimeout(() => { virtualScrollLeft = viewport.scrollLeft; wrapPosition(); }, 180);
        }, { passive: true });

        viewport.addEventListener('scroll', () => {
            if (isDragging || stepAnim) return;
            if (Math.abs(viewport.scrollLeft - virtualScrollLeft) > 1.5) {
                virtualScrollLeft = viewport.scrollLeft;
                if (!isTouchActive) {
                    clearTimeout(scrollSettleTimer);
                    scrollSettleTimer = setTimeout(wrapPosition, 120);
                }
            }
        }, { passive: true });

        window.addEventListener('resize', () => { loopWidth = getLoopWidth(); wrapPosition(); });

        let isVisibleInViewport = true;
        let rafId = null;
        let lastTs = performance.now();
        function tick(now) {
            rafId = null;
            if (!isVisibleInViewport || document.hidden) return;
            const dt = Math.min(0.05, (now - lastTs) / 1000);
            lastTs = now;
            if (stepAnim) {
                const t = Math.min(1, (now - stepAnim.startTime) / stepAnim.duration);
                const eased = 1 - Math.pow(1 - t, 3);
                virtualScrollLeft = stepAnim.startX + (stepAnim.targetX - stepAnim.startX) * eased;
                viewport.scrollLeft = virtualScrollLeft;
                if (t >= 1) { stepAnim = null; wrapPosition(); }
            } else if (!reducedMotion && !isHoverPaused && !isDragging && !isTouchActive && now >= manualCooldownUntil) {
                virtualScrollLeft += speedPxPerSec * dt;
                viewport.scrollLeft = virtualScrollLeft;
                wrapPosition();
            }
            rafId = requestAnimationFrame(tick);
        }
        function ensureRunning() {
            if (rafId === null && isVisibleInViewport && !document.hidden) {
                lastTs = performance.now();
                rafId = requestAnimationFrame(tick);
            }
        }
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                isVisibleInViewport = entries.some(entry => entry.isIntersecting);
                if (isVisibleInViewport) ensureRunning();
                else if (rafId !== null) { cancelAnimationFrame(rafId); rafId = null; }
            }, { rootMargin: '120px 0px' });
            io.observe(shell);
        }
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden && isVisibleInViewport) ensureRunning();
            else if (document.hidden && rafId !== null) { cancelAnimationFrame(rafId); rafId = null; }
        });
        ensureRunning();
    }

    initPartnerStrip('[data-marquee-shell="institutes"]', 'institutesViewport', 'institutesTrack', 38);
    initPartnerStrip('[data-marquee-shell="certifications"]', 'certificationsViewport', 'certificationsTrack', 38);
});
</script>
