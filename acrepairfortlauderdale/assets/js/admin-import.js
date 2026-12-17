/* Appearance > Site setup: runs the import step by step. */
(function () {
  'use strict';
  var form = document.getElementById('acrfl-import-form');
  var box = document.getElementById('acrfl-import-status');
  if (!form || !box || !window.acrflImport) return;

  var cfg = window.acrflImport;
  var bar = box.querySelector('progress');
  var msg = box.querySelector('.acrfl-import-msg');
  var log = box.querySelector('.acrfl-import-log');

  function add(line) {
    var li = document.createElement('li');
    li.textContent = line;
    log.appendChild(li);
    log.scrollTop = log.scrollHeight;
  }

  function run(step, offset) {
    var data = new FormData(form);
    data.append('action', 'acrfl_import');
    data.append('nonce', cfg.nonce);
    data.append('step', step);
    data.append('offset', offset);
    return fetch(cfg.ajaxUrl, { method: 'POST', body: data, credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (!res || !res.success) throw new Error((res && res.data && res.data.message) || 'error');
        var d = res.data;
        (d.log || []).forEach(add);
        bar.value = d.progress;
        if (d.next) return run(d.next, d.offset);
        msg.textContent = cfg.text.done + ' ';
        var a = document.createElement('a');
        a.href = cfg.doneUrl;
        a.className = 'button button-primary';
        a.textContent = cfg.text.view;
        msg.appendChild(a);
      });
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    form.querySelector('button').disabled = true;
    box.hidden = false;
    msg.textContent = cfg.text.working;
    run('start', 0).catch(function (err) {
      msg.textContent = cfg.text.failed;
      add(String(err && err.message ? err.message : err));
      form.querySelector('button').disabled = false;
    });
  });
})();
