/* ============================================================
   Sakura SoftTech — Frontend JavaScript
   Dark mode toggle, navbar scroll, mobile menu, form handler
   ============================================================ */

(function () {

    // ── Dark Mode Toggle ───────────────────────────────────────
    const htmlEl = document.documentElement;

    function toggleDarkMode(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        const isDark = htmlEl.classList.contains('dark');
        if (isDark) {
            htmlEl.classList.remove('dark');
            try { localStorage.setItem('sakura-theme', 'light'); } catch (_) {}
        } else {
            htmlEl.classList.add('dark');
            try { localStorage.setItem('sakura-theme', 'dark'); } catch (_) {}
        }
    }

    function bindThemeToggle(id) {
        const btn = document.getElementById(id);
        if (btn) btn.addEventListener('click', toggleDarkMode);
    }

    bindThemeToggle('themeToggle');
    bindThemeToggle('themeToggleMobile');


    // ── Navbar Scroll ──────────────────────────────────────────
    // We use a data-scrolled attribute + CSS in app.css so Tailwind
    // does NOT need to scan dynamically added class names.
    const navbar = document.getElementById('mainNav');

    function handleNavbarScroll() {
        if (!navbar) return;
        if ((window.scrollY || window.pageYOffset) > 50) {
            navbar.setAttribute('data-scrolled', 'true');
        } else {
            navbar.removeAttribute('data-scrolled');
        }
    }

    handleNavbarScroll();
    window.addEventListener('scroll', handleNavbarScroll, { passive: true });


    // ── Scroll-to-Top Button ───────────────────────────────────
    // We use inline styles so Tailwind compilation is irrelevant.
    const scrollBtn = document.getElementById('scrollToTopBtn');

    function handleScrollBtn() {
        if (!scrollBtn) return;
        const visible = (window.scrollY || window.pageYOffset) > 300;
        scrollBtn.style.opacity    = visible ? '1' : '0';
        scrollBtn.style.visibility = visible ? 'visible' : 'hidden';
        scrollBtn.style.transform  = visible ? 'translateY(0)' : 'translateY(1rem)';
    }

    if (scrollBtn) {
        // Remove Tailwind's initial hidden classes so our inline styles take over
        scrollBtn.classList.remove('opacity-0', 'invisible', 'translate-y-4');
        scrollBtn.style.transition = 'opacity 0.3s ease, transform 0.3s ease, visibility 0.3s ease';
        handleScrollBtn();
        window.addEventListener('scroll', handleScrollBtn, { passive: true });
        scrollBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }


    // ── Mobile Menu ────────────────────────────────────────────
    const menuToggle  = document.getElementById('menuToggle');
    const mobileMenu  = document.getElementById('mobileMenu');
    const menuIconOpen  = document.getElementById('menuIconOpen');
    const menuIconClose = document.getElementById('menuIconClose');

    function openMobileMenu() {
        mobileMenu.style.maxHeight = mobileMenu.scrollHeight + 'px';
        menuToggle.setAttribute('aria-expanded', 'true');
        menuToggle.setAttribute('data-open', 'true');
        if (menuIconOpen)  menuIconOpen.classList.add('hidden');
        if (menuIconClose) menuIconClose.classList.remove('hidden');
    }

    function closeMobileMenu() {
        mobileMenu.style.maxHeight = '0px';
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.removeAttribute('data-open');
        if (menuIconOpen)  menuIconOpen.classList.remove('hidden');
        if (menuIconClose) menuIconClose.classList.add('hidden');
    }

    if (menuToggle && mobileMenu) {
        // Ensure menu starts closed with a reliable value
        mobileMenu.style.maxHeight = '0px';

        menuToggle.addEventListener('click', () => {
            const isOpen = menuToggle.getAttribute('data-open') === 'true';
            if (isOpen) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        });

        // Close on nav link click
        mobileMenu.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', closeMobileMenu);
        });
    }


    // ── Active Link Highlighting ───────────────────────────────
    const navLinks  = Array.from(document.querySelectorAll('.nav-link[href^="#"]'));
    const sectionIds = ['home', 'about', 'services', 'projects', 'process', 'contact'];

    function setActiveLink() {
        const offset = 120;
        let current = 'home';

        for (const id of sectionIds) {
            const el = document.getElementById(id);
            if (!el) continue;
            const rect = el.getBoundingClientRect();
            if (rect.top <= offset && rect.bottom >= offset) {
                current = id;
                break;
            }
        }

        navLinks.forEach(link => {
            const href = (link.getAttribute('href') || '').replace('#', '');
            if (href === current) {
                link.classList.add('!text-indigo-600');
                link.classList.remove('text-slate-600');
            } else {
                link.classList.remove('!text-indigo-600');
                link.classList.add('text-slate-600');
            }
        });
    }

    setActiveLink();
    window.addEventListener('scroll', setActiveLink, { passive: true });


    // ── Contact Form Handler ───────────────────────────────────
    const form = document.getElementById('contactForm');

    if (form) {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (btn) {
                // Change text and style immediately
                btn.innerHTML = 'Sending... <i class="fas fa-spinner fa-spin ml-2"></i>';
                btn.style.opacity = '0.7';
                btn.style.cursor  = 'not-allowed';
                
                // Defer disabling the button slightly to ensure the form data is still submitted
                setTimeout(() => {
                    btn.disabled = true;
                }, 10);
            }
        });
    }

})();
