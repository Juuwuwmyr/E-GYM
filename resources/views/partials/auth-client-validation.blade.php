<style>
.auth-field-error {
    display: none;
    margin-top: 0.35rem;
    font-size: 0.72rem;
    font-weight: 600;
    color: #DC2626;
    line-height: 1.35;
}
.auth-field-error.is-visible {
    display: block;
}
.auth-input-invalid {
    border-color: #EF4444 !important;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.12) !important;
}
.auth-pwd-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.auth-pwd-wrap input {
    padding-right: 2.5rem !important;
}
.auth-eye-btn {
    position: absolute;
    right: 0.7rem;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    padding: 0.2rem;
    cursor: pointer;
    color: #94A3B8;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    line-height: 0;
    transition: color 0.15s;
}
.auth-eye-btn:hover {
    color: #475569;
}
.auth-pwd-rules {
    display: flex;
    flex-wrap: wrap;
    gap: 0.35rem;
    margin-top: 0.45rem;
}
.auth-rule-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.67rem;
    font-weight: 600;
    padding: 0.18rem 0.48rem;
    border-radius: 999px;
    background: #F1F5F9;
    color: #64748B;
    border: 1px solid #E2E8F0;
    transition: all 0.15s;
}
.auth-rule-chip.is-met {
    background: #ECFDF5;
    color: #047857;
    border-color: #A7F3D0;
}
.auth-match-hint {
    margin-top: 0.35rem;
    font-size: 0.7rem;
    font-weight: 600;
    display: none;
}
.auth-match-hint.is-match {
    display: block;
    color: #047857;
}
.auth-match-hint.is-mismatch {
    display: block;
    color: #DC2626;
}
html[data-theme="dark"] .auth-field-error {
    color: #F87171;
}
html[data-theme="dark"] .auth-eye-btn:hover {
    color: #E2E8F0;
}
html[data-theme="dark"] .auth-rule-chip {
    background: #262626;
    color: #9CA3AF;
    border-color: #3A3A3A;
}
html[data-theme="dark"] .auth-rule-chip.is-met {
    background: rgba(16, 185, 129, 0.14);
    color: #34D399;
    border-color: rgba(16, 185, 129, 0.35);
}
html[data-theme="dark"] .auth-match-hint.is-match {
    color: #34D399;
}
html[data-theme="dark"] .auth-match-hint.is-mismatch {
    color: #F87171;
}
</style>

