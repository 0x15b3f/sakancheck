/* تفاعلات الواجهة: قائمة الموبايل، لوحة الدعم، وتأكيدات الحذف */
(function () {
  var menu = document.getElementById('menuToggle');
  var links = document.getElementById('topLinks');
  if (menu && links) {
    menu.addEventListener('click', function () { links.classList.toggle('open'); });
  }

  var panel = document.getElementById('supportPanel');
  var fab = document.getElementById('supportFab');
  function openSupport() { if (panel) { panel.hidden = false; fab && fab.setAttribute('aria-expanded', 'true'); } }
  function closeSupport() { if (panel) { panel.hidden = true; fab && fab.setAttribute('aria-expanded', 'false'); } }
  ['supportToggle', 'supportFab'].forEach(function (id) {
    var el = document.getElementById(id);
    if (el) { el.addEventListener('click', function () { panel && panel.hidden ? openSupport() : closeSupport(); }); }
  });
  var close = document.getElementById('supportClose');
  if (close) { close.addEventListener('click', closeSupport); }
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeSupport(); });

  document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (!window.confirm(f.getAttribute('data-confirm'))) { e.preventDefault(); }
    });
  });
})();
