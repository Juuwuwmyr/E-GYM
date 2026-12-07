@php
    $pwaRole = $pwaRole ?? 'guest';
    $pwaUserId = $pwaRole === 'admin'
        ? (session('admin_id') ?? '')
        : ($pwaRole === 'organizer' ? (session('organizer_id') ?? '') : '');
    $vapidPublicKey = \App\Support\WebPushService::publicKey() ?? '';
    $subscribeUrl = $pwaRole === 'admin'
        ? route('admin.push.subscribe')
        : ($pwaRole === 'organizer' ? route('organizer.push.subscribe') : '');
    $unsubscribeUrl = $pwaRole === 'admin'
        ? route('admin.push.unsubscribe')
        : ($pwaRole === 'organizer' ? route('organizer.push.unsubscribe') : '');
    $testPushUrl = $pwaRole === 'admin'
        ? route('admin.push.test')
        : ($pwaRole === 'organizer' ? route('organizer.push.test') : '');
@endphp

<style>
#pwaFloatingBar {
    position: fixed;
    left: 50%;
    transform: translateX(-50%);
    bottom: calc(env(safe-area-inset-bottom, 0px) + 74px);
    z-index: 230;
    width: min(94vw, 420px);
    background: #0f2240;
    color: #fff;
    border: 1px solid rgba(198, 146, 42, 0.55);
    border-radius: 0.9rem;
    padding: 0.7rem 0.85rem;
    box-shadow: 0 14px 36px rgba(15, 23, 42, 0.34);
    display: none;
    align-items: center;
    justify-content: space-between;
    gap: 0.65rem;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}
@media (min-width: 769px) {
    #pwaFloatingBar {
        bottom: 1.15rem;
        left: auto;
        right: 1.15rem;
        transform: none;
    }
}
#pwaIosInstallModal {
    position: fixed;
    inset: 0;
    z-index: 260;
    background: rgba(15, 23, 42, 0.58);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}
#pwaIosInstallModal.show {
    display: flex;
}
.pwa-ios-card {
    background: #fff;
    color: #0f172a;
    border-radius: 1.15rem;
    width: 100%;
    max-width: 360px;
    padding: 1.25rem;
    box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28);
    border: 1px solid #E2E8F0;
}
html[data-theme="dark"] .pwa-ios-card {
    background: #212121;
    color: #F5F5F5;
    border-color: #343434;
}
.pwa-nav-install-btn {
    display: none;
    align-items: center;
    gap: 0.38rem;
    padding: 0.42rem 0.72rem;
    border-radius: 0.6rem;
    background: rgba(198, 146, 42, 0.2);
    border: 1px solid rgba(251, 191, 36, 0.55);
    color: #FDE68A;
    font-size: 0.75rem;
    font-weight: 700;
    font-family: inherit;
    cursor: pointer;
    white-space: nowrap;
    transition: background 0.15s, transform 0.15s;
}
.pwa-nav-install-btn:hover {
    background: rgba(198, 146, 42, 0.32);
    color: #fff;
}
@media (max-width: 640px) {
    .pwa-nav-install-btn {
        padding: 0.4rem 0.52rem;
    }
    .pwa-nav-install-btn .pwa-install-lbl {
        display: none;
    }
}
html[data-theme="dark"] .pwa-notif-controls {
    background: #1B1B1B !important;
    border-top-color: #2E2E2E !important;
}
html[data-theme="dark"] .pwa-notif-controls [data-pwa-install-row] {
    border-top-color: #333 !important;
}
html[data-theme="dark"] .pwa-notif-controls [data-pwa-disable-push] {
    border-color: #3B3B3B !important;
    color: #A3A3A3 !important;
}
</style>

