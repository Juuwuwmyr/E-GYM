@php
    // Pull ALL future booked dates from gymnasium_schedules (expanding 1-row date ranges)
    $bookedDates = \App\Support\DateRangeHelper::occupiedDatesMap(
        now()->toDateString(),
        now()->addMonths(6)->toDateString()
    );

    $minDate  = now()->addDays(3)->format('Y-m-d');
    $today    = now()->format('Y-m-d');
    $calYear  = (int) now()->format('Y');
    $calMonth = (int) now()->format('n');
@endphp

<style>
.submit-mbox { max-width: 860px; }
.submit-mob-tabs { display: none; border-bottom: 1px solid #E2E8F0; background: #F8FAFC; flex-shrink: 0; }
.submit-mob-tab {
    flex: 1; padding: .65rem .75rem; font-size: .78rem; font-weight: 600; color: #64748B;
    background: transparent; border: none; border-bottom: 2px solid transparent; cursor: pointer;
    display: flex; align-items: center; justify-content: center; gap: .4rem; font-family: 'Inter', sans-serif;
}
.submit-mob-tab.active { color: #0f2240; font-weight: 700; border-bottom-color: #C6922A; background: #fff; }
.submit-mob-badge {
    font-size: .62rem; font-weight: 700; padding: .1rem .4rem; border-radius: 999px;
    background: #FEF3C7; color: #92400E;
}
.submit-modal-grid {
    display: grid; grid-template-columns: 1fr 300px;
    flex: 1; min-height: 0; overflow: hidden;
}
.submit-form {
    display: flex; flex-direction: column; flex: 1; min-height: 0; overflow: hidden;
}
.submit-cal-pane {
    background: #F8FAFC; border-left: 1px solid #E2E8F0;
    display: flex; flex-direction: column; min-height: 0; overflow-y: auto;
}
.submit-row-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; margin-bottom: .875rem; }
.submit-row-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .75rem; margin-bottom: .875rem; }
.submit-cal-link {
    display: none; background: none; border: none; color: #C6922A; font-size: .72rem;
    font-weight: 700; cursor: pointer; padding: 0; font-family: 'Inter', sans-serif;
}
.cal-day-cell {
    text-align: center; font-size: .65rem; padding: .28rem .1rem;
    border-radius: 3px; outline-offset: -1px; transition: opacity .1s;
    user-select: none; -webkit-tap-highlight-color: transparent;
}
.submit-cal-mob-action { display: none; }

@media (max-width: 768px) {
    .submit-mbox { max-width: 96vw; height: 88vh; height: 88dvh; max-height: 88vh; max-height: 88dvh; }
    .submit-mob-tabs { display: flex; }
    .submit-modal-grid { display: flex; flex-direction: column; flex: 1; min-height: 0; overflow: hidden; }
    .submit-form { flex: 1; min-height: 0; height: 100%; }
    .submit-cal-pane { border-left: none; flex: 1; min-height: 0; }
    .submit-mob-hidden { display: none !important; }
    .submit-cal-link { display: inline-flex; align-items: center; gap: .25rem; }
    .submit-head-hint { display: none; }
    .cal-day-cell { font-size: .8rem; padding: .5rem .15rem; border-radius: .375rem; }
    .submit-cal-mob-action.show { display: flex; }
}
@media (max-width: 640px) {
    .submit-row-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .submit-date-col { grid-column: 1 / -1; }
}
@media (max-width: 540px) {
    .submit-mbox { max-width: 100%; height: 88vh; height: 88dvh; max-height: 88vh; max-height: 88dvh; }
    .submit-row-2 { grid-template-columns: 1fr; }
}
@media (max-width: 380px) {
    .submit-row-3 { grid-template-columns: 1fr; }
}
</style>

