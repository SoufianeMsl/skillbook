document.getElementById('cardNumber')?.addEventListener('input', function(e) {
    let val = e.target.value.replace(/\D/g, '').substring(0, 16);
    let formatted = val.replace(/(\d{4})(?=\d)/g, '$1 ');
    e.target.value = formatted;
});
