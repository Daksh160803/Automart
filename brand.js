// ============================================
// BRAND.JS — Shared JS for brand.php & category.php
// ============================================

// Sticky nav active pill highlight on scroll
(function() {
    const pills = document.querySelectorAll('.cat-nav-pill');
    const sections = [];

    pills.forEach(pill => {
        const href = pill.getAttribute('href');
        if (href && href.startsWith('#')) {
            const target = document.querySelector(href);
            if (target) sections.push({ pill, target });
        }
    });

    function updateActivePill() {
        const scrollPos = window.scrollY + 160;
        let current = null;

        sections.forEach(({ target }) => {
            if (target.offsetTop <= scrollPos) {
                current = target.id;
            }
        });

        pills.forEach(pill => {
            pill.classList.remove('active');
            if (pill.getAttribute('href') === '#' + current) {
                pill.classList.add('active');
                // Scroll pill into view in the sticky nav
                pill.scrollIntoView({ block: 'nearest', inline: 'center' });
            }
        });
    }

    window.addEventListener('scroll', updateActivePill, { passive: true });
    updateActivePill();
})();

// Smooth scroll with offset for sticky nav (80px navbar + 56px cat-nav = 136px)
document.querySelectorAll('.cat-nav-pill[href^="#"]').forEach(pill => {
    pill.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            const offset = target.offsetTop - 136;
            window.scrollTo({ top: offset, behavior: 'smooth' });
        }
    });
});

// Fade-in animation for product cards (re-observe since script.js already ran)
const brandObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
            brandObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

document.querySelectorAll('.product-card-new, .brand-section-header').forEach((el, i) => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(25px)';
    el.style.transition = `all 0.55s ease-out ${(i % 8) * 0.07}s`;
    brandObserver.observe(el);
});

// Mobile menu fix — add missing .active CSS behaviour
const toggle = document.querySelector('.mobile-menu-toggle');
const navLinks = document.querySelector('.nav-links');
if (toggle && navLinks) {
    toggle.addEventListener('click', () => {
        navLinks.classList.toggle('active');
        toggle.classList.toggle('active');
    });
    // Close menu when a nav link is clicked
    navLinks.querySelectorAll('a').forEach(a => {
        a.addEventListener('click', () => {
            navLinks.classList.remove('active');
            toggle.classList.remove('active');
        });
    });
}