// assets/js/main.js
document.querySelectorAll('.btn-confirm').forEach(btn => {
  btn.addEventListener('click', e => {
    if (!confirm(btn.dataset.msg || 'Yakin ingin melanjutkan?')) e.preventDefault();
  });
});

// Format number input as currency display
document.querySelectorAll('input[data-rupiah]').forEach(inp => {
  inp.addEventListener('input', () => {
    let v = inp.value.replace(/\D/g,'');
    inp.value = v;
  });
});
