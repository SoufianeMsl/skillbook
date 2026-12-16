// ===== Theme Toggle (Dark/Light) =====
(function() {
    const saved = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', saved);
    document.querySelectorAll('.theme-toggle i').forEach(i => {
        i.className = saved === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
    });
})();

function toggleTheme() {
    const html = document.documentElement;
    const current = html.getAttribute('data-theme');
    const next = current === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-theme', next);
    localStorage.setItem('theme', next);
    document.querySelectorAll('.theme-toggle i, .auth-theme-toggle i').forEach(i => {
        i.className = next === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
    });
}

// ===== Navbar Scroll Effect =====
window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    if(navbar) {
        navbar.classList.toggle('navbar-scrolled', window.scrollY > 50);
    }
});

// ===== Back to Top =====
(function() {
    const btn = document.createElement('button');
    btn.className = 'back-to-top';
    btn.innerHTML = '<i class="fas fa-arrow-up"></i>';
    document.body.appendChild(btn);

    window.addEventListener('scroll', () => {
        btn.classList.toggle('visible', window.scrollY > 400);
    });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
})();

// ===== Mobile Menu =====
function toggleMobileMenu() {
    document.querySelector('.nav-center')?.classList.toggle('open');
}

document.addEventListener('click', (e) => {
    const navCenter = document.querySelector('.nav-center');
    const toggle = document.querySelector('.nav-mobile-toggle');
    if(navCenter && !navCenter.contains(e.target) && !toggle?.contains(e.target)) {
        navCenter.classList.remove('open');
    }
});

document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
        document.querySelector('.nav-center')?.classList.remove('open');
    });
});

// ===== Scroll Reveal =====
function initScrollReveal() {
    const els = document.querySelectorAll('.reveal');
    if(!els.length) return;
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    els.forEach(el => observer.observe(el));
}

// ===== Card Glow Effect =====
function initCardEffects() {
    document.querySelectorAll('.course-card, .feature-card, .cart-item, .about-card, .info-card').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            card.style.setProperty('--mouse-x', (e.clientX - rect.left) + 'px');
            card.style.setProperty('--mouse-y', (e.clientY - rect.top) + 'px');
        });
    });
}

// ===== 3D Tilt Effect =====
function init3DTilt() {
    document.querySelectorAll('.tilt-3d').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;
            card.style.transform = `perspective(800px) rotateY(${x * 12}deg) rotateX(${-y * 12}deg) scale3d(1.03, 1.03, 1.03)`;
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(800px) rotateY(0deg) rotateX(0deg) scale3d(1, 1, 1)';
            card.style.transition = 'transform 0.5s ease';
        });
        card.addEventListener('mouseenter', () => {
            card.style.transition = 'transform 0.1s ease';
        });
    });
}

// ===== 3D Button Hover =====
function init3DButtons() {
    document.querySelectorAll('.btn-3d').forEach(btn => {
        btn.addEventListener('mousemove', (e) => {
            const rect = btn.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;
            btn.style.transform = `perspective(500px) rotateY(${x * 20}deg) rotateX(${-y * 20}deg) translateZ(5px)`;
        });
        btn.addEventListener('mouseleave', () => {
            btn.style.transform = 'perspective(500px) rotateY(0deg) rotateX(0deg) translateZ(0px)';
            btn.style.transition = 'transform 0.4s ease';
        });
        btn.addEventListener('mouseenter', () => {
            btn.style.transition = 'transform 0.1s ease';
        });
    });
}

// ===== 3D Hero Parallax =====
function init3DParallax() {
    const hero = document.querySelector('.hero-section, .about-hero, .contact-hero');
    if(!hero) return;
    document.addEventListener('mousemove', (e) => {
        const x = (e.clientX / window.innerWidth - 0.5) * 20;
        const y = (e.clientY / window.innerHeight - 0.5) * 20;
        hero.querySelectorAll('h1').forEach(h => h.style.transform = `translateX(${x * 0.5}px) translateY(${y * 0.5}px) translateZ(30px)`);
        hero.querySelectorAll('p').forEach(p => p.style.transform = `translateX(${x * 0.3}px) translateY(${y * 0.3}px) translateZ(15px)`);
    });
}

// ===== Counter Animation =====
function animateCounters() {
    document.querySelectorAll('.counter').forEach(counter => {
        const target = parseInt(counter.getAttribute('data-target'));
        if(isNaN(target)) return;
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        const timer = setInterval(() => {
            current += step;
            if(current >= target) {
                counter.textContent = target;
                clearInterval(timer);
            } else {
                counter.textContent = Math.floor(current);
            }
        }, 16);
    });
}

// ===== Form Validation Enhancement =====
function initFormValidation() {
    document.querySelectorAll('form').forEach(form => {
        form.querySelectorAll('input, textarea, select').forEach(input => {
            input.addEventListener('focus', () => {
                input.closest('.form-group')?.classList.add('focused');
            });
            input.addEventListener('blur', () => {
                input.closest('.form-group')?.classList.remove('focused');
            });
        });
    });
}

