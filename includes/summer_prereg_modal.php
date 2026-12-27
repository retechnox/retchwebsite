<?php
require_once __DIR__ . '/summer_prereg_system.php';
$rtxSummerTopics = rtxSummerPreRegGetTopics();
?>
<style>
.rtx-spr-overlay {
    position: fixed;
    inset: 0;
    z-index: 1250;
    background: rgba(5, 10, 20, 0.72);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 14px;
}
.rtx-spr-overlay.is-open {
    display: flex;
    animation: rtxSprFade 0.22s ease;
}
@keyframes rtxSprFade {
    from { opacity: 0; }
    to { opacity: 1; }
}
.rtx-spr-dialog {
    position: relative;
    width: 100%;
    max-width: 720px;
    max-height: 92vh;
    overflow-y: auto;
    background:
        radial-gradient(circle at 8% 8%, rgba(56, 189, 248, 0.16) 0%, transparent 42%),
        radial-gradient(circle at 92% 92%, rgba(14, 165, 233, 0.14) 0%, transparent 44%),
        #ffffff !important;
    color: #0c1d33 !important;
    border: 1.5px solid rgba(56, 189, 248, 0.5);
    border-radius: 22px;
    padding: 26px 24px 22px;
    box-shadow: 0 28px 64px rgba(5, 10, 20, 0.45);
}
.rtx-spr-close {
    position: absolute;
    top: 14px;
    right: 14px;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 1px solid rgba(12, 29, 51, 0.14);
    background: #f8fafc;
    color: #0c1d33;
    font-size: 1.25rem;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
}
.rtx-spr-close:hover {
    background: #0c1d33;
    color: #ffffff;
}
.rtx-spr-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #e0f2fe;
    color: #0369a1;
    border: 1px solid rgba(14, 165, 233, 0.35);
    border-radius: 999px;
    padding: 4px 12px;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.4px;
    text-transform: uppercase;
    margin-bottom: 8px;
}
.rtx-spr-title {
    font-size: 1.32rem;
    font-weight: 800;
    color: #050a14 !important;
    margin: 0 38px 4px 0;
    line-height: 1.25;
}
.rtx-spr-sub {
    font-size: 0.83rem;
    color: #475569 !important;
    margin-bottom: 14px;
}
.rtx-spr-label {
    display: block;
    font-size: 0.79rem;
    font-weight: 700;
    color: #0c1d33 !important;
    margin-bottom: 5px;
}
.rtx-spr-input {
    width: 100%;
    border: 1.5px solid #cbd5e1;
    background: #f8fafc !important;
    color: #050a14 !important;
    border-radius: 11px;
    padding: 9px 12px;
    font-size: 0.88rem;
    outline: none;
    transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
}
.rtx-spr-input:focus {
    border-color: #0ea5e9;
    background: #ffffff !important;
    box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.16);
}
.rtx-spr-topics-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 7px;
    max-height: 185px;
    overflow-y: auto;
    padding: 8px;
    border: 1.5px solid #dbe7f3;
    border-radius: 13px;
    background: #f8fafc;
}
.rtx-spr-topic-chip {
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1.5px solid #dbe7f3;
    background: #ffffff;
    color: #0c1d33;
    border-radius: 10px;
    padding: 7px 10px;
    font-size: 0.79rem;
    font-weight: 600;
    cursor: pointer;
    user-select: none;
    transition: all 0.16s ease;
}
.rtx-spr-topic-chip:hover {
    border-color: #38bdf8;
    background: #f0f9ff;
}
.rtx-spr-topic-chip input {
    display: none;
}
.rtx-spr-topic-box {
    width: 17px;
    height: 17px;
    border-radius: 5px;
    border: 1.8px solid #94a3b8;
    background: #ffffff;
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.65rem;
    flex-shrink: 0;
    transition: all 0.15s ease;
}
.rtx-spr-topic-chip.is-checked {
    border-color: #0284c7;
    background: #e0f2fe;
    color: #0c1d33;
    box-shadow: 0 3px 10px rgba(14, 165, 233, 0.14);
}
.rtx-spr-topic-chip.is-checked .rtx-spr-topic-box {
    border-color: #0284c7;
    background: #0284c7;
}
.rtx-spr-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.rtx-spr-pill {
    border: 1.5px solid #cbd5e1;
    background: #f8fafc;
    color: #0c1d33;
    border-radius: 10px;
    padding: 8px 14px;
    font-size: 0.82rem;
    font-weight: 600;
    cursor: pointer;
    user-select: none;
    transition: all 0.16s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.rtx-spr-pill:hover {
    border-color: #38bdf8;
    background: #f0f9ff;
}
.rtx-spr-pill.is-active {
    border-color: #0284c7;
    background: linear-gradient(135deg, #0c1d33 0%, #0284c7 100%);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(14, 165, 233, 0.25);
}
.rtx-spr-mode-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}
.rtx-spr-mode-card {
    border: 1.5px solid #cbd5e1;
    background: #f8fafc;
    color: #0c1d33;
    border-radius: 12px;
    padding: 10px 13px;
    cursor: pointer;
    transition: all 0.16s ease;
}
.rtx-spr-mode-card:hover {
    border-color: #38bdf8;
    background: #f0f9ff;
}
.rtx-spr-mode-card.is-active {
    border-color: #0284c7;
    background: #e0f2fe;
    box-shadow: 0 4px 12px rgba(14, 165, 233, 0.18);
}
.rtx-spr-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 16px;
    padding-top: 12px;
    border-top: 1px solid #e2e8f0;
}
.rtx-spr-btn-cancel {
    border: 1.5px solid #cbd5e1;
    background: #f8fafc;
    color: #334155;
    border-radius: 11px;
    padding: 10px 20px;
    font-size: 0.88rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.18s ease;
}
.rtx-spr-btn-cancel:hover {
    background: #e2e8f0;
}
.rtx-spr-btn-submit {
    border: none;
    background: linear-gradient(135deg, #0c1d33 0%, #0ea5e9 100%);
    color: #ffffff;
    border-radius: 11px;
    padding: 10px 24px;
    font-size: 0.9rem;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(14, 165, 233, 0.28);
    transition: transform 0.16s ease, box-shadow 0.16s ease;
}
.rtx-spr-btn-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 10px 24px rgba(14, 165, 233, 0.36);
}
.rtx-spr-btn-submit:disabled {
    opacity: 0.7;
    cursor: wait;
}
.rtx-spr-err {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #b91c1c;
    border-radius: 10px;
    padding: 9px 12px;
    font-size: 0.82rem;
    font-weight: 600;
    margin-bottom: 12px;
}
.rtx-spr-launcher {
    position: fixed;
    left: 18px;
    bottom: 22px;
    z-index: 980;
    border: 1.5px solid rgba(56, 189, 248, 0.55);
    background: linear-gradient(135deg, #0c1d33 0%, #0284c7 100%);
    color: #ffffff;
    border-radius: 999px;
    padding: 9px 15px;
    font-size: 0.79rem;
    font-weight: 700;
    display: none;
    align-items: center;
    gap: 7px;
    box-shadow: 0 10px 26px rgba(12, 29, 51, 0.28);
    cursor: pointer;
    transition: transform 0.2s ease;
}
.rtx-spr-launcher:hover {
    transform: translateY(-2px);
}
.rtx-spr-launcher.is-visible {
    display: inline-flex;
}
@media (max-width: 600px) {
    .rtx-spr-dialog {
        padding: 16px 13px 14px;
        border-radius: 16px;
    }
    .rtx-spr-badge {
        font-size: 0.64rem;
        padding: 3px 9px;
        margin-bottom: 5px;
    }
    .rtx-spr-title {
        font-size: 1.04rem;
    }
    .rtx-spr-sub {
        font-size: 0.75rem;
        margin-bottom: 10px;
    }
    .rtx-spr-topics-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 6px;
        max-height: 150px;
        padding: 6px;
    }
    .rtx-spr-topic-chip {
        font-size: 0.72rem;
        padding: 6px 7px;
        gap: 6px;
    }
    .rtx-spr-mode-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 7px;
    }
    .rtx-spr-pill {
        padding: 6px 10px;
        font-size: 0.76rem;
    }
    .rtx-spr-actions {
        flex-direction: column-reverse;
        gap: 7px;
        margin-top: 12px;
    }
    .rtx-spr-btn-cancel,
    .rtx-spr-btn-submit {
        width: 100%;
        padding: 9px 14px;
        font-size: 0.84rem;
    }
    .rtx-spr-launcher {
        left: 12px;
        bottom: 18px;
        padding: 8px 12px;
        font-size: 0.74rem;
    }
}
</style>

