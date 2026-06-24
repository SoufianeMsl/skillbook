// ===== Category Filter =====
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const filter = btn.getAttribute('data-filter');
        document.querySelectorAll('.course-item').forEach(card => {
            if(filter === 'all' || card.getAttribute('data-category') === filter) {
                card.style.display = '';
                card.style.animation = 'fadeInUp 0.4s ease forwards';
            } else {
                card.style.display = 'none';
            }
        });

        // Update count
        const visible = document.querySelectorAll('.course-item:not([style*="display: none"])').length;
        const countEl = document.querySelector('.hero-section p');
        if(countEl && filter !== 'all') {
            countEl.textContent = visible + ' livre(s) dans "' + filter + '"';
        } else if(countEl) {
            countEl.textContent = 'Développez vos compétences avec nos livres de formation';
        }
    });
});

// ===== Smooth card appear =====
const style = document.createElement('style');
style.textContent = '@keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }';
document.head.appendChild(style);