<div id="pwaIosInstallModal" role="dialog" aria-modal="true" aria-labelledby="pwaIosTitle">
    <div class="pwa-ios-card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.75rem;">
            <div style="display:flex;align-items:center;gap:.55rem;">
                <img src="{{ asset('images/icons/icon-192.png') }}" alt="" style="width:32px;height:32px;border-radius:.5rem;"/>
                <div>
                    <h3 id="pwaIosTitle" style="font-size:.92rem;font-weight:800;line-height:1.2;">Install MGSO-GymSched</h3>
                    <p style="font-size:.7rem;color:#64748B;">iPhone / iPad Safari Guide</p>
                </div>
            </div>
            <button type="button" id="pwaIosCloseBtn" style="background:transparent;border:none;font-size:1.25rem;line-height:1;color:#94A3B8;cursor:pointer;">&times;</button>
        </div>
        <ol style="padding-left:1.15rem;font-size:.8rem;line-height:1.65;color:inherit;margin-bottom:1rem;">
            <li>Tap the <strong>Share</strong> icon in Safari's toolbar.</li>
            <li>Scroll down and tap <strong>Add to Home Screen</strong>.</li>
            <li>Tap <strong>Add</strong>, then open the app icon from your Home Screen.</li>
        </ol>
        <button type="button" id="pwaIosOkBtn" style="width:100%;background:#0f2240;color:#fff;border:none;border-radius:.65rem;padding:.6rem;font-size:.8rem;font-weight:700;cursor:pointer;">Got it</button>
    </div>
</div>

@if($pwaRole !== 'guest')
<div id="pwaFloatingBar" role="region" aria-label="App Alerts Prompt">
    <div style="display:flex;align-items:center;gap:.6rem;min-width:0;flex:1;">
        <img src="{{ asset('images/icons/icon-192.png') }}" alt="" style="width:34px;height:34px;border-radius:.55rem;flex-shrink:0;border:1px solid rgba(198,146,42,.65);"/>
        <div style="min-width:0;">
            <p id="pwaBannerTitle" style="font-size:.78rem;font-weight:700;color:#fff;line-height:1.25;">Enable Mobile Alerts</p>
            <p id="pwaBannerSub" style="font-size:.68rem;color:rgba(255,255,255,.78);line-height:1.3;margin-top:.1rem;">Receive gymnasium request updates on your phone.</p>
        </div>
    </div>
    <div style="display:flex;align-items:center;gap:.35rem;flex-shrink:0;">
        <button type="button" id="pwaBannerActionBtn" style="background:#C6922A;color:#fff;border:none;border-radius:.55rem;padding:.4rem .72rem;font-size:.72rem;font-weight:700;cursor:pointer;white-space:nowrap;">Enable</button>
        <button type="button" id="pwaBannerCloseBtn" aria-label="Dismiss" style="background:rgba(255,255,255,.12);color:#fff;border:none;border-radius:.55rem;padding:.35rem .52rem;font-size:.8rem;font-weight:700;cursor:pointer;line-height:1;">&times;</button>
    </div>
</div>
@endif