<div id="submitModal" class="mback hidden">
    <div class="mbox submit-mbox">

        {{-- Header --}}
        <div class="mhead">
            <div>
                <div style="font-size:.95rem;font-weight:800;color:#0f2240;">Submit Event Request</div>
                <div class="submit-head-hint" style="font-size:.75rem;color:#94A3B8;margin-top:.15rem;">Pick an available date on the right, then fill in your details.</div>
            </div>
            <button type="button" onclick="closeModal('submitModal')" style="background:none;border:none;cursor:pointer;color:#94A3B8;font-size:1.4rem;line-height:1;padding:.25rem;">&times;</button>
        </div>

        {{-- Mobile tab switcher --}}
        <div class="submit-mob-tabs">
            <button type="button" id="submitTabForm" class="submit-mob-tab active" onclick="switchSubmitTab('form')">
                Event Details
            </button>
            <button type="button" id="submitTabCal" class="submit-mob-tab" onclick="switchSubmitTab('calendar')">
                Availability Calendar
                <span id="submitCalBadge" class="submit-mob-badge hidden"></span>
            </button>
        </div>

        {{-- Two-column body (desktop) / tabbed (mobile) --}}
        <div class="submit-modal-grid">

            {{-- ── LEFT: Form ── --}}
            <form method="POST" action="{{ route('organizer.requests.store') }}" id="submitFormPane" class="submit-form">
                @csrf
                <div class="mbody" style="padding:1.25rem 1.5rem;overflow-y:auto;flex:1;min-height:0;">

                    <div style="margin-bottom:.875rem;">
                        <label class="fl">Event / Activity Name <span style="color:#EF4444;">*</span></label>
                        <input name="event_name" class="fi" required placeholder="e.g. Barangay Sports Assembly"/>
                    </div>

                    <div class="submit-row-2">
                        <div>
                            <label class="fl">Purpose / Type <span style="color:#EF4444;">*</span></label>
                            <select name="event_purpose" class="fi" required>
                                <option value="">Select purpose…</option>
                                <option>Sports Event</option>
                                <option>Civic/Community Event</option>
                                <option>Government Training</option>
                                <option>Academic Event</option>
                                <option>Cultural Program</option>
                                <option>Health Program</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="fl">Expected Attendees</label>
                            <input name="expected_attendees" type="number" min="1" class="fi" placeholder="e.g. 200"/>
                        </div>
                    </div>

                    <div class="submit-row-2">
                        <div class="submit-date-col">
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:.5rem;margin-bottom:.3rem;">
                                <label class="fl" style="margin-bottom:0;">Start Date <span style="color:#EF4444;">*</span></label>
                                <button type="button" class="submit-cal-link" onclick="switchSubmitTab('calendar')">
                                    Check Calendar &rarr;
                                </button>
                            </div>
                            <input id="modal_event_date" name="event_date" type="date"
                                   class="fi" required min="{{ $minDate }}"
                                   onchange="onModalDateChange(this.value)"/>
                        </div>
                        <div>
                            <label class="fl">End Date <span style="font-weight:400;color:#94A3B8;">(optional)</span></label>
                            <input id="modal_end_date" name="end_date" type="date"
                                   class="fi" min="{{ $minDate }}"
                                   onchange="checkModalRangeConflict()"/>
                        </div>
                    </div>

                    <div class="submit-row-2">
                        <div>
                            <label class="fl">Start Time <span style="color:#EF4444;">*</span></label>
                            <input name="start_time" type="time" class="fi" required value="{{ session('organizer_settings.default_start_time', '') }}"/>
                        </div>
                        <div>
                            <label class="fl">End Time <span style="color:#EF4444;">*</span></label>
                            <input name="end_time" type="time" class="fi" required value="{{ session('organizer_settings.default_end_time', '') }}"/>
                        </div>
                    </div>

                    {{-- Conflict notice --}}
                    <div id="conflictNotice"
                         style="display:none;margin-bottom:.875rem;background:#FEE2E2;border:1px solid #FECACA;border-radius:.5rem;padding:.65rem 1rem;font-size:.78rem;color:#991B1B;align-items:flex-start;gap:.5rem;">
                        <svg style="width:15px;height:15px;flex-shrink:0;margin-top:1px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                        </svg>
                        <div>
                            <strong>This date is already occupied.</strong>
                            <div id="conflictDetail" style="margin-top:.2rem;font-weight:400;"></div>
                        </div>
                    </div>

                    {{-- Available notice --}}
                    <div id="availableNotice"
                         style="display:none;margin-bottom:.875rem;background:#D1FAE5;border:1px solid #A7F3D0;border-radius:.5rem;padding:.65rem 1rem;font-size:.78rem;color:#065F46;align-items:center;gap:.5rem;">
                        <svg style="width:15px;height:15px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>This date is <strong>available</strong>. You can proceed with your request.</span>
                    </div>

                    <div style="margin-bottom:.875rem;">
                        <label class="fl">Description / Additional Notes</label>
                        <textarea name="event_description" class="fi" rows="3"
                                  placeholder="Setup requirements, equipment needed, special arrangements…"></textarea>
                    </div>

                    <div style="background:#FEF3C7;border:1px solid #FDE68A;border-radius:.5rem;padding:.65rem 1rem;font-size:.75rem;color:#92400E;display:flex;align-items:center;gap:.5rem;">
                        <svg style="width:14px;height:14px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                        </svg>
                        <span>Must be submitted at least <strong>3 days</strong> before the event. Subject to MGSO review.</span>
                    </div>

                </div>

                <div class="mfoot">
                    <button type="button" onclick="closeModal('submitModal')" class="btn btn-ghost btn-sm">Cancel</button>
                    <button type="submit" id="submitReqBtn" class="btn btn-gold btn-sm">
                        <svg style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                        </svg>
                        Submit Request
                    </button>
                </div>
            </form>

            {{-- ── RIGHT: Calendar ── --}}
            <div id="submitCalPane" class="submit-cal-pane submit-mob-hidden">

                {{-- Cal nav --}}
                <div style="display:flex;align-items:center;justify-content:space-between;padding:.75rem 1rem;border-bottom:1px solid #E2E8F0;position:sticky;top:0;background:#F8FAFC;z-index:1;">
                    <button type="button" onclick="calNav(-1)"
                            style="background:none;border:1px solid #E2E8F0;border-radius:.375rem;width:30px;height:30px;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#374151;">
                        <svg style="width:12px;height:12px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    </button>
                    <div>
                        <div id="calMonthLabel" style="font-size:.8rem;font-weight:800;color:#0f2240;text-align:center;"></div>
                        <div style="font-size:.62rem;color:#94A3B8;text-align:center;margin-top:.1rem;">Gymnasium Availability</div>
                    </div>
                    <button type="button" onclick="calNav(1)"
                            style="background:none;border:1px solid #E2E8F0;border-radius:.375rem;width:30px;height:30px;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#374151;">
                        <svg style="width:12px;height:12px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </button>
                </div>

                {{-- Legend --}}
                <div style="display:flex;gap:.6rem;padding:.5rem 1rem;border-bottom:1px solid #E2E8F0;flex-wrap:wrap;">
                    <span style="display:flex;align-items:center;gap:.3rem;font-size:.62rem;color:#374151;">
                        <span style="width:9px;height:9px;border-radius:2px;background:#D1FAE5;border:1px solid #6EE7B7;flex-shrink:0;"></span>Available
                    </span>
                    <span style="display:flex;align-items:center;gap:.3rem;font-size:.62rem;color:#374151;">
                        <span style="width:9px;height:9px;border-radius:2px;background:#FEE2E2;border:1px solid #FCA5A5;flex-shrink:0;"></span>Booked
                    </span>
                    <span style="display:flex;align-items:center;gap:.3rem;font-size:.62rem;color:#374151;">
                        <span style="width:9px;height:9px;border-radius:2px;background:#C6922A;flex-shrink:0;"></span>Selected
                    </span>
                </div>

                {{-- Calendar grid (rendered by JS) --}}
                <div id="calGrid" style="padding:.75rem .875rem;"></div>

                {{-- Mobile selection action banner --}}
                <div id="calMobAction" class="submit-cal-mob-action" style="margin:0 .875rem .75rem;padding:.65rem .875rem;border-radius:.5rem;align-items:center;justify-content:space-between;gap:.75rem;flex-wrap:wrap;">
                    <div id="calMobActionText" style="font-size:.78rem;font-weight:600;"></div>
                    <button type="button" class="btn btn-navy btn-xs" onclick="switchSubmitTab('form')">
                        Continue to Details &rarr;
                    </button>
                </div>

                {{-- Booked events list (rendered by JS) --}}
                <div id="calEventsList" style="padding:0 .875rem 1rem;"></div>

            </div>
        </div>
    </div>
