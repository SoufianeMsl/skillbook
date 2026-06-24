function selectPayment(el, type) {
    document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('card-form').style.display = type === 'card' ? 'block' : 'none';
}

document.getElementById('cardNumber').addEventListener('input', function(e) {
    let val = e.target.value.replace(/\D/g, '').substring(0, 16);
    let formatted = val.replace(/(\d{4})(?=\d)/g, '$1 ');
    e.target.value = formatted;
});