<script>
(function () {
    if (window.__mgsoPwaInitialized) return;
    window.__mgsoPwaInitialized = true;

    var PWA_ROLE = @json($pwaRole);
    var PWA_USER_ID = @json((string) $pwaUserId);
    var VAPID_PUBLIC = @json($vapidPublicKey);
    var SUBSCRIBE_URL = @json($subscribeUrl);
    var UNSUBSCRIBE_URL = @json($unsubscribeUrl);
    var TEST_URL = @json($testPushUrl);
    var SW_URL = @json(asset('sw.js'));
    var deferredInstallPrompt = null;
    var swReg = null;

    var ua = navigator.userAgent || '';
    var isIos = /iPad|iPhone|iPod/.test(ua) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);

    function isAppInstalledMode() {
        var standaloneMatch = false;
        if (window.matchMedia) {
            standaloneMatch = window.matchMedia('(display-mode: standalone)').matches
                || window.matchMedia('(display-mode: minimal-ui)').matches
                || window.matchMedia('(display-mode: window-controls-overlay)').matches;
        }
        return standaloneMatch
            || window.navigator.standalone === true
            || (document.referrer && document.referrer.indexOf('android-app://') === 0);
    }

    function canOfferInstall() {
        if (isAppInstalledMode()) return false;
        if (deferredInstallPrompt) return true;
        if (isIos) return true;
        return false;
    }

    function syncInstallTriggers() {
        var show = canOfferInstall();
        document.querySelectorAll('[data-pwa-install-trigger]').forEach(function (el) {
            if (show) {
                el.style.display = el.getAttribute('data-pwa-display') || 'inline-flex';
                el.classList.remove('hidden');
            } else {
                el.style.display = 'none';
            }
        });
        document.querySelectorAll('[data-pwa-install-row]').forEach(function (row) {
            row.style.display = show ? 'flex' : 'none';
        });
    }

    function notifyUser(msg, isError) {
        if (PWA_ROLE === 'admin' && typeof window.showAdminLiveToast === 'function') {
            window.showAdminLiveToast(msg, isError ? 'err' : 'ok');
            return;
        }
        if (PWA_ROLE === 'organizer' && typeof window.showOrgLiveToast === 'function') {
            window.showOrgLiveToast(msg, isError ? 'err' : 'ok');
            return;
        }
        if (isError) {
            console.warn('[PWA]', msg);
        } else {
            console.info('[PWA]', msg);
        }
    }

    function urlBase64ToUint8Array(base64String) {
        var padding = '='.repeat((4 - base64String.length % 4) % 4);
        var base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
        var rawData = window.atob(base64);
        var outputArray = new Uint8Array(rawData.length);
        for (var i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }
        return outputArray;
    }

    function csrfToken() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    function postJson(url, payload) {
        return fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(payload || {})
        }).then(function (res) {
            return res.json().catch(function () { return {}; }).then(function (data) {
                return { ok: res.ok, status: res.status, data: data };
            });
        });
    }

    function syncControlUi(sub) {
        syncInstallTriggers();

        var hasPush = ('Notification' in window) && ('serviceWorker' in navigator) && ('PushManager' in window);
        var perm = ('Notification' in window) ? Notification.permission : 'unsupported';
        var standalone = isAppInstalledMode();

        document.querySelectorAll('[data-pwa-controls]').forEach(function (box) {
            var statusEl = box.querySelector('[data-pwa-push-status]');
            var enableBtn = box.querySelector('[data-pwa-enable-push]');
            var testBtn = box.querySelector('[data-pwa-test-push]');
            var disableBtn = box.querySelector('[data-pwa-disable-push]');
            var iosHint = box.querySelector('[data-pwa-ios-hint]');

            if (iosHint) {
                iosHint.style.display = (isIos && !standalone) ? 'block' : 'none';
            }

            if (!hasPush) {
                if (statusEl) statusEl.textContent = (isIos && !standalone) ? 'Install to Home Screen for Alerts' : 'Push unsupported on this browser';
                if (enableBtn) enableBtn.style.display = 'none';
                if (testBtn) testBtn.style.display = 'none';
                if (disableBtn) disableBtn.style.display = 'none';
                return;
            }

            if (!VAPID_PUBLIC) {
                if (!('Notification' in window)) {
                    if (statusEl) statusEl.textContent = 'Notifications unsupported';
                    if (enableBtn) enableBtn.style.display = 'none';
                    if (testBtn) testBtn.style.display = 'none';
                    if (disableBtn) disableBtn.style.display = 'none';
                    return;
                }
                if (perm === 'denied') {
                    if (statusEl) { statusEl.textContent = 'Alerts blocked in browser settings'; statusEl.style.color = '#DC2626'; }
                    if (enableBtn) enableBtn.style.display = 'none';
                    if (testBtn) testBtn.style.display = 'none';
                    if (disableBtn) disableBtn.style.display = 'none';
                } else if (perm === 'granted') {
                    if (statusEl) { statusEl.textContent = 'Phone Alerts: Active (Live)'; statusEl.style.color = '#059669'; }
                    if (enableBtn) enableBtn.style.display = 'none';
                    if (testBtn) testBtn.style.display = 'inline-block';
                    if (disableBtn) disableBtn.style.display = 'none';
                } else {
                    if (statusEl) { statusEl.textContent = 'Phone Alerts: Off'; statusEl.style.color = '#64748B'; }
                    if (enableBtn) enableBtn.style.display = 'inline-block';
                    if (testBtn) testBtn.style.display = 'none';
                    if (disableBtn) disableBtn.style.display = 'none';
                }
                return;
            }

            if (perm === 'denied') {
                if (statusEl) { statusEl.textContent = 'Alerts blocked in browser settings'; statusEl.style.color = '#DC2626'; }
                if (enableBtn) enableBtn.style.display = 'none';
                if (testBtn) testBtn.style.display = 'none';
                if (disableBtn) disableBtn.style.display = 'none';
                return;
            }

            if (sub && perm === 'granted') {
                if (statusEl) { statusEl.textContent = 'Phone Alerts: Active'; statusEl.style.color = '#059669'; }
                if (enableBtn) enableBtn.style.display = 'none';
                if (testBtn) testBtn.style.display = 'inline-block';
                if (disableBtn) disableBtn.style.display = 'inline-block';
            } else {
                if (statusEl) { statusEl.textContent = 'Phone Alerts: Off'; statusEl.style.color = '#64748B'; }
                if (enableBtn) enableBtn.style.display = 'inline-block';
                if (testBtn) testBtn.style.display = 'none';
                if (disableBtn) disableBtn.style.display = 'none';
            }
        });

        updateFloatingPrompt(sub, perm);
    }

    function updateFloatingPrompt(sub, perm) {
        var bar = document.getElementById('pwaFloatingBar');
        if (!bar) return;

        var dismissed = false;
        try { dismissed = sessionStorage.getItem('mgso_pwa_dismissed') === '1'; } catch (e) {}
        if (dismissed) {
            bar.style.display = 'none';
            return;
        }

        var standalone = isAppInstalledMode();
        var titleEl = document.getElementById('pwaBannerTitle');
        var subEl = document.getElementById('pwaBannerSub');
        var actBtn = document.getElementById('pwaBannerActionBtn');

        if (isIos && !standalone && !sub) {
            titleEl.textContent = 'Add App for Phone Alerts';
            subEl.textContent = 'Tap Safari Share -> Add to Home Screen, then enable alerts.';
            actBtn.textContent = 'How';
            actBtn.style.display = 'inline-block';
            actBtn.dataset.mode = 'install';
            bar.style.display = 'flex';
            return;
        }

        if (('Notification' in window) && perm === 'default' && !sub) {
            titleEl.textContent = 'Turn On Phone Notifications';
            subEl.textContent = VAPID_PUBLIC
                ? 'Get instant alerts even when the browser is closed.'
                : 'Get real-time alert notifications on this device.';
            actBtn.textContent = 'Enable';
            actBtn.style.display = 'inline-block';
            actBtn.dataset.mode = 'push';
            bar.style.display = 'flex';
            return;
        }

        if (deferredInstallPrompt && !standalone) {
            titleEl.textContent = 'Install MGSO-GymSched App';
            subEl.textContent = 'Add to your home screen for quick mobile access.';
            actBtn.textContent = 'Install';
            actBtn.style.display = 'inline-block';
            actBtn.dataset.mode = 'install';
            bar.style.display = 'flex';
            return;
        }

        bar.style.display = 'none';
    }

    function showLocalNotification(title, body, url, tag) {
        if (!('Notification' in window) || Notification.permission !== 'granted') return;
        if (tag) {
            try {
                var dedupeKey = 'mgso_notified_' + PWA_ROLE + '_' + tag;
                if (sessionStorage.getItem(dedupeKey) === '1') return;
                sessionStorage.setItem(dedupeKey, '1');
            } catch (e) {}
        }

        var opts = {
            body: body || 'You have a new gymnasium schedule update.',
            icon: @json(asset('images/icons/icon-192.png')),
            badge: @json(asset('images/icons/icon-192.png')),
            tag: tag || ('mgso-live-' + Date.now()),
            renotify: true,
            vibrate: [200, 90, 200],
            data: { url: url || (PWA_ROLE === 'admin' ? '/admin/requests' : '/portal/requests') }
        };

        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.ready.then(function (reg) {
                if (reg && reg.showNotification) {
                    return reg.showNotification(title || 'MGSO-GymSched', opts);
                }
            }).catch(function () {});
            return;
        }

        try {
            new Notification(title || 'MGSO-GymSched', opts);
        } catch (e) {}
    }

    function subscribePush() {
        if (!('Notification' in window)) {
            notifyUser('Notifications are not supported in this browser.', true);
            return Promise.resolve();
        }

        return Notification.requestPermission().then(function (permission) {
            if (permission !== 'granted') {
                syncControlUi(null);
                notifyUser('Notification permission was not granted.', true);
                return null;
            }
            if (!VAPID_PUBLIC || !('serviceWorker' in navigator) || !('PushManager' in window)) {
                syncControlUi(null);
                notifyUser('Browser alerts enabled! (Run php artisan pwa:vapid-keys on EC2 for closed-browser push.)');
                return null;
            }
            return navigator.serviceWorker.ready.then(function (reg) {
                swReg = reg;
                return reg.pushManager.getSubscription().then(function (existing) {
                    if (existing) return existing;
                    return reg.pushManager.subscribe({
                        userVisibleOnly: true,
                        applicationServerKey: urlBase64ToUint8Array(VAPID_PUBLIC)
                    });
                });
            }).then(function (subscription) {
                if (!subscription) return null;
                var json = subscription.toJSON();
                var payload = {
                    endpoint: subscription.endpoint,
                    keys: json.keys || {},
                    contentEncoding: (PushManager.supportedContentEncodings && PushManager.supportedContentEncodings[0]) || 'aes128gcm'
                };
                return postJson(SUBSCRIBE_URL, payload).then(function (res) {
                    syncControlUi(res.ok ? subscription : null);
                    notifyUser((res.data && res.data.message) || (res.ok ? 'Phone notifications enabled!' : 'Could not save push subscription.'), !res.ok);
                    return subscription;
                });
            });
        }).catch(function (err) {
            notifyUser('Could not enable notifications: ' + ((err && err.message) || 'HTTPS required'), true);
        });
    }

    function unsubscribePush() {
        if (!('serviceWorker' in navigator)) return;
        navigator.serviceWorker.ready.then(function (reg) {
            return reg.pushManager.getSubscription();
        }).then(function (sub) {
            if (!sub) {
                syncControlUi(null);
                return;
            }
            var endpoint = sub.endpoint;
            return sub.unsubscribe().then(function () {
                return postJson(UNSUBSCRIBE_URL, { endpoint: endpoint });
            }).then(function () {
                syncControlUi(null);
                notifyUser('Phone notifications turned off on this device.');
            });
        }).catch(function () {});
    }

    function sendTestPush() {
        if (!VAPID_PUBLIC) {
            showLocalNotification(
                'MGSO-GymSched Test Alert',
                'Live notifications are working for your ' + PWA_ROLE + ' account!',
                PWA_ROLE === 'admin' ? '/admin/requests' : '/portal/requests',
                'mgso-local-test-' + Date.now()
            );
            notifyUser('Live test alert sent!');
            return;
        }
        if (!TEST_URL) return;
        postJson(TEST_URL, {}).then(function (res) {
            notifyUser((res.data && res.data.message) || (res.ok ? 'Test sent!' : 'Failed to send test alert.'), !res.ok);
        }).catch(function () {
            notifyUser('Failed to send test alert.', true);
        });
    }

    function openIosModal() {
        var modal = document.getElementById('pwaIosInstallModal');
        if (modal) modal.classList.add('show');
    }

    function closeIosModal() {
        var modal = document.getElementById('pwaIosInstallModal');
        if (modal) modal.classList.remove('show');
    }

    function triggerInstallPrompt() {
        if (isAppInstalledMode()) {
            syncInstallTriggers();
            return;
        }
        if (deferredInstallPrompt) {
            deferredInstallPrompt.prompt();
            deferredInstallPrompt.userChoice.then(function (choice) {
                if (choice && choice.outcome === 'accepted') {
                    deferredInstallPrompt = null;
                }
                refreshPushState();
            }).catch(function () {});
            return;
        }
        if (isIos) {
            openIosModal();
        }
    }

    function refreshPushState() {
        syncInstallTriggers();
        if (PWA_ROLE === 'guest' || !('serviceWorker' in navigator)) {
            if (PWA_ROLE !== 'guest') syncControlUi(null);
            return;
        }
        navigator.serviceWorker.ready.then(function (reg) {
            swReg = reg;
            if (!reg.pushManager) {
                syncControlUi(null);
                return;
            }
            return reg.pushManager.getSubscription().then(function (sub) {
                syncControlUi(sub);
                if (sub && SUBSCRIBE_URL && Notification.permission === 'granted') {
                    var syncKey = 'mgso_push_synced_' + PWA_ROLE + '_' + PWA_USER_ID;
                    var lastSync = 0;
                    try { lastSync = parseInt(sessionStorage.getItem(syncKey) || '0', 10); } catch (e) {}
                    if (Date.now() - lastSync > 3600000) {
                        var json = sub.toJSON();
                        postJson(SUBSCRIBE_URL, {
                            endpoint: sub.endpoint,
                            keys: json.keys || {},
                            contentEncoding: (PushManager.supportedContentEncodings && PushManager.supportedContentEncodings[0]) || 'aes128gcm'
                        }).then(function (r) {
                            if (r.ok) {
                                try { sessionStorage.setItem(syncKey, String(Date.now())); } catch (e) {}
                            }
                        }).catch(function () {});
                    }
                }
            });
        }).catch(function () {
            syncControlUi(null);
        });
    }

    document.addEventListener('DOMContentLoaded', syncInstallTriggers);

    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register(SW_URL, { scope: '/' }).then(function (reg) {
                swReg = reg;
                refreshPushState();
            }).catch(function () {
                if (PWA_ROLE !== 'guest') syncControlUi(null);
                else syncInstallTriggers();
            });
        });
    } else if (PWA_ROLE !== 'guest') {
        document.addEventListener('DOMContentLoaded', function () { syncControlUi(null); });
    }

    window.addEventListener('beforeinstallprompt', function (e) {
        e.preventDefault();
        deferredInstallPrompt = e;
        refreshPushState();
    });

    window.addEventListener('appinstalled', function () {
        deferredInstallPrompt = null;
        refreshPushState();
    });

    if (window.matchMedia) {
        try {
            window.matchMedia('(display-mode: standalone)').addEventListener('change', syncInstallTriggers);
        } catch (e) {}
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('[data-pwa-enable-push]')) {
            subscribePush();
        } else if (e.target.closest('[data-pwa-disable-push]')) {
            unsubscribePush();
        } else if (e.target.closest('[data-pwa-test-push]')) {
            sendTestPush();
        } else if (e.target.closest('[data-pwa-install-btn], [data-pwa-install-trigger]')) {
            triggerInstallPrompt();
        } else if (e.target && e.target.id === 'pwaBannerActionBtn') {
            if (e.target.dataset.mode === 'install') triggerInstallPrompt();
            else subscribePush();
        } else if (e.target && e.target.id === 'pwaBannerCloseBtn') {
            try { sessionStorage.setItem('mgso_pwa_dismissed', '1'); } catch (ex) {}
            var bar = document.getElementById('pwaFloatingBar');
            if (bar) bar.style.display = 'none';
        } else if (e.target && (e.target.id === 'pwaIosCloseBtn' || e.target.id === 'pwaIosOkBtn' || e.target.id === 'pwaIosInstallModal')) {
            closeIosModal();
        }
    });

    window.mgsoPwaPush = {
        subscribe: subscribePush,
        unsubscribe: unsubscribePush,
        test: sendTestPush,
        install: triggerInstallPrompt,
        refresh: refreshPushState,
        showLocalNotification: showLocalNotification
    };
})();
</script>
