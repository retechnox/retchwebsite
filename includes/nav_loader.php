<!-- Instant Loading Animation Overlay on Navigation & Background Form Pre-Warm -->
<style>
#rtxNavLoader {
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(6px);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.16s ease;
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
    animation: rtxSpin 0.75s linear infinite;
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
    animation: rtxSweep 1.1s ease-in-out infinite;
}
@keyframes rtxSpin { to { transform: rotate(360deg); } }
@keyframes rtxSweep {
    0% { transform: translateX(-110%); }
    100% { transform: translateX(240%); }
}
</style>
<div id="rtxNavLoader" aria-hidden="true">
    <div class="rtx-loader-ring"></div>
    <div id="rtxNavLoaderTitle" style="font-weight:700;color:#0c1d33;font-size:1rem;">Opening Registration Form...</div>
    <div style="font-size:0.8rem;color:#64748b;margin-top:3px;">Preparing live seats &amp; schedule</div>
    <div class="rtx-loader-bar-wrap"><div class="rtx-loader-bar"></div></div>
</div>
<script>
(function () {
    const loader = document.getElementById('rtxNavLoader');
    const hideLoader = () => { if (loader) loader.classList.remove('active'); };
    window.addEventListener('pageshow', hideLoader);

    document.addEventListener('click', function (e) {
        const a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
        if (!a) return;
        const href = a.getAttribute('href') || '';
        if (href.indexOf('internship_register.php') !== -1 && a.target !== '_blank' && !a.classList.contains('disabled')) {
            if (loader) loader.classList.add('active');
        }
    });

    // Silently warm server cache after page settles so clicking Register Now opens fast
    window.addEventListener('load', function () {
        setTimeout(function () {
            fetch('internship_register.php?warm=1', { priority: 'low', credentials: 'same-origin' }).catch(function () {});
        }, 350);
    });
})();
</script>
