/* Riya, the Xetel assistant. Rule-based: tap-to-answer options plus simple word matching, no AI.
   Content comes from includes/riya-data.php (JSON in #riyaData). The page it is on picks her opening.
   The chat is kept for the visit (sessionStorage) so it follows people from page to page.
   Other scripts can open her with window.openLiveChat() (the support pop-up's "Live chat" does). */
(function () {
  var root = document.getElementById('riya');
  var dataEl = document.getElementById('riyaData');
  if (!root || !dataEl) return;

  var D;
  try { D = JSON.parse(dataEl.textContent); } catch (e) { return; }

  var launch = document.getElementById('riyaLaunch');
  var panel = document.getElementById('riyaPanel');
  var logEl = document.getElementById('riyaLog');
  var form = document.getElementById('riyaForm');
  var input = document.getElementById('riyaInput');
  var nudge = document.getElementById('riyaNudge');
  var nudgeBtn = document.getElementById('riyaNudgeBtn');
  var badge = document.getElementById('riyaBadge');
  var restartBtn = document.getElementById('riyaRestart');
  var closeBtn = document.getElementById('riyaClose');

  var phone = window.matchMedia('(max-width: 720px)');
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Where a number goes. Paste your API / form endpoint here once the database is ready.
  // It receives a JSON POST: { phone, page, business, source }. While empty, every number is simply accepted (nothing is saved).
  var ENDPOINT = '';
  var MIN_SEND_MS = 700;

  var KEY = 'riya_v1';
  var STOP = ' i a an the for my me we our and is in of to need want have do you your it can are with software erp please ';
  var state = { log: [], open: false, page: '', nudged: false, ind: '', pending: null, mode: '', tries: 0 };
  var tok = 0;        // bumps whenever the conversation moves on, so old typing timers do nothing
  var nudgeTimer = 0;

  /* ---------- storage (never breaks the page if blocked) ---------- */
  function load() {
    try {
      var s = JSON.parse(sessionStorage.getItem(KEY) || 'null');
      if (s && Array.isArray(s.log)) state = s;
    } catch (e) {}
  }
  function save() { try { sessionStorage.setItem(KEY, JSON.stringify(state)); } catch (e) {} }

  /* ---------- small helpers ---------- */
  function mk(tag, cls, text) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text) n.textContent = text;
    return n;
  }
  function toEnd() {
    requestAnimationFrame(function () { logEl.scrollTop = logEl.scrollHeight; });
  }

  /* ---------- drawing the chat ---------- */
  function drawBubble(from, text) {
    var b = mk('div', 'rya-msg rya-msg--' + from);
    if (from === 'b') linkify(b, text); else b.textContent = text;
    logEl.appendChild(b);
    toEnd();
  }
  // phone numbers and emails in Riya's lines become tap-to-call / tap-to-write links (built as nodes, never as HTML)
  function linkify(el, text) {
    var re = /(\+91[\s\d]{10,14}\d|[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,})/g, last = 0, m;
    while ((m = re.exec(text))) {
      if (m.index > last) el.appendChild(document.createTextNode(text.slice(last, m.index)));
      var a = mk('a', 'rya-link', m[0]);
      a.setAttribute('href', m[0].indexOf('@') > -1 ? 'mailto:' + m[0] : 'tel:' + m[0].replace(/\s/g, ''));
      el.appendChild(a);
      last = m.index + m[0].length;
    }
    if (last < text.length) el.appendChild(document.createTextNode(text.slice(last)));
  }
  function drawSep(text) {
    logEl.appendChild(mk('div', 'rya-sep', text));
    toEnd();
  }
  function say(from, text) {                         // draw and remember
    drawBubble(from, text);
    state.log.push({ f: from, t: text });
    save();
  }

  function optEl(o, cls) {                           // one tappable option (a button, or a link when it has an href)
    var el;
    if (o.href) {
      el = mk('a', cls);
      el.setAttribute('href', o.href);
      if (/^https?:/.test(o.href)) { el.setAttribute('target', '_blank'); el.setAttribute('rel', 'noopener'); }
    } else {
      el = mk('button', cls);
      el.type = 'button';
      el.addEventListener('click', function () {
        clearPending();
        say('u', o.t);
        go(o.go);
      });
    }
    return el;
  }

  function drawOpts(opts) {
    if (!opts || !opts.length) return;
    var wrap = mk('div', 'rya-opts');
    opts.forEach(function (o) {
      var el = optEl(o, 'rya-opt' + (o.p ? ' rya-opt--p' : ''));
      el.textContent = o.t;
      wrap.appendChild(el);
    });
    logEl.appendChild(wrap);
    toEnd();
  }

  /* welcome screen: Riya's photo and a greeting in the middle, the opening options as lines (icon, text, arrow) below it */
  var P = function (d) { return '<svg viewBox="0 0 24 24" aria-hidden="true">' + d + '</svg>'; };
  var ICON = {
    industries: P('<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/><path d="M3 13h18"/>'),
    how:        P('<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 .9-1 1.7"/><path d="M12 17h.01"/>'),
    price:      P('<path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><circle cx="7.5" cy="7.5" r="1.2"/>'),
    demo:       P('<rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/>'),
    bell:       P('<path d="M6 9a6 6 0 1 1 12 0c0 6 2.5 7.5 2.5 7.5h-17S6 15 6 9z"/><path d="M10 20a2 2 0 0 0 4 0"/>'),
    phone:      P('<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>'),
    search:     P('<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>'),
    headset:    P('<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="2.5" y="14" width="4.5" height="6" rx="1.5"/><rect x="17" y="14" width="4.5" height="6" rx="1.5"/><path d="M19.25 20c0 1.3-1.5 2-4 2h-2"/>'),
    chat:       P('<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>')
  };
  var ICON_FOR = { industries: 'industries', how: 'how', pricing: 'price', planpick: 'price', gstprice: 'price', currency: 'price',
                   demo: 'demo', upd_info: 'bell', upd_mine: 'bell', support: 'phone', help: 'headset', notlisted: 'search' };
  var ARROW = '<svg class="rya-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
  function welcomeNode() { return D.nodes['start_' + D.page] || D.nodes.menu; }

  function drawWelcome() {
    var n = welcomeNode();
    var box = mk('div', 'rya-welcome');
    var hero = mk('div', 'rya-w-hero');
    var av = mk('span', 'rya-w-av');
    var src = root.querySelector('.rya-head .rya-av img');
    if (src && src.getAttribute('src')) {
      var im = document.createElement('img');
      im.alt = ''; im.width = 92; im.height = 92; im.decoding = 'async';
      im.addEventListener('error', function () { im.remove(); });
      im.src = src.getAttribute('src');
      av.appendChild(im);
    }
    hero.appendChild(av);
    hero.appendChild(mk('p', 'rya-w-hi', 'Hi, I\u2019m Riya'));
    hero.appendChild(mk('h3', 'rya-w-title', 'How can I help you today?'));
    var rows = mk('div', 'rya-rows');
    (n.opts || []).forEach(function (o, i) {
      var el = optEl(o, 'rya-row' + (o.p ? ' rya-row--p' : ''));
      var ic = mk('span', 'rya-ic rya-ic--' + (i % 4));
      ic.innerHTML = ICON[ICON_FOR[o.go] || (o.href && /^tel:/.test(o.href) ? 'phone' : 'chat')];
      el.appendChild(ic);
      el.appendChild(mk('span', 'rya-row-t', o.t));
      el.insertAdjacentHTML('beforeend', ARROW);
      rows.appendChild(el);
    });
    box.appendChild(hero);
    box.appendChild(rows);
    root.classList.add('is-welcome');                      // header name and photo stay hidden until the chat starts
    logEl.appendChild(box);
    toEnd();
  }

  function drawAsk(focus) {
    var box = mk('div', 'rya-ask');
    var row = mk('label', 'rya-ask-row');
    var num = document.createElement('input');
    num.type = 'text'; num.inputMode = 'numeric'; num.maxLength = 10;
    num.setAttribute('pattern', '[0-9]*'); num.setAttribute('autocomplete', 'off');
    num.setAttribute('placeholder', '10-digit mobile number'); num.setAttribute('aria-label', 'Mobile number');
    num.name = 'riya_number';
    var btn = mk('button', 'rya-ask-send'); btn.type = 'button'; btn.setAttribute('aria-label', 'Send number');
    btn.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V6M6.5 11.5L12 6l5.5 5.5"/></svg>';
    var hp = document.createElement('input');
    hp.type = 'text'; hp.name = 'company'; hp.tabIndex = -1; hp.className = 'rya-hp';
    hp.setAttribute('autocomplete', 'off'); hp.setAttribute('aria-hidden', 'true');
    var err = mk('p', 'rya-err'); err.setAttribute('role', 'alert');
    row.appendChild(num); row.appendChild(btn);
    box.appendChild(row); box.appendChild(hp); box.appendChild(err);
    logEl.appendChild(box);
    toEnd();
    if (focus) setTimeout(function () { if (root.classList.contains('is-open')) num.focus({ preventScroll: true }); }, 60);

    num.addEventListener('input', function () {
      var v = num.value.replace(/\D/g, '');
      if (v.length > 10 && v.indexOf('91') === 0) v = v.slice(2);
      num.value = v.slice(0, 10);
      if (row.classList.contains('invalid')) { row.classList.remove('invalid'); err.textContent = ''; }
    });
    num.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); send(); } });
    btn.addEventListener('click', send);

    function send() {
      if (hp.value) return;                                   // honeypot: bots only
      var v = num.value;
      if (!/^[6-9]\d{9}$/.test(v)) {
        row.classList.add('invalid');
        err.textContent = 'Please enter a valid 10-digit mobile number.';
        num.focus();
        return;
      }
      btn.disabled = true; num.blur(); num.readOnly = true;
      var started = Date.now();
      var mine = tok;
      function settle(fn) { setTimeout(function () { if (mine === tok) fn(); }, Math.max(0, MIN_SEND_MS - (Date.now() - started))); }
      function ok() {
        clearPending();
        say('u', 'Number shared: +91 ' + '••••••' + v.slice(-4));
        go('demo_done');
      }
      function fail() { btn.disabled = false; num.readOnly = false; err.textContent = 'Something went wrong. Please try again.'; }

      if (ENDPOINT) {
        fetch(ENDPOINT, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
          body: JSON.stringify({ phone: '+91' + v, page: location.href, business: state.ind || '', source: 'riya' })
        }).then(function (r) { if (!r.ok) throw new Error('bad status'); settle(ok); })
          .catch(function () { settle(fail); });
      } else {
        // TODO: database not connected yet. Set ENDPOINT above to start saving numbers.
        settle(ok);
      }
    }
  }

  function clearPending() {
    Array.prototype.forEach.call(logEl.querySelectorAll('.rya-opts, .rya-ask, .rya-welcome'), function (n) { n.remove(); });
    root.classList.remove('is-welcome');
    state.pending = null;
    save();
  }
  function showOpts(opts) { state.pending = { o: opts }; save(); drawOpts(opts); }
  function showAsk() { state.pending = { ask: 1 }; save(); drawAsk(true); }

  /* ---------- Riya talking ---------- */
  function botSay(lines, after) {
    var my = ++tok, i = 0;
    (function next() {
      if (my !== tok) return;
      if (i >= lines.length) { if (after) after(); return; }
      var text = lines[i++];
      var dots = mk('div', 'rya-typing');
      dots.innerHTML = '<i></i><i></i><i></i>';
      dots.setAttribute('aria-hidden', 'true');
      logEl.appendChild(dots);
      toEnd();
      setTimeout(function () {
        dots.remove();
        if (my !== tok) return;
        say('b', text);
        next();
      }, reduce ? 0 : Math.min(1000, 380 + text.length * 9));
    })();
  }

  function go(id) {
    var node = D.nodes[id] || D.nodes.fallback;
    if (node.ind) state.ind = node.ind;
    setMode(node.mode || '');
    botSay(node.say, function () {
      if (node.ask === 'phone') showAsk();
      else if (node.mode) { state.pending = null; save(); if (root.classList.contains('is-open')) input.focus({ preventScroll: true }); }
      else showOpts(node.opts || []);
    });
  }

  /* ---------- support: the person types the problem, Riya answers in plain messages (no buttons) ---------- */
  var PLACEHOLDER = input.getAttribute('placeholder') || '';
  function setMode(m) {
    state.mode = m; state.tries = 0; state.issue = ''; save();
    input.setAttribute('placeholder', m === 'support' ? 'Describe the issue in a line…' : PLACEHOLDER);
  }
  function support(raw) {
    var S = D.support || {};
    function norm(x) { return ' ' + x.toLowerCase().replace(/[^a-z0-9\- ]+/g, ' ').replace(/\s+/g, ' ').trim() + ' '; }
    var t = norm(raw), both = norm((state.issue || '') + ' ' + raw);     // later answers are read together with the first message
    var i, issue = null;
    for (i = 0; i < (S.issues || []).length; i++) if (has(both, S.issues[i].k)) { issue = S.issues[i]; break; }
    if (issue) { state.tries = 0; state.issue = ''; save(); botSay(issue.say); return; }   // known problem: answer, stay ready for the next one

    // asking for a person or a demo instead: hand over to the normal flow
    for (i = 0; i < D.intents.length; i++) {
      if (D.intents[i].s && (D.intents[i].go === 'support' || D.intents[i].go === 'demo') && has(t, D.intents[i].k)) { go(D.intents[i].go); return; }
    }

    var generic = ' ' + (S.generic || '').split(',').join(' ') + ' ';
    var detail = t.trim().split(' ').filter(function (w) { return w && generic.indexOf(' ' + w + ' ') === -1; });
    var step = state.tries || 0;                                                  // 0 nothing asked yet, 1 asked to describe, 2 asked which area

    if (!detail.length && step < 1) { state.tries = 1; save(); botSay(S.vague || []); return; }   // “help needed”: ask for a line
    if (detail.length && step < 2) {                                              // got something, but not enough: narrow it down first
      state.tries = 2; state.issue = (state.issue ? state.issue + ' ' : '') + raw; save();
      botSay(S.area || [], function () { showOpts(S.areaOpts || []); }); return;
    }
    setMode('');                                                                  // still unclear: pass it to the team with what to send
    botSay(S.miss || []);
  }

  /* ---------- typed words ---------- */
  function has(padded, list) {
    return list.split(',').some(function (k) {
      k = k.trim();
      // short words must match whole ("app" must not catch "apparel"); longer ones match the start of a word
      return padded.indexOf(' ' + k + (k.length <= 3 ? ' ' : '')) !== -1;
    });
  }
  function match(raw) {
    var t = ' ' + raw.toLowerCase().replace(/[^a-z0-9\- ]+/g, ' ').replace(/\s+/g, ' ').trim() + ' ';
    var i, hit = null;

    for (i = 0; i < D.intents.length; i++) if (D.intents[i].s && has(t, D.intents[i].k)) return D.intents[i].go;

    var words = t.trim().split(' ').filter(function (w) { return w.length > 1 && STOP.indexOf(' ' + w + ' ') === -1; });
    var best = 0;
    D.industries.forEach(function (ind) {
      var hay = ' ' + ind.key, score = 0;
      words.forEach(function (w) {
        if (hay.indexOf(' ' + w) !== -1) score += (ind.key.indexOf(w) === 0 ? 2 : 1);   // a hit on the name counts more
      });
      if (score > best) { best = score; hit = ind.id; }
    });
    if (hit) return hit;

    for (i = 0; i < D.intents.length; i++) if (!D.intents[i].s && has(t, D.intents[i].k)) return D.intents[i].go;
    return 'fallback';
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var v = input.value.trim();
    if (!v) return;
    input.value = '';
    clearPending();
    say('u', v);
    if (state.mode === 'support') support(v);
    else go(match(v));
  });

  /* ---------- start, restart, restore ---------- */
  function begin() {
    state.log = []; state.pending = null; state.ind = '';
    setMode('');
    logEl.innerHTML = '';
    state.page = D.page;
    state.pending = { w: 1 };                              // welcome screen, not part of the saved chat
    save();
    drawWelcome();
  }

  function restore() {
    logEl.classList.add('is-quiet');
    logEl.innerHTML = '';
    state.log.forEach(function (it) { if (it.f === 'd') drawSep(it.t); else drawBubble(it.f, it.t); });
    if (state.pending) { if (state.pending.w) drawWelcome(); else if (state.pending.ask) drawAsk(); else drawOpts(state.pending.o); }
    if (state.mode === 'support') input.setAttribute('placeholder', 'Describe the issue in a line…');
    setTimeout(function () { logEl.classList.remove('is-quiet'); }, 50);
  }

  restartBtn.addEventListener('click', function () { tok++; begin(); input.value = ''; });

  /* ---------- open and close ---------- */
  var built = false, lastFocus = null;

  function setOpen(on) {
    state.open = on; save();
    root.classList.toggle('is-open', on);
    launch.setAttribute('aria-expanded', on ? 'true' : 'false');
    if (on) panel.removeAttribute('inert'); else panel.setAttribute('inert', '');
    if (phone.matches) document.documentElement.style.overflow = on ? 'hidden' : '';
    fitKeyboard();
  }

  function open(trigger, silent) {
    lastFocus = trigger && trigger.focus ? trigger : document.activeElement;
    hideNudge();
    setOpen(true);
    if (!built) {
      built = true;
      if (!state.log.length) begin();
      else {
        restore();
        if (state.page !== D.page) {                      // moved to another page: say so and offer what fits here
          clearPending();
          state.log.push({ f: 'd', t: 'Now on ' + D.label });
          drawSep('Now on ' + D.label);
          state.page = D.page; save();
          go('again_' + D.page);
        }
      }
    }
    if (!silent) {
      panel.setAttribute('tabindex', '-1');
      panel.style.outline = 'none';
      panel.focus({ preventScroll: true });
    }
    toEnd();
  }

  function close() {
    setOpen(false);
    var f = lastFocus && document.contains(lastFocus) ? lastFocus : launch;
    f.focus({ preventScroll: true });
  }

  launch.addEventListener('click', function () { open(launch); });
  closeBtn.addEventListener('click', close);
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape' || !root.classList.contains('is-open')) return;
    if (document.querySelector('.lead.open')) return;      // a pop-up is on top: it handles Escape itself
    close();
  });
  phone.addEventListener('change', function () {
    document.documentElement.style.overflow = phone.matches && root.classList.contains('is-open') ? 'hidden' : '';
    fitKeyboard();
  });

  // on phones, lift the chat above the on-screen keyboard
  function fitKeyboard() {
    var vv = window.visualViewport;
    if (!vv || !phone.matches || !root.classList.contains('is-open')) { panel.style.bottom = ''; return; }
    var kb = Math.max(0, window.innerHeight - vv.height - vv.offsetTop);
    panel.style.bottom = (10 + kb) + 'px';
    toEnd();
  }
  if (window.visualViewport) {
    window.visualViewport.addEventListener('resize', fitKeyboard);
    window.visualViewport.addEventListener('scroll', fitKeyboard);
  }

  /* ---------- greeting bubble: once per visit ---------- */
  function hideNudge() { clearTimeout(nudgeTimer); nudge.hidden = true; nudge.classList.remove('is-leaving'); clearBadge(); }
  function fadeNudge() {                                  // ease-out, then hide (instant if motion is reduced)
    if (nudge.hidden) return;
    if (reduce) { nudge.hidden = true; return; }
    nudge.classList.add('is-leaving');
    setTimeout(function () { nudge.hidden = true; nudge.classList.remove('is-leaving'); }, 400);
  }
  var bounceTimer = 0;
  function pulse() {
    launch.classList.add('is-bounce');
    setTimeout(function () { launch.classList.remove('is-bounce'); }, 900);
  }
  function startBounce() {                                // hop now, then again every 4 seconds until opened
    if (reduce) return;
    pulse();
    bounceTimer = setInterval(function () {
      if (root.classList.contains('is-open') || document.querySelector('.lead.open')) return;
      pulse();
    }, 4000);
  }
  function stopBounce() { clearInterval(bounceTimer); launch.classList.remove('is-bounce'); }
  function clearBadge() {
    stopBounce();
    if (!badge.hidden && !reduce) {
      badge.classList.add('is-leaving');
      setTimeout(function () { badge.hidden = true; badge.classList.remove('is-leaving'); }, 250);
    } else badge.hidden = true;
    launch.setAttribute('aria-label', 'Chat with Riya');
  }
  nudgeBtn.addEventListener('click', function () { open(launch); });

  /* ---------- hooks for the rest of the site ---------- */
  window.openLiveChat = function () { open(); };
  document.addEventListener('xetel:livechat', function () { open(); });
  window.Riya = { open: open, close: close };

  /* ---------- go ---------- */
  load();
  if (state.open && !phone.matches) open(null, true);                // desktop: keep the chat open between pages
  else {
    // one short line on every page load (refresh included), then it fades by itself
    setTimeout(function () {
      if (root.classList.contains('is-open') || document.querySelector('.lead.open')) return;
      nudge.hidden = false;
      badge.hidden = false;                                 // red "1": a message is waiting
      launch.setAttribute('aria-label', 'Chat with Riya, 1 new message');
      startBounce();
      nudgeTimer = setTimeout(fadeNudge, 8000);
    }, 3000);
  }
})();