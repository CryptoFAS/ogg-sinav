document.addEventListener('DOMContentLoaded', () => {
    // Mobile Menu
    const menuBtn = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.site-nav');

    if (menuBtn && nav) {
        menuBtn.addEventListener('click', () => {
            const expanded = menuBtn.getAttribute('aria-expanded') === 'true';
            menuBtn.setAttribute('aria-expanded', String(!expanded));
            
            if (!expanded) {
                nav.style.display = 'flex';
                nav.style.flexDirection = 'column';
                nav.style.position = 'absolute';
                nav.style.top = '90px';
                nav.style.left = '0';
                nav.style.width = '100%';
                nav.style.background = '#050505';
                nav.style.padding = '20px';
            } else {
                nav.style.display = 'none';
            }
        });
    }

    // Header Scroll Effect
    const header = document.querySelector('.site-header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });

    // Reveal Animations
    const revealItems = document.querySelectorAll('.reveal');
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    revealItems.forEach((item) => observer.observe(item));

    // Hero Scale Animation trigger
    const heroCinematic = document.querySelector('.hero-cinematic');
    if (heroCinematic) {
        setTimeout(() => {
            heroCinematic.classList.add('loaded');
        }, 100);
    }
    
    // Smooth Parallax for Hero
    window.addEventListener('scroll', () => {
        const heroBg = document.querySelector('.hero-bg');
        if (!heroBg || window.innerWidth < 768) return;
        const scrollPos = window.scrollY;
        // Move background slightly down as we scroll down
        heroBg.style.transform = `scale(1.05) translateY(${scrollPos * 0.15}px)`;
    });
});