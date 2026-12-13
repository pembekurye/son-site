(function () {
  var kok = document.body.getAttribute('data-root') || '';
  var sayfa = location.pathname.replace(/^\//, '');
  fetch(kok + 'track.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'page=' + encodeURIComponent(sayfa),
    keepalive: true
  }).catch(function () {});
})();
