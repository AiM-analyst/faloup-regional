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
  document.querySelectorAll('.fern-call-listen').forEach((player) => {
    const audio = player.querySelector('audio');
    const button = player.querySelector('.fern-audio-toggle');
    const seek = player.querySelector('input[type="range"]');
    const time = player.querySelector('.fern-audio-time');
    const wave = player.querySelector('.fern-audio-wave');
    if (!audio || !button || !seek || !time || !wave) return;
    for (let index = 0; index < 56; index += 1) {
      const bar = document.createElement('i');
      bar.style.setProperty('--bar-height', `${22 + ((index * 37 + index * index * 11) % 70)}%`);
      wave.append(bar);
    }
    player.classList.add('fern-audio-ready');
    const format = (seconds) => `${Math.floor(seconds / 60)}:${String(Math.floor(seconds % 60)).padStart(2, '0')}`;
    const update = () => {
      const duration = Number.isFinite(audio.duration) ? audio.duration : 0;
      const percent = duration ? (audio.currentTime / duration) * 100 : 0;
      seek.value = String(percent);
      time.textContent = `${format(audio.currentTime)} / ${format(duration)}`;
      const played = Math.round((percent / 100) * wave.children.length);
      Array.from(wave.children).forEach((bar, index) => bar.classList.toggle('played', index < played));
      button.textContent = audio.paused ? '▶' : 'Ⅱ';
      button.setAttribute('aria-label', audio.paused ? 'Play recorded call' : 'Pause recorded call');
      player.classList.toggle('fern-audio-playing', !audio.paused);
    };
    button.addEventListener('click', () => { if (audio.paused) audio.play(); else audio.pause(); });
    seek.addEventListener('input', () => { if (Number.isFinite(audio.duration)) audio.currentTime = (Number(seek.value) / 100) * audio.duration; });
    ['loadedmetadata', 'timeupdate', 'play', 'pause', 'ended'].forEach((name) => audio.addEventListener(name, update));
    update();
  });
});
document.addEventListener('input', (event) => {
  const panel = event.target.closest('.fern-call-calculator');
  if (panel) updateFernCalculator(panel);
});
