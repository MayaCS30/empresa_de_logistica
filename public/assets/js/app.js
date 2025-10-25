// JS base para mejorar UX en tablas y formularios
document.addEventListener('DOMContentLoaded', () => {
  // Confirmación genérica para formularios de eliminación
  document.querySelectorAll('form[action$="/delete"]').forEach(form => {
    form.addEventListener('submit', (e) => {
      const ok = confirm('¿Eliminar este registro?');
      if (!ok) e.preventDefault();
    });
  });

  // Autoselect del primer input en formularios de creación/edición
  const firstInput = document.querySelector('main form input, main form select, main form textarea');
  if (firstInput) firstInput.focus();

  // Helper para formatear números (si lo usas en inputs tipo peso, etc.)
  document.querySelectorAll('input[data-decimals]').forEach(inp => {
    inp.addEventListener('blur', () => {
      const d = parseInt(inp.getAttribute('data-decimals'), 10) || 0;
      const v = parseFloat(inp.value);
      if (!isNaN(v)) inp.value = v.toFixed(d);
    });
  });
});
