document.addEventListener('DOMContentLoaded', function() {
    const navbar = document.getElementById('navbar');
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href.startsWith('#')) {
                e.preventDefault();
                const targetId = href.substring(1);
                const targetElement = document.getElementById(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - (navbar ? navbar.offsetHeight : 0),
                        behavior: 'smooth'
                    });
                    const bsCollapse = bootstrap.Collapse.getInstance(document.getElementById('navbarNav'));
                    if (bsCollapse) {
                        bsCollapse.hide();
                    }
                }
            }
        });
    });

    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });

    const faqQuestions = document.querySelectorAll('.faq-questions-list .question-item');
    const faqAnswers = document.querySelectorAll('.faq-answers-display .answer-content');

    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');

            faqQuestions.forEach(item => item.classList.remove('active'));
            this.classList.add('active');

            faqAnswers.forEach(answer => {
                if (answer.classList.contains('active')) {
                    answer.classList.remove('active');
                    answer.style.opacity = '0';
                    answer.style.visibility = 'hidden';
                    answer.style.transform = 'translateY(20px)';
                }
            });

            const activeAnswer = document.querySelector(targetId);
            if (activeAnswer) {
                activeAnswer.classList.add('active');
                activeAnswer.style.opacity = '1';
                activeAnswer.style.visibility = 'visible';
                activeAnswer.style.transform = 'translateY(0)';
            }
        });
    });

    if (faqQuestions.length > 0) {
        faqQuestions[0].click();
    }

    const contactForm = document.querySelector('.contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(event) {
            let isValid = true;
            const inputs = contactForm.querySelectorAll('input[required], textarea[required]');
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    input.classList.add('is-invalid');
                    isValid = false;
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            const emailInput = contactForm.querySelector('input[type="email"]');
            if (emailInput && !/^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$/.test(emailInput.value)) {
                emailInput.classList.add('is-invalid');
                isValid = false;
            } else if (emailInput) {
                emailInput.classList.remove('is-invalid');
            }

            if (!isValid) {
                event.preventDefault();
            }
        });

        contactForm.querySelectorAll('input, textarea').forEach(input => {
            input.addEventListener('input', function() {
                if (this.value.trim()) {
                    this.classList.remove('is-invalid');
                }
            });
            if (input.type === 'email') {
                input.addEventListener('input', function() {
                    if (/^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$/.test(this.value)) {
                        this.classList.remove('is-invalid');
                    }
                });
            }
        });
    }

    function setCookie(name, value, days) {
        let expires = '';
        if (days) {
            const date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = '; expires=' + date.toUTCString();
        }
        document.cookie = name + '=' + (value || '') + expires + '; path=/';
    }

    function getCookie(name) {
        const nameEQ = name + '=';
        const ca = document.cookie.split(';');
        for (let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) === ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }

    const cookieConsentModal = new bootstrap.Modal(document.getElementById('cookieConsentModal'));
    const acceptAllBtn = document.getElementById('acceptAllCookiesBtn');
    const rejectBtn = document.getElementById('rejectCookiesBtn');
    const customizeBtn = document.getElementById('customizeCookiesBtn');
    const saveSelectionBtn = document.getElementById('saveCookieSelectionBtn');
    const cookieSettingsDiv = document.getElementById('cookie-settings');
    const analyticsCheckbox = document.getElementById('analyticsCookies');
    const marketingCheckbox = document.getElementById('marketingCookies');

    if (!getCookie('mutchoria_cookie_consent')) {
        cookieConsentModal.show();
    }

    if (acceptAllBtn) {
        acceptAllBtn.addEventListener('click', function() {
            setCookie('mutchoria_cookie_consent', 'all', 365);
            cookieConsentModal.hide();
        });
    }

    if (rejectBtn) {
        rejectBtn.addEventListener('click', function() {
            setCookie('mutchoria_cookie_consent', 'mandatory', 365);
            cookieConsentModal.hide();
        });
    }

    if (customizeBtn) {
        customizeBtn.addEventListener('click', function() {
            if (cookieSettingsDiv) {
                cookieSettingsDiv.classList.toggle('d-none');
                const currentConsent = getCookie('mutchoria_cookie_consent');
                if (currentConsent) {
                    analyticsCheckbox.checked = currentConsent.includes('analytics');
                    marketingCheckbox.checked = currentConsent.includes('marketing');
                } else {
                    analyticsCheckbox.checked = false;
                    marketingCheckbox.checked = false;
                }
            }
        });
    }

    if (saveSelectionBtn) {
        saveSelectionBtn.addEventListener('click', function() {
            let consent = ['mandatory'];
            if (analyticsCheckbox && analyticsCheckbox.checked) {
                consent.push('analytics');
            }
            if (marketingCheckbox && marketingCheckbox.checked) {
                consent.push('marketing');
            }
            setCookie('mutchoria_cookie_consent', consent.join(','), 365);
            cookieConsentModal.hide();
        });
    }
});