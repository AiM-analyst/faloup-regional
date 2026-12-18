document.addEventListener('click', (event) => {
  const button = event.target.closest('.fern-menu-button');
  if (!button) return;
  const header = button.closest('.fern-header');
  const open = header.classList.toggle('fern-menu-open');
  button.setAttribute('aria-expanded', String(open));
  button.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
});

function updateFernCalculator(panel) {
  const input = panel.querySelector('input');
  const seconds = Math.max(1, Math.min(36000, Number(input.value) || 1));
  const segments = Math.ceil(seconds / 30);
  const currency = panel.dataset.currency;
  panel.querySelector('[data-result="pay"]').textContent = currency + (segments * Number(panel.dataset.pay)).toFixed(2);
  panel.querySelector('[data-result="starter"]').textContent = currency + (segments * Number(panel.dataset.starter)).toFixed(2);
}

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.fern-call-calculator').forEach(updateFernCalculator);
});
document.addEventListener('input', (event) => {
  const panel = event.target.closest('.fern-call-calculator');
  if (panel) updateFernCalculator(panel);
});
