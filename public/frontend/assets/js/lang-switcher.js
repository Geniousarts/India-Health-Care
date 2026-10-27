/**
 * Language Switcher with Google Translate integration
 * Supports RTL for Arabic and other RTL languages
 */
(function () {
  'use strict';
  
var LANGS = [
    { code: 'en',    flag: '\uD83C\uDDEC\uD83C\uDDE7', name: 'English',              rtl: false },
    { code: 'ar',    flag: '\uD83C\uDDF8\uD83C\uDDE6', name: 'Arabic',               rtl: true  },
    { code: 'zh-CN', flag: '\uD83C\uDDE8\uD83C\uDDF3', name: 'Chinese (简体)',        rtl: false },
    { code: 'zh-TW', flag: '\uD83C\uDDF9\uD83C\uDDFC', name: 'Chinese (繁體)',        rtl: false },
    { code: 'fr',    flag: '\uD83C\uDDEB\uD83C\uDDF7', name: 'French',               rtl: false },
    { code: 'de',    flag: '\uD83C\uDDE9\uD83C\uDDEA', name: 'German',               rtl: false },
    { code: 'hi',    flag: '\uD83C\uDDEE\uD83C\uDDF3', name: 'Hindi',                rtl: false },
    { code: 'ur',    flag: '\uD83C\uDDF5\uD83C\uDDF0', name: 'Urdu',                 rtl: true  },
    { code: 'ru',    flag: '\uD83C\uDDF7\uD83C\uDDFA', name: 'Russian',              rtl: false },
    { code: 'es',    flag: '\uD83C\uDDEA\uD83C\uDDF8', name: 'Spanish',              rtl: false },
    { code: 'pt',    flag: '\uD83C\uDDE7\uD83C\uDDF7', name: 'Portuguese',           rtl: false },
    { code: 'bn',    flag: '\uD83C\uDDE7\uD83C\uDDE9', name: 'Bengali',              rtl: false },
    { code: 'fa',    flag: '\uD83C\uDDEE\uD83C\uDDF7', name: 'Persian',              rtl: true  },
    { code: 'sw',    flag: '\uD83C\uDDF0\uD83C\uDDEA', name: 'Swahili',              rtl: false },
    { code: 'tr',    flag: '\uD83C\uDDF9\uD83C\uDDF7', name: 'Turkish',              rtl: false },
    { code: 'ko',    flag: '\uD83C\uDDF0\uD83C\uDDF7', name: 'Korean',               rtl: false },
    { code: 'ja',    flag: '\uD83C\uDDEF\uD83C\uDDF5', name: 'Japanese',             rtl: false },
    { code: 'ms',    flag: '\uD83C\uDDF2\uD83C\uDDFE', name: 'Malay',                rtl: false },
    { code: 'id',    flag: '\uD83C\uDDEE\uD83C\uDDE9', name: 'Indonesian',            rtl: false },
    { code: 'vi',    flag: '\uD83C\uDDFB\uD83C\uDDF3', name: 'Vietnamese',            rtl: false },
    { code: 'th',    flag: '\uD83C\uDDF9\uD83C\uDDED', name: 'Thai',                 rtl: false }
];


  var activeLang = 'en';
  var busy = false;
  var rtlCodes = {};

  LANGS.forEach(function (l) {
    if (l.rtl) rtlCodes[l.code] = true;
  });

  function getCombo(cb, attempt) {
    attempt = attempt || 0;
    var c = document.querySelector('.goog-te-combo');
    if (c) { cb(c); return; }
    if (attempt < 60) setTimeout(function () { getCombo(cb, attempt + 1); }, 200);
  }

  function fireCombo(combo, code) {
    combo.value = code;
    combo.dispatchEvent(new Event('change', { bubbles: true }));
  }

  function applyRTL(code) {
    var html = document.documentElement;
    if (rtlCodes[code]) {
      html.setAttribute('dir', 'rtl');
      html.setAttribute('lang', code);
    } else {
      html.setAttribute('dir', 'ltr');
      html.setAttribute('lang', code);
    }
  }

  function selectLang(code) {
    if (busy || activeLang === code) {
        return;
    }

    busy = true;
    activeLang = code;

    // Persist selection
    try { localStorage.setItem('mmtl_lang', code); } catch (e) {}

    // Update language label in all instances (original + sticky clone)
    var found = LANGS.find(function (lang) {
        return lang.code === code;
    });

    if (found) {
        document.querySelectorAll('#langLabel').forEach(function (label) {
            label.innerText = found.name;
        });
    }

    // Close dropdown on all instances
    document.querySelectorAll('#langWrap').forEach(function (wrap) {
        wrap.classList.remove('open');
    });

    // Reset search on all instances
    document.querySelectorAll('#langSearch').forEach(function (search) {
        search.value = '';
        search.blur();
    });

    renderLangs(LANGS);
    applyRTL(code);

    getCombo(function (combo) {

        if (!combo) {
            busy = false;
            return;
        }

        // Already selected
        if (combo.value === code) {
            busy = false;
            return;
        }

        // Switch back to English first when changing between translated languages
        if (code !== 'en' && combo.value && combo.value !== 'en') {

            fireCombo(combo, 'en');

            setTimeout(function () {

                getCombo(function (newCombo) {

                    if (newCombo) {
                        fireCombo(newCombo, code);
                    }

                    busy = false;
                });

            }, 1000);

        } else {

            fireCombo(combo, code);
            busy = false;
        }

    });
}

  function renderLangs(list) {
    var lists = document.querySelectorAll('#langList');
    if (!lists.length) return;
    lists.forEach(function (el) {
    if (!list || !list.length) {
      el.innerHTML = '<div class="lang-no-result">No language found</div>';
      return;
    }
    el.innerHTML = list.map(function (l) {
      return '<div class="lang-item' + (l.code === activeLang ? ' active' : '') + '" onclick="selectLang(\'' + l.code + '\')">'
        + '<span class="lf">' + l.flag + '</span>'
        + l.name
        + (l.code === activeLang ? '<span class="lang-check">\u2713</span>' : '')
        + '</div>';
    }).join('');
    });
  }

  window.filterLangs = function (q) {
    var filtered = LANGS.filter(function (l) {
      return l.name.toLowerCase().indexOf(q.toLowerCase()) > -1;
    });
    renderLangs(filtered);
  };

  window.toggleLang = function (e) {
    e.stopPropagation();
    var w = e.target.closest('#langWrap');
    if (!w) return;
    var opening = !w.classList.contains('open');
    w.classList.toggle('open');
    if (opening) {
      renderLangs(LANGS);
      setTimeout(function () {
        var s = w.querySelector('#langSearch');
        if (s) s.focus();
      }, 100);
    }
  };

  window.selectLang = selectLang;

  document.addEventListener('click', function (e) {
    document.querySelectorAll('#langWrap').forEach(function (w) {
      if (!w.contains(e.target)) {
        w.classList.remove('open');
      }
    });
  });

  document.addEventListener('DOMContentLoaded', function () {
    // Restore persisted language
    var saved;
    try { saved = localStorage.getItem('mmtl_lang'); } catch (e) {}
    if (saved && saved !== 'en') {
      selectLang(saved);
    } else {
      renderLangs(LANGS);
    }
  });
})();
