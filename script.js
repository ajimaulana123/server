(function () {
    'use strict';

    var root = document.documentElement;
    var themeToggle = document.getElementById('theme-toggle');
    var menuToggle = document.getElementById('menu-toggle');
    var navPanel = document.getElementById('primary-nav');

    function syncThemeButton() {
        if (!themeToggle) {
            return;
        }
        var isDark = root.getAttribute('data-theme') === 'dark';
        themeToggle.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        themeToggle.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
        themeToggle.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
    }

    syncThemeButton();

    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            var nextDark = root.getAttribute('data-theme') !== 'dark';
            if (nextDark) {
                root.setAttribute('data-theme', 'dark');
            } else {
                root.removeAttribute('data-theme');
            }
            try {
                localStorage.setItem('myserver_theme', nextDark ? 'dark' : 'light');
            } catch (e) {}
            syncThemeButton();
        });
    }

    function setMenuOpen(open) {
        if (!menuToggle || !navPanel) {
            return;
        }
        menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        menuToggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        menuToggle.textContent = open ? 'Tutup' : 'Menu';
        navPanel.classList.toggle('is-open', open);
    }

    if (menuToggle && navPanel) {
        menuToggle.addEventListener('click', function () {
            var isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
            setMenuOpen(!isOpen);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
                setMenuOpen(false);
                menuToggle.focus();
            }
        });

        document.addEventListener('click', function (event) {
            if (
                menuToggle.getAttribute('aria-expanded') === 'true' &&
                !navPanel.contains(event.target) &&
                !menuToggle.contains(event.target)
            ) {
                setMenuOpen(false);
            }
        });
    }

    var contactForm = document.getElementById('contact-form');
    if (contactForm) {
        var nameInput = document.getElementById('contact-name');
        var emailInput = document.getElementById('contact-email');
        var messageInput = document.getElementById('contact-message');
        var clientBanner = document.getElementById('client-error-banner');
        var loadingBanner = document.getElementById('form-loading');
        var submitBtn = document.getElementById('contact-submit');

        function setFieldError(input, errorId, message) {
            var errorEl = document.getElementById(errorId);
            if (!input || !errorEl) {
                return;
            }
            if (message) {
                input.setAttribute('aria-invalid', 'true');
                errorEl.textContent = message;
                errorEl.hidden = false;
            } else {
                input.setAttribute('aria-invalid', 'false');
                errorEl.textContent = '';
                errorEl.hidden = true;
            }
        }

        contactForm.addEventListener('submit', function (event) {
            var firstInvalid = null;
            var nameVal = nameInput ? nameInput.value.trim() : '';
            var emailVal = emailInput ? emailInput.value.trim() : '';
            var messageVal = messageInput ? messageInput.value.trim() : '';

            if (nameVal.length < 2) {
                setFieldError(nameInput, 'contact-name-error', 'Nama lengkap wajib diisi minimal 2 karakter.');
                firstInvalid = firstInvalid || nameInput;
            } else {
                setFieldError(nameInput, 'contact-name-error', '');
            }

            var emailValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal);
            if (!emailValid) {
                setFieldError(emailInput, 'contact-email-error', 'Masukkan alamat email yang valid.');
                firstInvalid = firstInvalid || emailInput;
            } else {
                setFieldError(emailInput, 'contact-email-error', '');
            }

            if (messageVal.length < 10) {
                setFieldError(messageInput, 'contact-message-error', 'Tuliskan pesan minimal 10 karakter agar kebutuhan Anda jelas.');
                firstInvalid = firstInvalid || messageInput;
            } else {
                setFieldError(messageInput, 'contact-message-error', '');
            }

            if (firstInvalid) {
                event.preventDefault();
                if (clientBanner) {
                    clientBanner.hidden = false;
                }
                firstInvalid.focus();
                return;
            }

            if (clientBanner) {
                clientBanner.hidden = true;
            }
            if (loadingBanner) {
                loadingBanner.classList.add('is-visible');
            }
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.setAttribute('aria-busy', 'true');
                submitBtn.textContent = 'Mengirim...';
            }
        });
    }
})();