<button type="button" id="rtxSprLauncher" class="rtx-spr-launcher" onclick="openSummerPreRegModal(true)">
    <span class="live-dot" style="margin-right:2px;"></span> Summer Internship 2027 Pre-Reg
</button>

<div id="rtxSummerPreRegModal" class="rtx-spr-overlay" role="dialog" aria-modal="true" aria-labelledby="rtxSprHeading">
    <div class="rtx-spr-dialog">
        <button type="button" class="rtx-spr-close" onclick="closeSummerPreRegModal()" aria-label="Close Pre-Registration">&times;</button>

        <div id="rtxSprFormView">
            <div class="rtx-spr-badge">
                <i class="fas fa-sun"></i> SUMMER INTERNSHIP 2027 &bull; APRIL, MAY, JUNE &amp; JULY
            </div>
            <h2 id="rtxSprHeading" class="rtx-spr-title">Summer Internship 2027 Pre-Registration</h2>
            <p class="rtx-spr-sub">Upcoming Batches: <strong>April, May, June &amp; July 2027</strong> &mdash; pre-register now to lock priority seats, topic preferences &amp; group discounts, or click Cancel to browse first.</p>

            <div id="sprErrorBox" class="rtx-spr-err d-none"></div>

            <form id="sprForm" onsubmit="submitSummerPreReg(event)">
                <div class="row g-2 mb-2">
                    <div class="col-md-6">
                        <label class="rtx-spr-label" for="sprName">Full Name <span class="text-danger">*</span></label>
                        <input type="text" id="sprName" class="rtx-spr-input" placeholder="Enter your full name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="rtx-spr-label" for="sprContact">Contact / WhatsApp Number <span class="text-danger">*</span></label>
                        <input type="tel" id="sprContact" class="rtx-spr-input" placeholder="e.g., XXXXXXXXXX" required>
                    </div>
                    <div class="col-12">
                        <label class="rtx-spr-label" for="sprCollege">College Name <span class="text-danger">*</span></label>
                        <input type="text" id="sprCollege" class="rtx-spr-input" placeholder="Enter your college name" required>
                    </div>
                </div>

                <div class="mb-2">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="rtx-spr-label mb-0">Select Topic(s) — Multiple Choice <span class="text-danger">*</span></label>
                        <span id="sprTopicCount" class="badge bg-primary-subtle text-primary border border-primary-subtle">0 selected</span>
                    </div>
                    <div id="sprTopicsWrap" class="rtx-spr-topics-grid">
                        <?php foreach ($rtxSummerTopics as $idx => $topicTitle): ?>
                            <label class="rtx-spr-topic-chip" onclick="toggleSprTopicChip(this, event)">
                                <input type="checkbox" name="spr_topics[]" value="<?php echo htmlspecialchars($topicTitle); ?>">
                                <span class="rtx-spr-topic-box"><i class="fas fa-check"></i></span>
                                <span class="text-truncate" title="<?php echo htmlspecialchars($topicTitle); ?>"><?php echo htmlspecialchars($topicTitle); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="rtx-spr-label">Number of Friends / Single <span class="text-danger">*</span></label>
                    <div id="sprGroupWrap" class="rtx-spr-pills">
                        <?php foreach (['1' => '1 (Single)', '2 to 5' => '2 to 5', '6 to 10' => '6 to 10', '11 to 20' => '11 to 20', '20+' => '20+'] as $gVal => $gLbl): ?>
                            <button type="button" class="rtx-spr-pill" data-group="<?php echo htmlspecialchars($gVal); ?>" onclick="selectSprGroup(this)">
                                <?php echo htmlspecialchars($gLbl); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="rtx-spr-label">Preferred Mode <span class="text-danger">*</span></label>
                    <div id="sprModeWrap" class="rtx-spr-mode-grid">
                        <div class="rtx-spr-mode-card" data-mode="Online" onclick="selectSprMode('Online')">
                            <div class="fw-bold small"><i class="fas fa-laptop text-info me-1"></i> Online</div>
                            <div class="text-secondary" style="font-size:0.74rem;">Fully Online (Live Google Meet + Recording)</div>
                        </div>
                        <div class="rtx-spr-mode-card" data-mode="Offline" onclick="selectSprMode('Offline')">
                            <div class="fw-bold small"><i class="fas fa-map-marker-alt text-info me-1"></i> Offline</div>
                            <div class="text-secondary" style="font-size:0.74rem;">Kochi, Kozhikode or Thiruvananthapuram</div>
                        </div>
                    </div>
                </div>

                <div id="sprLocationWrap" class="mb-1 d-none">
                    <label class="rtx-spr-label" id="sprLocationLabel">Preferred Center / Type <span class="text-danger">*</span></label>
                    <div id="sprOnlineCityPill" class="rtx-spr-pills d-none">
                        <button type="button" class="rtx-spr-pill is-active" data-loc="Fully Online">
                            <i class="fas fa-check-circle"></i> Fully Online
                        </button>
                    </div>
                    <div id="sprOfflineCityPills" class="rtx-spr-pills d-none">
                        <?php foreach (['Kochi', 'Kozhikode', 'Thiruvananthapuram'] as $city): ?>
                            <button type="button" class="rtx-spr-pill" data-loc="<?php echo htmlspecialchars($city); ?>" onclick="selectSprCity(this)">
                                <i class="fas fa-map-pin"></i> <?php echo htmlspecialchars($city); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="rtx-spr-actions" style="justify-content:space-between;align-items:center;flex-wrap:wrap;">
                    <a href="summer-internship-2027" class="small fw-semibold text-decoration-none" style="color:#0284c7;">
                        <i class="fas fa-arrow-circle-right me-1"></i> Full 2027 Details &amp; Campus Ambassador / BDE
                    </a>
                    <div class="d-flex gap-2">
                        <button type="button" class="rtx-spr-btn-cancel" onclick="closeSummerPreRegModal()">Cancel</button>
                        <button type="submit" id="sprSubmitBtn" class="rtx-spr-btn-submit">
                            <i class="fas fa-paper-plane me-1"></i> Submit Pre-Registration
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div id="rtxSprSuccessView" class="d-none text-center py-3">
            <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center" style="width:62px;height:62px;border-radius:50%;background:#dcfce7;color:#15803d;font-size:1.75rem;">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3 class="fw-bold mb-1" style="color:#050a14;">Summer Internship 2027 Pre-Registration Saved!</h3>
            <p class="small text-secondary mb-3">Thank you! Our team will reach out with <strong>April, May, June &amp; July 2027</strong> batch schedules and priority seats.</p>
            <div class="p-3 rounded-3 text-start mb-3" style="background:#f8fafc;border:1px solid #dbe7f3;font-size:0.84rem;" id="rtxSprSuccessDetails"></div>
            <button type="button" class="rtx-spr-btn-submit" onclick="closeSummerPreRegModal()">Done</button>
        </div>
    </div>
