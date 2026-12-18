document.addEventListener('DOMContentLoaded', () => {

  document.querySelectorAll('.table-wrap table').forEach((table) => {
    const headers = Array.from(table.querySelectorAll('thead th')).map((th) => th.textContent.trim());
    table.querySelectorAll('tbody tr').forEach((row) => {
      Array.from(row.children).forEach((cell, index) => {
        if (!cell.hasAttribute('data-label')) {
          cell.setAttribute('data-label', headers[index] || '');
        }
      });
    });
  });

  const toggle = document.querySelector('[data-menu-toggle]');
  const sidebar = document.querySelector('#sidebar');
  if (toggle && sidebar) {
    toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
  }

  document.querySelectorAll('[data-toast]').forEach((el) => {
    setTimeout(() => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(-6px)';
      el.style.transition = '0.25s ease';
      setTimeout(() => el.remove(), 300);
    }, 4800);
  });

  const addItemBtn = document.querySelector('[data-add-item]');
  const itemList = document.querySelector('[data-item-list]');
  const template = document.querySelector('[data-item-template]');

  if (addItemBtn && itemList && template) {
    const syncValorReferencia = (select) => {
      const row = select.closest('.item-row');
      const inputValor = row ? row.querySelector('input[name="valor_kg[]"]') : null;
      const selected = select.options[select.selectedIndex];
      if (inputValor && selected && selected.dataset.valor && (!inputValor.value || inputValor.value === '0.00' || inputValor.value === '0')) {
        inputValor.value = Number(selected.dataset.valor).toFixed(2);
      }
    };

    itemList.addEventListener('change', (event) => {
      if (event.target.matches('select[name="material_id[]"]')) {
        syncValorReferencia(event.target);
      }
    });

    addItemBtn.addEventListener('click', () => {
      const node = template.content.cloneNode(true);
      itemList.appendChild(node);
    });

    itemList.addEventListener('click', (event) => {
      const btn = event.target.closest('[data-remove-item]');
      if (!btn) return;
      const rows = itemList.querySelectorAll('.item-row');
      if (rows.length > 1) {
        btn.closest('.item-row').remove();
      }
    });
  }
});
