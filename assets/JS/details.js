// ===== Quantity +/- =====
function changeQty(delta) {
    const input = document.getElementById('qty');
    let val = parseInt(input.value) + delta;
    const min = parseInt(input.min) || 1;
    const max = parseInt(input.max) || 99;
    if(val < min) val = min;
    if(val > max) val = max;
    input.value = val;
}

// ===== Tabs =====
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        btn.classList.add('active');
        const tab = document.getElementById(btn.getAttribute('data-tab'));
        if(tab) tab.classList.add('active');
    });
});

// ===== Add to Cart Animation =====
document.querySelectorAll('.btn-add-cart, form[action*="cart"]').forEach(form => {
    if(form.querySelector('button[type="submit"]')) {
        form.addEventListener('submit', function(e) {
            const btn = this.querySelector('button[type="submit"]');
            if(btn) {
                btn.innerHTML = '<i class="fas fa-check"></i> Ajouté !';
                btn.style.background = 'linear-gradient(135deg, #48bb78, #38a169)';
                setTimeout(() => {
                    btn.innerHTML = '<i class="fas fa-shopping-cart"></i> Ajouter au panier';
                    btn.style.background = '';
                }, 1500);
            }
        });
    }
});
