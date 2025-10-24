document.addEventListener('DOMContentLoaded', () => {
    // 1. Sticky Header
    const header = document.querySelector('.header');
    window.addEventListener('scroll', () => {
        header.classList.toggle('sticky', window.scrollY > 0);
    });

    // 2. Swiper Slider
    new Swiper('.reviews.swiper', {
        slidesPerView: 2,
        spaceBetween: 148,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            768: {
                slidesPerView: 1,
                spaceBetween: 50,
            },
        },
    });

    // 3. Cookie Bar
    const cookieBar = document.createElement('div');
    cookieBar.className = 'cookie-bar';
    cookieBar.innerHTML = `
        <p>Ми використовуємо cookies для покращення вашого досвіду. Продовжуючи, ви погоджуєтеся з нашою політикою.</p>
        <button class="cookie-accept">Прийняти</button>
    `;
    document.body.appendChild(cookieBar);

    const cookieAccept = cookieBar.querySelector('.cookie-accept');
    if (!getCookie('cookieAccepted')) {
        cookieBar.style.display = 'block';
    }
    cookieAccept.addEventListener('click', () => {
        setCookie('cookieAccepted', 'true', 365);
        cookieBar.style.display = 'none';
    });

    function setCookie(name, value, days) {
        const expires = new Date(Date.now() + days * 864e5).toUTCString();
        document.cookie = `${name}=${value}; expires=${expires}; path=/`;
    }

    function getCookie(name) {
        return document.cookie.split('; ').reduce((acc, cookie) => {
            const [key, val] = cookie.split('=');
            return key === name ? val : acc;
        }, null);
    }

    // 4. Go Top Button
    const goTopBtn = document.createElement('button');
    goTopBtn.className = 'go-top';
    goTopBtn.setAttribute('aria-label', 'Повернутися нагору');
    goTopBtn.innerHTML = '↑';
    document.body.appendChild(goTopBtn);

    window.addEventListener('scroll', () => {
        goTopBtn.style.display = window.scrollY > window.innerHeight ? 'block' : 'none';
    });

    goTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // 5. Mobile Menu Animation
    const burgerToggle = document.querySelector('#burger-toggle');
    const nav = document.querySelector('.nav');
    burgerToggle.addEventListener('change', () => {
        nav.style.transform = burgerToggle.checked ? 'translateX(0)' : 'translateX(100%)';
    });

    // 6. Scroll Animations
    const animatedElements = document.querySelectorAll('.feature, .module, .coach, .review');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    animatedElements.forEach(el => observer.observe(el));

    // 8. Form Email 
    // 8. Form Email Validation (only for CTA section)
const ctaForm = document.querySelector('.cta .signup-form');
if (ctaForm) {
    ctaForm.addEventListener('submit', e => {
        e.preventDefault();
        const emailInput = ctaForm.querySelector('input[name="email"]');
        const email = emailInput?.value.trim();
        const isValidEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

        if (email && !isValidEmail) {
            alert('Будь ласка, введіть коректну email адресу');
            return;
        }

        alert('Форму успішно надіслано!');
        ctaForm.reset();
    });
    }});

document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('signup-modal');
    const closeBtn = document.getElementById('modal-close');
    const openButtons = document.querySelectorAll('.signup-button');

    openButtons.forEach(btn => {
        btn.addEventListener('click', e => {
            e.preventDefault();
            modal.style.display = 'flex';
        });
    });

    closeBtn.addEventListener('click', () => {
        modal.style.display = 'none';
    });

    window.addEventListener('click', e => {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });

    const form = modal.querySelector('form');
    form.addEventListener('submit', e => {
        e.preventDefault();
        alert('Форма надіслана успішно!');
        form.reset();
        modal.style.display = 'none';
    });
});
