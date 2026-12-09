(function () {
  'use strict';
  function start() {
    if (!window.isvek || typeof window.isvek.Bvi !== 'function') return;
    if (window.evoAccessibilityBvi) return;
    // Respect an existing trigger in the site template.
    if (!document.querySelector('.bvi-open')) {
      var button = document.createElement('button');
      button.type = 'button';
      button.className = 'bvi-open evo-accessibility-trigger';
      button.textContent = 'Версия для слабовидящих';
      button.setAttribute('aria-label', 'Открыть версию сайта для слабовидящих');
      document.body.appendChild(button);
    }
    window.evoAccessibilityBvi = new window.isvek.Bvi({
      target: '.bvi-open',
      lang: 'ru-RU'
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', start);
  } else {
    start();
  }
}());