// ===== Search Functionality =====
function initSearch() {
    const searchInput = document.querySelector('.nav-search input');
    if(!searchInput) return;

    searchInput.addEventListener('keydown', (e) => {
        if(e.key === 'Enter') {
            e.preventDefault();
            const query = searchInput.value.trim();
            if(query) {
                window.location.href = '/produits/list.php?search=' + encodeURIComponent(query);
            }
        }
    });

    const searchBtn = document.querySelector('.nav-search button');
    if(searchBtn) {
        searchBtn.addEventListener('click', () => {
            const query = searchInput.value.trim();
            if(query) {
                const base = '/produits/list.php';
                window.location.href = base + '?search=' + encodeURIComponent(query);
            }
        });
    }
}

// ===== URL Search Filter =====
function initURLSearch() {
    const params = new URLSearchParams(window.location.search);
    const search = params.get('search');
    if(!search) return;

    const cards = document.querySelectorAll('.course-item');
    let found = 0;
    cards.forEach(card => {
        const text = card.textContent.toLowerCase();
        if(text.includes(search.toLowerCase())) {
            card.style.display = '';
            found++;
        } else {
            card.style.display = 'none';
        }
    });

    const heroTitle = document.querySelector('.hero-section h1');
    if(heroTitle && found > 0) {
        heroTitle.textContent = found + ' résultat(s) pour "' + search + '"';
    }

    document.querySelectorAll('.filter-btn').forEach(btn => {
        if(btn.getAttribute('data-filter') !== 'all') {
            btn.classList.remove('active');
        } else {
            btn.classList.add('active');
        }
    });
}

// ===== Toast Notification =====
function showToast(message, type = 'success') {
    let container = document.getElementById('toast-container');
    if(!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.style.cssText = 'position:fixed;top:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:10px;';
        document.body.appendChild(container);
    }

    const icons = { success: 'fa-check-circle', error: 'fa-times-circle', info: 'fa-info-circle', warning: 'fa-exclamation-triangle' };
    const colors = { success: '#48bb78', error: '#e53e3e', info: '#4299e1', warning: '#f6ad55' };

    const toast = document.createElement('div');
    toast.style.cssText = 'display:flex;align-items:center;gap:12px;padding:14px 20px;border-radius:12px;background:rgba(17,24,39,0.95);backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,0.08);color:#fff;font-size:0.85rem;font-family:Inter,sans-serif;box-shadow:0 8px 30px rgba(0,0,0,0.3);transform:translateX(120%);transition:transform 0.4s cubic-bezier(0.4,0,0.2,1);min-width:280px;';
    toast.innerHTML = '<i class="fas ' + (icons[type] || icons.info) + '" style="color:' + (colors[type] || colors.info) + ';font-size:1.1rem;"></i><span style="flex:1;">' + message + '</span>';

    container.appendChild(toast);
    requestAnimationFrame(() => { toast.style.transform = 'translateX(0)'; });

    setTimeout(() => {
        toast.style.transform = 'translateX(120%)';
        setTimeout(() => toast.remove(), 400);
    }, 3000);
}

// ===== Confirm Delete =====
function confirmDelete(url, message) {
    let overlay = document.getElementById('confirm-overlay');
    if(overlay) overlay.remove();

    overlay = document.createElement('div');
    overlay.id = 'confirm-overlay';
    overlay.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,0.6);backdrop-filter:blur(4px);z-index:9999;display:flex;align-items:center;justify-content:center;animation:fadeIn 0.2s ease;';

    const box = document.createElement('div');
    box.style.cssText = 'background:#1a202c;border:1px solid rgba(255,255,255,0.08);border-radius:16px;padding:32px;max-width:400px;width:90%;text-align:center;';
    box.innerHTML = '<div style="width:56px;height:56px;border-radius:50%;background:rgba(229,62,62,0.12);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;"><i class="fas fa-exclamation-triangle" style="color:#e53e3e;font-size:1.4rem;"></i></div><h3 style="color:#fff;font-size:1.1rem;margin-bottom:8px;">Confirmer la suppression</h3><p style="color:#718096;font-size:0.88rem;margin-bottom:24px;">' + message + '</p><div style="display:flex;gap:10px;justify-content:center;"><button id="confirm-cancel" style="padding:10px 24px;border-radius:10px;border:1px solid rgba(255,255,255,0.1);background:transparent;color:#a0aec0;font-size:0.85rem;font-weight:600;cursor:pointer;font-family:Inter,sans-serif;">Annuler</button><a id="confirm-yes" href="' + url + '" style="padding:10px 24px;border-radius:10px;background:linear-gradient(135deg,#e53e3e,#c53030);color:#fff;font-size:0.85rem;font-weight:600;text-decoration:none;font-family:Inter,sans-serif;">Supprimer</a></div>';

    overlay.appendChild(box);
    document.body.appendChild(overlay);

    document.getElementById('confirm-cancel').addEventListener('click', () => overlay.remove());
    overlay.addEventListener('click', (e) => { if(e.target === overlay) overlay.remove(); });
}

// ===== Smooth Page Load =====
window.addEventListener('load', () => {
    document.body.classList.add('loaded');

    const loader = document.querySelector('.loading-screen');
    if(loader) {
        setTimeout(() => loader.classList.add('hidden'), 400);
        setTimeout(() => loader.style.display = 'none', 900);
    }

    initScrollReveal();
    initCardEffects();
    init3DTilt();
    init3DButtons();
    init3DParallax();
    initFormValidation();
    initSearch();
    initURLSearch();
    if(document.querySelectorAll('.counter').length > 0) animateCounters();
});
