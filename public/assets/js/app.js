document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => {
      if (!window.confirm(form.dataset.confirm || 'Are you sure?')) event.preventDefault();
    });
  });
  const medicine = document.querySelector('#sale-medicine');
  const hint = document.querySelector('#sale-hint');
  if (medicine && hint) medicine.addEventListener('change', () => {
    const option = medicine.selectedOptions[0];
    if (!option || !option.value) { hint.textContent = 'Select a medicine to see its available stock and unit price.'; return; }
    hint.textContent = `Available stock: ${option.dataset.stock}. Unit price: ${Number(option.dataset.price).toFixed(2)}.`;
  });
  const search = document.querySelector('[data-live-search]');
  const output = document.querySelector('[data-live-results]');
  if (search && output) {
    let timer;
    search.addEventListener('input', () => {
      clearTimeout(timer);
      const q = search.value.trim();
      if (!q) { output.innerHTML = ''; return; }
      timer = setTimeout(async () => {
        try {
          const response = await fetch(`index.php?route=api-medicines&q=${encodeURIComponent(q)}`, {headers:{Accept:'application/json'}});
          if (!response.ok) throw new Error('Search request failed');
          const payload = await response.json();
          output.textContent = payload.data.map(item => `${item.name} — stock ${item.stock_qty}`).join(' | ') || 'No matches';
        } catch (_) { output.textContent = 'Live search is temporarily unavailable.'; }
      }, 250);
    });
  }
});