</div>

<script>
// ── Data from PHP ──────────────────────────────────────────
var BOOKED = @json($bookedDates);       // { "2026-12-10": [{title,time}, ...], ... }
var MIN_DATE  = '{{ $minDate }}';
var TODAY     = '{{ $today }}';
var CAL_SELECTED = '';

// Current calendar state
var calYear  = {{ $calYear }};
var calMonth = {{ $calMonth }}; // 1-based

var MONTH_NAMES = ['January','February','March','April','May','June',
                   'July','August','September','October','November','December'];

function pad(n) { return String(n).padStart(2,'0'); }

function dateStr(y, m, d) {
    return y + '-' + pad(m) + '-' + pad(d);
}

function renderCalendar() {
    var label = document.getElementById('calMonthLabel');
    if (label) label.textContent = MONTH_NAMES[calMonth - 1] + ' ' + calYear;

    var grid = document.getElementById('calGrid');
    if (!grid) return;

    // Days in month & start day
    var firstDay = new Date(calYear, calMonth - 1, 1).getDay(); // 0=Sun
    var daysInMonth = new Date(calYear, calMonth, 0).getDate();

    var html = '<div style="display:grid;grid-template-columns:repeat(7,1fr);gap:2px;margin-bottom:.5rem;">';

    // Day headers
    ['S','M','T','W','T','F','S'].forEach(function(d) {
        html += '<div style="text-align:center;font-size:.6rem;font-weight:700;color:#94A3B8;padding:.2rem 0;">' + d + '</div>';
    });

    // Empty cells
    for (var i = 0; i < firstDay; i++) {
        html += '<div></div>';
    }

    // Day cells
    for (var day = 1; day <= daysInMonth; day++) {
        var ds      = dateStr(calYear, calMonth, day);
        var booked  = !!BOOKED[ds];
        var past    = ds < MIN_DATE;
        var isToday = ds === TODAY;
        var selThis = ds === CAL_SELECTED;

        var bg, color, border = 'none', cursor, fw = '500', outline = 'none';

        if (selThis) {
            bg = '#C6922A'; color = '#fff'; cursor = 'pointer'; fw = '800';
            outline = '2px solid #a97920';
        } else if (past) {
            bg = 'transparent'; color = '#CBD5E1'; cursor = 'not-allowed';
        } else if (booked) {
            bg = '#FEE2E2'; color = '#991B1B'; cursor = 'not-allowed';
        } else {
            bg = '#D1FAE5'; color = '#065F46'; cursor = 'pointer';
        }

        if (isToday && !selThis) outline = '2px solid #C6922A';

        var title = booked
            ? 'Unavailable (Booked): ' + Object.values(BOOKED[ds]).map(function(e){ return e.title; }).join(', ')
            : (past ? 'Past date' : 'Available — click to select');

        html += '<div'
            + ' class="cal-day-cell"'
            + ' title="' + title.replace(/"/g,"'") + '"'
            + ((!past && !booked) ? ' onclick="calPickDate(\'' + ds + '\')"' : '')
            + ' style="'
            + 'font-weight:' + fw + ';'
            + 'background:' + bg + ';color:' + color + ';'
            + 'cursor:' + cursor + ';outline:' + outline + ';'
            + '">' + day + '</div>';
    }

    html += '</div>';
    grid.innerHTML = html;

    renderEventsList();
}

function renderEventsList() {
    var el = document.getElementById('calEventsList');
    if (!el) return;

    // Show booked events for this month
    var html = '';
    var hasEvents = false;

    for (var ds in BOOKED) {
        var y = parseInt(ds.split('-')[0]);
        var m = parseInt(ds.split('-')[1]);
        if (y === calYear && m === calMonth) {
            hasEvents = true;
            var d = new Date(ds + 'T00:00:00');
            var label = d.toLocaleDateString('en-PH', {month:'short', day:'numeric', weekday:'short'});
            html += '<div style="margin-bottom:.35rem;padding:.4rem .6rem;background:#fff;border:1px solid #E2E8F0;border-radius:.375rem;cursor:default;">';
            html += '<div style="font-size:.68rem;font-weight:700;color:#374151;">' + label + '</div>';
            BOOKED[ds].forEach(function(ev) {
                html += '<div style="font-size:.63rem;color:#EF4444;margin-top:.1rem;">• ' + ev.title + ' <span style="color:#94A3B8;">(' + ev.time + ')</span></div>';
            });
            html += '</div>';
        }
    }

    if (hasEvents) {
        el.innerHTML = '<div style="font-size:.7rem;font-weight:700;color:#0f2240;margin-bottom:.4rem;padding-top:.25rem;border-top:1px solid #E2E8F0;">Booked This Month</div>' + html;
    } else {
        el.innerHTML = '<div style="font-size:.72rem;color:#94A3B8;text-align:center;padding:.5rem 0;border-top:1px solid #E2E8F0;">No bookings this month ✓</div>';
    }
}

function calNav(dir) {
    calMonth += dir;
    if (calMonth > 12) { calMonth = 1; calYear++; }
    if (calMonth < 1)  { calMonth = 12; calYear--; }
    renderCalendar();
}

function switchSubmitTab(tab) {
    var formPane = document.getElementById('submitFormPane');
    var calPane  = document.getElementById('submitCalPane');
    var tabForm  = document.getElementById('submitTabForm');
    var tabCal   = document.getElementById('submitTabCal');
    if (!formPane || !calPane) return;

    var isCal = tab === 'calendar';
    formPane.classList.toggle('submit-mob-hidden', isCal);
    calPane.classList.toggle('submit-mob-hidden', !isCal);
    tabForm && tabForm.classList.toggle('active', !isCal);
    tabCal  && tabCal.classList.toggle('active', isCal);
}

function updateCalMobAction(ds) {
    var box   = document.getElementById('calMobAction');
    var text  = document.getElementById('calMobActionText');
    var badge = document.getElementById('submitCalBadge');
    if (!ds) return;

    var d = new Date(ds + 'T00:00:00');
    var shortLabel = d.toLocaleDateString('en-PH', { month: 'short', day: 'numeric' });
    if (badge) {
        badge.textContent = shortLabel;
        badge.classList.remove('hidden');
    }
    if (!box || !text) return;

    if (BOOKED[ds]) {
        box.style.background = '#FEE2E2';
        box.style.border = '1px solid #FECACA';
        box.style.color = '#991B1B';
        text.textContent = shortLabel + ' has existing bookings';
    } else {
        box.style.background = '#D1FAE5';
        box.style.border = '1px solid #A7F3D0';
        box.style.color = '#065F46';
        text.textContent = shortLabel + ' is available';
    }
    box.classList.add('show');
}

window.calPickDate = function(ds) {
    if (ds < MIN_DATE || BOOKED[ds]) return;
    CAL_SELECTED = ds;

    var endEl = document.getElementById('modal_end_date');
    if (endEl) {
        endEl.value = '';
        endEl.min = ds;
    }

    // Fill the date input
    var input = document.getElementById('modal_event_date');
    if (input) {
        input.value = ds;
        onModalDateChange(ds);
    }

    renderCalendar();
};

window.onModalDateChange = function(ds) {
    if (!ds) return;

    CAL_SELECTED = ds;

    var endEl = document.getElementById('modal_end_date');
    if (endEl) {
        endEl.min = ds;
        if (endEl.value && endEl.value < ds) {
            endEl.value = ds;
        }
    }

    // Sync calendar to that month
    var parts = ds.split('-');
    calYear  = parseInt(parts[0], 10);
    calMonth = parseInt(parts[1], 10);
    renderCalendar();
    updateCalMobAction(ds);
    checkModalRangeConflict();
};

window.checkModalRangeConflict = function() {
    var startEl = document.getElementById('modal_event_date');
    var endEl   = document.getElementById('modal_end_date');
    var ds      = startEl ? startEl.value : '';
    if (!ds) return;

    var endDs = (endEl && endEl.value && endEl.value >= ds) ? endEl.value : ds;
    var conflict  = document.getElementById('conflictNotice');
    var available = document.getElementById('availableNotice');
    var detail    = document.getElementById('conflictDetail');

    var p1 = ds.split('-').map(Number);
    var p2 = endDs.split('-').map(Number);
    var curMs  = Date.UTC(p1[0], p1[1] - 1, p1[2]);
    var lastMs = Date.UTC(p2[0], p2[1] - 1, p2[2]);
    var hits   = [];
    var guard  = 0;
    while (curMs <= lastMs && guard < 180) {
        var dObj = new Date(curMs);
        var key = dObj.getUTCFullYear() + '-' + String(dObj.getUTCMonth() + 1).padStart(2, '0') + '-' + String(dObj.getUTCDate()).padStart(2, '0');
        if (BOOKED[key]) {
            BOOKED[key].forEach(function(e) {
                hits.push((endDs !== ds ? key + ': ' : '') + e.title + ' (' + e.time + ')');
            });
        }
        curMs += 86400000;
        guard++;
    }

    var submitBtn = document.getElementById('submitReqBtn');
    if (hits.length > 0) {
        if (detail) detail.textContent = 'Existing schedule: ' + hits.join('; ') + ' — Please pick an available date.';
        conflict.style.display  = 'flex';
        available.style.display = 'none';
        if (submitBtn) { submitBtn.disabled = true; submitBtn.style.opacity = '.5'; submitBtn.style.cursor = 'not-allowed'; }
    } else {
        conflict.style.display  = 'none';
        available.style.display = 'flex';
        if (submitBtn) { submitBtn.disabled = false; submitBtn.style.opacity = ''; submitBtn.style.cursor = ''; }
    }
};

// Init calendar on page load & after live sync swaps
renderCalendar();
if (!window._submitModalPatched) {
    window._submitModalPatched = true;
    var _origOpen = window.openModal;
    window.openModal = function(id, tab) {
        _origOpen && _origOpen(id);
        if (id === 'submitModal') {
            renderCalendar();
            switchSubmitTab(tab === 'calendar' ? 'calendar' : 'form');
        }
    };
}

window.openSubmitWithPrefill = function(data) {
    data = data || {};
    var form = document.getElementById('submitFormPane');
    if (form) {
        var setVal = function(name, val) {
            var el = form.querySelector('[name="' + name + '"]');
            if (el && val !== undefined && val !== null) el.value = val;
        };
        setVal('end_date', data.end_date !== undefined ? data.end_date : '');
        if (data.event_name !== undefined)         setVal('event_name', data.event_name);
        if (data.event_purpose !== undefined)      setVal('event_purpose', data.event_purpose);
        if (data.expected_attendees !== undefined) setVal('expected_attendees', data.expected_attendees);
        if (data.start_time !== undefined)         setVal('start_time', data.start_time);
        if (data.end_time !== undefined)           setVal('end_time', data.end_time);
        if (data.event_description !== undefined)  setVal('event_description', data.event_description);
        if (data.event_date !== undefined) {
            setVal('event_date', data.event_date);
            onModalDateChange(data.event_date);
        }
    }
    openModal('submitModal', 'form');
};
</script>
