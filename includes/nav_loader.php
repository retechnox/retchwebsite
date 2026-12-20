<!-- Instant Loading Animation Overlay on Navigation & Background Cache Pre-Warm -->
<style>
#rtxNavLoader {
    position: fixed;
    inset: 0;
    z-index: 99999;
    background: rgba(255, 255, 255, 0.94);
    backdrop-filter: blur(6px);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.14s ease;
}
#rtxNavLoader.active {
    opacity: 1;
    pointer-events: auto;
}
.rtx-loader-ring {
    width: 54px;
    height: 54px;
    border-radius: 50%;
    border: 4px solid #e0f2fe;
    border-top-color: #0ea5e9;
    border-right-color: #0284c7;
    animation: rtxSpin 0.72s linear infinite;
    margin-bottom: 14px;
}
.rtx-loader-bar-wrap {
    width: 210px;
    height: 5px;
    background: #e2e8f0;
    border-radius: 999px;
    overflow: hidden;
    margin-top: 10px;
}
.rtx-loader-bar {
    width: 45%;
    height: 100%;
    background: linear-gradient(90deg, #0ea5e9, #38bdf8, #0284c7);
    border-radius: 999px;
    animation: rtxSweep 1.05s ease-in-out infinite;
}
@keyframes rtxSpin { to { transform: rotate(360deg); } }
@keyframes rtxSweep {
    0% { transform: translateX(-110%); }
    100% { transform: translateX(240%); }
}
</style>
<div id="rtxNavLoader" aria-hidden="true">
    <div class="rtx-loader-ring"></div>
    <div id="rtxNavLoaderTitle" style="font-weight:700;color:#0c1d33;font-size:1rem;">Loading...</div>
    <div id="rtxNavLoaderSub" style="font-size:0.8rem;color:#64748b;margin-top:3px;">Preparing live schedules &amp; seats</div>
    <div class="rtx-loader-bar-wrap"><div class="rtx-loader-bar"></div></div>
</div>
<script>
(function () {
    const loader = document.getElementById('rtxNavLoader');
    const titleEl = document.getElementById('rtxNavLoaderTitle');
    const subEl = document.getElementById('rtxNavLoaderSub');
    const hideLoader = () => { if (loader) loader.classList.remove('active'); };
    window.addEventListener('pageshow', hideLoader);

    // Speculation Rules API (instant hover/tap prerender on Chromium desktop & Android Chrome)
    try {
        if (HTMLScriptElement.supports && HTMLScriptElement.supports('speculationrules')) {
            const spec = document.createElement('script');
            spec.type = 'speculationrules';
            spec.textContent = JSON.stringify({
                prerender: [{
                    where: {
                        and: [
                            { href_matches: '/*' },
                            { not: { href_matches: '/admin/*' } },
                            { not: { selector_matches: '[target="_blank"], [download]' } }
                        ]
                    },
                    eagerness: 'moderate'
                }],
                prefetch: [{
                    where: {
                        or: [
                            { href_matches: '/Tuition_RegisterNow*' },
                            { href_matches: '/RegisterNow*' },
                            { href_matches: '/tuition_register.php*' },
                            { href_matches: '/internship_register.php*' },
                            { href_matches: '/upcoming_events.php*' },
                            { href_matches: '/all_tut.php*' },
                            { href_matches: '/all_internship.php*' }
                        ]
                    },
                    eagerness: 'moderate'
                }]
            });
            document.head.appendChild(spec);
        }
    } catch (e) {}

    // Universal hover/touch/focus prefetch fallback for all browsers (Safari/iOS/Firefox/etc.)
    const prefetched = new Set();
    let prefetchCount = 0;
    function prefetchUrl(urlStr) {
        if (!urlStr || prefetchCount >= 12) return;
        try {
            const u = new URL(urlStr, window.location.href);
            if (u.origin !== window.location.origin) return;
            if (u.pathname === window.location.pathname && u.search === window.location.search) return;
            if (u.pathname.indexOf('/admin/') !== -1) return;
            const clean = u.href.split('#')[0];
            if (prefetched.has(clean)) return;
            prefetched.add(clean);
            prefetchCount++;
            const lk = document.createElement('link');
            lk.rel = 'prefetch';
            lk.as = 'document';
            lk.href = clean;
            document.head.appendChild(lk);
        } catch (err) {}
    }

    function maybePrefetchTarget(e) {
        const a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
        if (!a || a.target === '_blank' || a.classList.contains('disabled')) return;
        const href = a.getAttribute('href') || '';
        if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('javascript:')) return;
        prefetchUrl(href);
    }

    document.addEventListener('pointerenter', maybePrefetchTarget, true);
    document.addEventListener('touchstart', maybePrefetchTarget, { capture: true, passive: true });
    document.addEventListener('focusin', maybePrefetchTarget, true);

    // Warm key registration links during idle time when present on the page
    const warmVisibleRegLinks = () => {
        const regLinks = document.querySelectorAll('a[href*="Tuition_RegisterNow"], a[href*="RegisterNow"], a[href*="tuition_register.php"], a[href*="internship_register.php"]');
        let warmed = 0;
        for (let i = 0; i < regLinks.length && warmed < 3; i++) {
            const h = regLinks[i].getAttribute('href') || '';
            if (h && !regLinks[i].classList.contains('disabled')) {
                prefetchUrl(h);
                warmed++;
            }
        }
    };
    if ('requestIdleCallback' in window) {
        window.addEventListener('load', () => requestIdleCallback(warmVisibleRegLinks, { timeout: 1500 }), { once: true });
    } else {
        window.addEventListener('load', () => setTimeout(warmVisibleRegLinks, 600), { once: true });
    }

    document.addEventListener('click', function (e) {
        const a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
        if (!a || a.target === '_blank' || a.classList.contains('disabled')) return;
        const href = a.getAttribute('href') || '';
        if (!href || href.startsWith('#') || href.startsWith('http') || href.startsWith('mailto:') || href.startsWith('tel:')) return;

        if (href.indexOf('internship_register.php') !== -1 || href.indexOf('registerintern.php') !== -1 || href.indexOf('RegisterNow') !== -1 || href.indexOf('tuition_register.php') !== -1 || href.indexOf('tuition-register') !== -1) {
            if (titleEl) titleEl.textContent = (href.indexOf('tuition') !== -1 || href.indexOf('Tuition') !== -1) ? 'Opening Tuition Form...' : 'Opening Registration Form...';
            if (subEl) subEl.textContent = 'Preparing live seats & 3-step form';
            if (loader) loader.classList.add('active');
        } else if (href.indexOf('upcoming_events.php') !== -1 || href.indexOf('event-dec2026') !== -1 || href === 'events' || href.startsWith('events#') || href.startsWith('events?') || href.endsWith('/events')) {
            if (titleEl) titleEl.textContent = 'Opening Upcoming Events...';
            if (subEl) subEl.textContent = 'Loading event dates & live availability';
            if (loader) loader.classList.add('active');
        } else if (href.indexOf('all_internship.php') !== -1 || href.indexOf('all_work.php') !== -1 || href.indexOf('all_tut.php') !== -1 || href.indexOf('master.php') !== -1) {
            if (titleEl) titleEl.textContent = 'Loading Programs...';
            if (subEl) subEl.textContent = 'Fetching active tracks & schedules';
            if (loader) loader.classList.add('active');
        }
    }, true);
})();
</script>
