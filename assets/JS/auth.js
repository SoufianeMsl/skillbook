(function() {
    const saved = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', saved);
    updateIcon(saved);
})();

function toggleTheme() {
    const html = document.documentElement;
    const current = html.getAttribute('data-theme');
    const next = current === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-theme', next);
    localStorage.setItem('theme', next);
    updateIcon(next);
}

function updateIcon(theme) {
    const icon = document.querySelector('.auth-theme-toggle i');
    if(icon) icon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
}

function togglePassword(id) {
    const input = document.getElementById(id);
    const icon = event.target;
    if(input.type === 'password') {
        input.type = 'text';
        icon.className = 'fas fa-eye-slash auth-input-icon';
    } else {
        input.type = 'password';
        icon.className = 'fas fa-eye auth-input-icon';
    }
}

if(document.getElementById('password') && document.getElementById('password-strength')) {
    document.getElementById('password').addEventListener('input', function() {
        const val = this.value;
        const strength = document.getElementById('password-strength');
        const bars = [document.getElementById('bar1'), document.getElementById('bar2'), document.getElementById('bar3'), document.getElementById('bar4')];
        const text = document.getElementById('strength-text');

        if(val.length === 0) { strength.classList.remove('visible'); return; }
        strength.classList.add('visible');

        let score = 0;
        if(val.length >= 6) score++;
        if(val.length >= 10) score++;
        if(/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
        if(/[0-9]/.test(val) || /[^A-Za-z0-9]/.test(val)) score++;

        const colors = ['#e53e3e', '#f6ad55', '#ecc94b', '#48bb78'];
        const labels = ['Faible', 'Moyen', 'Bon', 'Fort'];
        const idx = Math.max(0, score - 1);

        bars.forEach((bar, i) => {
            bar.style.background = i < score ? colors[idx] : 'rgba(255,255,255,0.08)';
        });

        text.textContent = labels[idx];
        text.style.color = colors[idx];
    });
}
