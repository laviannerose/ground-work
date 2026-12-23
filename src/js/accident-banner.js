/* Ground Work - fixed banner 「事故時の連絡先」: close with the X button.
   After closing, it stays hidden until the browser tab/session is closed (sessionStorage).
   To show it again on every page load, set REMEMBER to false. */
(function () {
  var REMEMBER = false;
  var KEY = 'gwAccidentBannerClosed';

  function init() {
    var banner = document.getElementById('gw-accident');
    if (!banner) return;
    var closeBtn = banner.querySelector('.gw-accident__close');

    if (REMEMBER) {
      try { if (sessionStorage.getItem(KEY) === '1') { banner.classList.add('is-hidden'); } } catch (e) {}
    }

    if (closeBtn) {
      closeBtn.addEventListener('click', function () {
        banner.classList.add('is-hidden');
        banner.setAttribute('aria-hidden', 'true');
        if (REMEMBER) { try { sessionStorage.setItem(KEY, '1'); } catch (e) {} }
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