</div>

<script>
(function () {
    const sprState = {
        groupSize: '',
        mode: '',
        locationChoice: '',
    };

    function getModalEl() { return document.getElementById('rtxSummerPreRegModal'); }
    function getLauncherEl() { return document.getElementById('rtxSprLauncher'); }

    window.openSummerPreRegModal = function () {
        const modal = getModalEl();
        if (!modal) return;
        const formView = document.getElementById('rtxSprFormView');
        const successView = document.getElementById('rtxSprSuccessView');
        if (formView) formView.classList.remove('d-none');
        if (successView) successView.classList.add('d-none');
        modal.classList.add('is-open');
        const launcher = getLauncherEl();
        if (launcher) launcher.classList.remove('is-visible');
    };

    window.closeSummerPreRegModal = function () {
        const modal = getModalEl();
        if (modal) modal.classList.remove('is-open');
        const launcher = getLauncherEl();
        if (launcher) launcher.classList.add('is-visible');
    };

    window.toggleSprTopicChip = function (labelEl, ev) {
        if (ev) ev.preventDefault();
        const cb = labelEl.querySelector('input[type="checkbox"]');
        if (!cb) return;
        cb.checked = !cb.checked;
        labelEl.classList.toggle('is-checked', cb.checked);
        const count = document.querySelectorAll('#sprTopicsWrap input[type="checkbox"]:checked').length;
        const badge = document.getElementById('sprTopicCount');
        if (badge) badge.textContent = count + ' selected';
    };

    window.selectSprGroup = function (btn) {
        document.querySelectorAll('#sprGroupWrap .rtx-spr-pill').forEach(b => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        sprState.groupSize = btn.getAttribute('data-group') || '';
    };

    window.selectSprMode = function (mode) {
        sprState.mode = mode;
        document.querySelectorAll('#sprModeWrap .rtx-spr-mode-card').forEach(c => {
            c.classList.toggle('is-active', c.getAttribute('data-mode') === mode);
        });
        const locWrap = document.getElementById('sprLocationWrap');
        const onPill = document.getElementById('sprOnlineCityPill');
        const offPills = document.getElementById('sprOfflineCityPills');
        const locLbl = document.getElementById('sprLocationLabel');
        if (locWrap) locWrap.classList.remove('d-none');

        if (mode === 'Online') {
            sprState.locationChoice = 'Fully Online';
            if (locLbl) locLbl.innerHTML = 'Online Type <span class="text-danger">*</span>';
            if (onPill) onPill.classList.remove('d-none');
            if (offPills) offPills.classList.add('d-none');
            document.querySelectorAll('#sprOfflineCityPills .rtx-spr-pill').forEach(b => b.classList.remove('is-active'));
        } else {
            sprState.locationChoice = '';
            if (locLbl) locLbl.innerHTML = 'Select Offline Center <span class="text-danger">*</span>';
            if (onPill) onPill.classList.add('d-none');
            if (offPills) offPills.classList.remove('d-none');
            document.querySelectorAll('#sprOfflineCityPills .rtx-spr-pill').forEach(b => b.classList.remove('is-active'));
        }
    };

    window.selectSprCity = function (btn) {
        document.querySelectorAll('#sprOfflineCityPills .rtx-spr-pill').forEach(b => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        sprState.locationChoice = btn.getAttribute('data-loc') || '';
    };

    function showSprError(msg) {
        const box = document.getElementById('sprErrorBox');
        if (!box) return;
        if (!msg) {
            box.classList.add('d-none');
            box.textContent = '';
            return;
        }
        box.textContent = msg;
        box.classList.remove('d-none');
        box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    window.submitSummerPreReg = async function (e) {
        e.preventDefault();
        showSprError('');

        const name = document.getElementById('sprName').value.trim();
        const college = document.getElementById('sprCollege').value.trim();
        const contact = document.getElementById('sprContact').value.trim();
        const topics = Array.from(document.querySelectorAll('#sprTopicsWrap input[type="checkbox"]:checked')).map(el => el.value);

        if (!name) { showSprError('Please enter your Full Name.'); return; }
        if (!college) { showSprError('Please enter your College Name.'); return; }
        if (!contact || contact.replace(/\D+/g, '').length < 7) { showSprError('Please enter a valid Contact Number.'); return; }
        if (topics.length === 0) { showSprError('Please select at least one Internship Topic.'); return; }
        if (!sprState.groupSize) { showSprError('Please select Number of Friends / Single (1, 2 to 5, 6 to 10, 11 to 20, or 20+).'); return; }
        if (!sprState.mode) { showSprError('Please select Online or Offline mode.'); return; }
        if (sprState.mode === 'Offline' && !sprState.locationChoice) { showSprError('Please choose Offline center: Kochi, Kozhikode, or Thiruvananthapuram.'); return; }

        const btn = document.getElementById('sprSubmitBtn');
        const oldHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Submitting...';

        try {
            const res = await fetch('summer_prereg_submit.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    name,
                    college,
                    contact_number: contact,
                    topics,
                    group_size: sprState.groupSize,
                    mode: sprState.mode,
                    location_choice: sprState.mode === 'Online' ? 'Fully Online' : sprState.locationChoice,
                }),
            });
            const data = await res.json();
            if (!res.ok || !data.ok) {
                throw new Error(data.error || 'Submission failed.');
            }

            document.getElementById('rtxSprFormView').classList.add('d-none');
            document.getElementById('rtxSprSuccessView').classList.remove('d-none');
            document.getElementById('rtxSprSuccessDetails').innerHTML =
                '<div><strong>Ref ID:</strong> <code>' + (data.prereg_id || '') + '</code></div>' +
                '<div><strong>Name:</strong> ' + name.replace(/</g, '&lt;') + '</div>' +
                '<div><strong>Topics:</strong> ' + (data.topics_text || topics.join(', ')).replace(/</g, '&lt;') + '</div>' +
                '<div><strong>Friends / Group:</strong> ' + (data.group_size || sprState.groupSize) + '</div>' +
                '<div><strong>Mode &amp; Location:</strong> ' + (data.mode || sprState.mode) + ' &mdash; ' + (data.location_choice || '') + '</div>';
        } catch (err) {
            showSprError(err && err.message ? err.message : 'Unable to submit right now. Please try again.');
        } finally {
            btn.disabled = false;
            btn.innerHTML = oldHtml;
        }
    };

    // Close when clicking dark backdrop or pressing Escape
    const overlay = getModalEl();
    if (overlay) {
        overlay.addEventListener('click', function (ev) {
            if (ev.target === overlay) closeSummerPreRegModal();
        });
    }
    document.addEventListener('keydown', function (ev) {
        if (ev.key === 'Escape' && overlay && overlay.classList.contains('is-open')) {
            closeSummerPreRegModal();
        }
    });

    // Auto-open on every homepage visit (fresh load or back/forward navigation)
    window.addEventListener('DOMContentLoaded', function () {
        setTimeout(function () {
            openSummerPreRegModal();
        }, 450);
    });
    window.addEventListener('pageshow', function (ev) {
        if (ev.persisted) {
            openSummerPreRegModal();
        }
    });
})();
</script>