<script>
(function () {
    if (window.__mgsoAuthValidationInit) return;
    window.__mgsoAuthValidationInit = true;

    var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    var NAME_RE = /^[\p{L}\s'.-]+$/u;
    var PHONE_RE = /^[0-9+\-\s()]{7,20}$/;

    function setFieldError(form, name, msg) {
        var errEl = form.querySelector('[data-error-for="' + name + '"]');
        var input = form.querySelector('[name="' + name + '"]');
        var targetBox = input ? (input.closest('.inp-wrap') || input) : null;

        if (msg) {
            if (errEl) {
                errEl.textContent = msg;
                errEl.classList.add('is-visible');
            }
            if (targetBox && input && input.type !== 'checkbox') {
                targetBox.classList.add('auth-input-invalid');
            }
            return false;
        }

        if (errEl) {
            errEl.textContent = '';
            errEl.classList.remove('is-visible');
        }
        if (targetBox) {
            targetBox.classList.remove('auth-input-invalid');
        }
        return true;
    }

    function validateField(form, name, mode) {
        var input = form.querySelector('[name="' + name + '"]');
        if (!input) return '';

        var val = (input.value || '');
        var trimmed = val.trim();

        if (name === 'email') {
            if (!trimmed) return 'Please enter your email address.';
            if (trimmed.length > 255) return 'Email address must not exceed 255 characters.';
            if (!EMAIL_RE.test(trimmed)) return 'Please enter a valid email address.';
            return '';
        }

        if (name === 'password') {
            if (!val) return 'Please enter your password.';
            if (val.length > 255) return 'Password must not exceed 255 characters.';
            if (mode === 'register') {
                if (/\s/.test(val)) return 'Password cannot contain spaces.';
                if (val.length < 8) return 'Password must be at least 8 characters.';
                if (!/[A-Z]/.test(val)) return 'Password must include at least one uppercase letter.';
                if (!/[a-z]/.test(val)) return 'Password must include at least one lowercase letter.';
                if (!/[0-9]/.test(val)) return 'Password must include at least one number.';
            }
            return '';
        }

        if (mode !== 'register') return '';

        if (name === 'first_name') {
            if (!trimmed) return 'Please enter your first name.';
            if (trimmed.length < 2) return 'First name must be at least 2 characters.';
            if (trimmed.length > 100) return 'First name must not exceed 100 characters.';
            if (!NAME_RE.test(trimmed)) return 'First name may only contain letters, spaces, hyphens, or periods.';
            return '';
        }

        if (name === 'last_name') {
            if (!trimmed) return 'Please enter your last name.';
            if (trimmed.length < 2) return 'Last name must be at least 2 characters.';
            if (trimmed.length > 100) return 'Last name must not exceed 100 characters.';
            if (!NAME_RE.test(trimmed)) return 'Last name may only contain letters, spaces, hyphens, or periods.';
            return '';
        }

        if (name === 'phone') {
            if (!trimmed) return '';
            if (trimmed.length > 30) return 'Contact number must not exceed 30 characters.';
            if (!PHONE_RE.test(trimmed)) return 'Please enter a valid contact number (7 to 20 digits).';
            return '';
        }

        if (name === 'organization') {
            if (!trimmed) return 'Please enter your organization or office.';
            if (trimmed.length < 2) return 'Organization name must be at least 2 characters.';
            if (trimmed.length > 255) return 'Organization name must not exceed 255 characters.';
            return '';
        }

        if (name === 'position') {
            if (trimmed.length > 120) return 'Position must not exceed 120 characters.';
            return '';
        }

        if (name === 'password_confirmation') {
            var pwd = (form.querySelector('[name="password"]') || {}).value || '';
            if (!val) return 'Please confirm your password.';
            if (val !== pwd) return 'Passwords do not match. Please try again.';
            return '';
        }

        if (name === 'terms') {
            if (!input.checked) return 'Please agree to the scheduling verification terms to continue.';
            return '';
        }

        return '';
    }

    function updatePasswordLiveIndicators(form) {
        var pwdInput = form.querySelector('[name="password"]');
        var confirmInput = form.querySelector('[name="password_confirmation"]');
        if (!pwdInput) return;

        var val = pwdInput.value || '';
        var rulesBox = form.querySelector('[data-pwd-rules]');
        if (rulesBox) {
            var checks = {
                len: val.length >= 8 && !/\s/.test(val),
                upper: /[A-Z]/.test(val),
                lower: /[a-z]/.test(val),
                num: /[0-9]/.test(val)
            };
            Object.keys(checks).forEach(function (k) {
                var chip = rulesBox.querySelector('[data-rule="' + k + '"]');
                if (chip) chip.classList.toggle('is-met', checks[k]);
            });
        }

        var matchHint = form.querySelector('[data-pwd-match]');
        if (matchHint && confirmInput) {
            var cval = confirmInput.value || '';
            if (!cval) {
                matchHint.textContent = '';
                matchHint.className = 'auth-match-hint';
            } else if (cval === val) {
                matchHint.textContent = 'Passwords match';
                matchHint.className = 'auth-match-hint is-match';
            } else {
                matchHint.textContent = 'Passwords do not match';
                matchHint.className = 'auth-match-hint is-mismatch';
            }
        }
    }

    function resetSubmitButton(form) {
        var btn = form.querySelector('[data-auth-submit]');
        if (!btn) return;
        btn.disabled = false;
        btn.style.opacity = '';
        btn.style.cursor = '';
        var lbl = btn.querySelector('[data-auth-btn-label]');
        var spn = btn.querySelector('[data-auth-btn-spin]');
        if (lbl) lbl.style.display = '';
        if (spn) {
            spn.style.display = 'none';
            spn.classList.add('hidden');
            spn.classList.remove('inline-flex');
        }
    }

    function startSubmitButton(form) {
        var btn = form.querySelector('[data-auth-submit]');
        if (!btn) return;
        btn.disabled = true;
        btn.style.opacity = '0.85';
        btn.style.cursor = 'wait';
        var lbl = btn.querySelector('[data-auth-btn-label]');
        var spn = btn.querySelector('[data-auth-btn-spin]');
        if (lbl) lbl.style.display = 'none';
        if (spn) {
            spn.classList.remove('hidden');
            spn.style.display = 'inline-flex';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('form[data-auth-validate]').forEach(function (form) {
            var mode = form.getAttribute('data-auth-validate') || 'login';
            var fields = mode === 'register'
                ? ['first_name', 'last_name', 'email', 'phone', 'organization', 'position', 'password', 'password_confirmation', 'terms']
                : ['email', 'password'];

            fields.forEach(function (name) {
                var input = form.querySelector('[name="' + name + '"]');
                if (!input) return;

                var evt = input.type === 'checkbox' ? 'change' : 'input';
                input.addEventListener(evt, function () {
                    var err = validateField(form, name, mode);
                    if (!err) {
                        setFieldError(form, name, '');
                    } else if (form.dataset.submittedOnce === '1') {
                        setFieldError(form, name, err);
                    }
                    if (mode === 'register' && (name === 'password' || name === 'password_confirmation')) {
                        updatePasswordLiveIndicators(form);
                        if (form.dataset.submittedOnce === '1') {
                            var cErr = validateField(form, 'password_confirmation', mode);
                            setFieldError(form, 'password_confirmation', cErr);
                        }
                    }
                });
            });

            form.addEventListener('submit', function (e) {
                form.dataset.submittedOnce = '1';
                var firstInvalid = null;

                fields.forEach(function (name) {
                    var msg = validateField(form, name, mode);
                    var ok = setFieldError(form, name, msg);
                    if (!ok && !firstInvalid) {
                        firstInvalid = form.querySelector('[name="' + name + '"]');
                    }
                });

                if (firstInvalid) {
                    e.preventDefault();
                    resetSubmitButton(form);
                    firstInvalid.focus();
                    return;
                }

                startSubmitButton(form);
            });
        });

        document.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-auth-toggle-pwd]');
            if (!btn) return;
            var wrap = btn.closest('.auth-pwd-wrap, .inp-wrap');
            if (!wrap) return;
            var input = wrap.querySelector('input');
            if (!input) return;
            var isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            var eyeOpen = btn.querySelector('[data-eye-open]');
            var eyeClose = btn.querySelector('[data-eye-close]');
            if (eyeOpen) eyeOpen.classList.toggle('hidden', isHidden);
            if (eyeClose) eyeClose.classList.toggle('hidden', !isHidden);
        });
    });

    window.addEventListener('pageshow', function () {
        document.querySelectorAll('form[data-auth-validate]').forEach(resetSubmitButton);
    });
})();
</script>
