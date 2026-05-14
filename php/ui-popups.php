<?php
if ( ! defined('ABSPATH') ) exit;

/**
 * ui-popups.php
 * ------------------------------------------------------------
 * Frontend-UI für Popups/Minigames
 * - Hold-the-Button Challenge
 * - Network Ninja Tippduell
 * - Combat / Verlust-Popup
 * - Click Challenge
 * - Combat Dice Popup
 * - Onboarding Start-Popup
 * - IP Combat Dice Popup neue Version
 */

add_action('wp_footer', function () { ?>
<script>
(function(){
  const TARGET_MS = 5000;
  const AJAX_URL = '<?php echo esc_js( admin_url('admin-ajax.php') ); ?>';
  const NN_TYPING_INTERVAL_MS = 165;

  const CC_DURATION_MS = 30000;
  const CC_NINJA_TARGET = 160;

  const state = new WeakMap();
  const fmt = (ms) => (ms / 1000).toFixed(2);

  function textOf(el){
    return ((el && el.textContent) ? el.textContent : '').replace(/\s+/g, ' ').trim();
  }

  function isVisible(el){
    if (!el) return false;
    const style = window.getComputedStyle(el);
    if (style.display === 'none' || style.visibility === 'hidden' || style.opacity === '0') return false;
    if (el.offsetWidth <= 0 && el.offsetHeight <= 0) return false;
    return true;
  }

  function getRoot(btn){
    return btn.closest('.ip-hold-button-game');
  }

  function getNonce(btn){
    const popup = btn.closest('.ip-popup');
    const el = popup ? popup.querySelector('.ip-hold-nonce') : null;
    return el ? (el.getAttribute('data-nonce') || '') : '';
  }

  function setUI(root, heldMs, diffMs, msgHtml){
    const t = root.querySelector('.ip-hold-time');
    const d = root.querySelector('.ip-hold-diff');
    const r = root.querySelector('.ip-hold-result');

    if (t && typeof heldMs === 'number') t.textContent = fmt(heldMs);
    if (d && typeof diffMs === 'number') d.textContent = fmt(diffMs);
    if (r && msgHtml != null) r.innerHTML = msgHtml;
  }

  function findPreviousSiblingByText(startEl, regex){
    if (!startEl) return null;
    let el = startEl.previousElementSibling;
    while (el) {
      if (regex.test(textOf(el))) return el;
      el = el.previousElementSibling;
    }
    return null;
  }

  function getHoldStatRows(root){
    const timeEl = root.querySelector('.ip-hold-time');
    const diffEl = root.querySelector('.ip-hold-diff');

    const timeValueRow = timeEl ? timeEl.parentElement : null;
    const diffValueRow = diffEl ? diffEl.parentElement : null;

    return {
      timeValueRow: timeValueRow,
      diffValueRow: diffValueRow,
      timeLabelRow: findPreviousSiblingByText(timeValueRow, /^gehalten$/i),
      diffLabelRow: findPreviousSiblingByText(diffValueRow, /^abweichung$/i)
    };
  }

  function setHoldStatsVisible(root, visible){
    const parts = getHoldStatRows(root);
    [parts.timeLabelRow, parts.timeValueRow, parts.diffLabelRow, parts.diffValueRow].forEach(function(el){
      if (!el) return;
      el.style.display = visible ? '' : 'none';
    });
  }

  function hideHoldIntroHeadlines(root){
    if (!root) return;

    const candidates = root.querySelectorAll('p, div, h2, h3, h4, span, strong');
    candidates.forEach(function(el){
      const txt = textOf(el).toLowerCase();

      if (txt === 'hold-the-button' || txt === 'hold the button') {
        el.style.display = 'none';
      }

      if (/^ziel\s*:/i.test(txt)) {
        el.style.display = 'none';
      }
    });
  }

  function showHoldButton(root){
    if (!root) return;
    const btn = root.querySelector('.ip-hold-button');
    if (!btn) return;
    btn.style.display = 'block';
    btn.disabled = false;
  }

  function hideHoldButton(root){
    if (!root) return;
    const btn = root.querySelector('.ip-hold-button');
    if (!btn) return;
    btn.style.display = 'none';
  }

  function setHoldPressedState(root, pressed){
    if (!root) return;
    root.classList.toggle('ip-hold-is-pressing', !!pressed);
  }

  function ensureHoldContinueButton(root){
    if (!root) return null;

    let wrap = root.querySelector('.ip-hold-continue-wrap');
    if (!wrap) {
      wrap = document.createElement('div');
      wrap.className = 'ip-hold-continue-wrap';
      wrap.style.display = 'none';

      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'ip-hold-continue-btn';
      btn.textContent = 'Weiter';

      wrap.appendChild(btn);

      const result = root.querySelector('.ip-hold-result');
      if (result && result.parentNode) {
        result.parentNode.insertBefore(wrap, result.nextSibling);
      } else {
        root.appendChild(wrap);
      }
    }

    return wrap;
  }

  function showHoldContinueButton(root){
    const wrap = ensureHoldContinueButton(root);
    if (wrap) wrap.style.display = 'block';
  }

  function hideHoldContinueButton(root){
    if (!root) return;
    const wrap = root.querySelector('.ip-hold-continue-wrap');
    if (wrap) wrap.style.display = 'none';
  }

  /* ============================
     HOLD BUTTON RESULT PAGE
  ============================ */
  function getHoldPopup(root){
    return root ? root.closest('.ip-popup-hold') : null;
  }

  function getHoldStartPage(root){
    const popup = getHoldPopup(root);
    return popup ? popup.querySelector('.ip-hold-start-page') : null;
  }

  function getHoldResultPage(root){
    const popup = getHoldPopup(root);
    return popup ? popup.querySelector('.ip-hold-result-page') : null;
  }

  function getHoldImage(root, points){
    const popup = getHoldPopup(root);
    if (!popup) return '';

    if (points > 0) {
      return popup.getAttribute('data-hold-win-img') || '';
    }

    if (points < 0) {
      return popup.getAttribute('data-hold-lose-img') || '';
    }

    return popup.getAttribute('data-hold-start-img') || '';
  }

  function holdResultTitle(points){
    if (points > 0) return 'Challenge geschafft!';
    if (points < 0) return 'Challenge verloren!';
    return 'Knapp daneben!';
  }

  function holdResultText(points){
    if (points > 0) {
      return 'Glückwunsch! Du hast die PowerShell-Challenge gemeistert und <strong>+' + points + ' Punkte</strong> erhalten.';
    }

    if (points < 0) {
      return 'Das war leider zu ungenau. Dir wurden <strong>' + points + ' Punkte</strong> abgezogen.';
    }

    return 'Du warst nicht weit weg, aber diesmal gab es <strong>0 Punkte</strong>.';
  }

  function showHoldStartPage(root){
    const startPage = getHoldStartPage(root);
    const resultPage = getHoldResultPage(root);

    if (startPage) startPage.style.display = '';
    if (resultPage) resultPage.style.display = 'none';
  }

function showHoldResultPage(root, points, heldMs, diffMs){
  const startPage = getHoldStartPage(root);
  const resultPage = getHoldResultPage(root);

  if (!resultPage) {
    showHoldContinueButton(root);
    return;
  }

  const img = resultPage.querySelector('.ip-hold-result-img');
  const title = resultPage.querySelector('.ip-hold-result-title');
  const text = resultPage.querySelector('.ip-hold-result-text');
  const held = resultPage.querySelector('.ip-hold-result-held');
  const diff = resultPage.querySelector('.ip-hold-result-diff');

  const imageUrl = getHoldImage(root, points);

  if (img) {
    img.src = imageUrl;
    img.alt = points > 0 ? 'Challenge gewonnen' : (points < 0 ? 'Challenge verloren' : 'Challenge Ergebnis');
  }

  if (title) {
    title.textContent = '';
    title.style.display = 'none';
  }

  if (text) {
    text.innerHTML = holdResultText(points);
  }

  if (held) {
    held.textContent = fmt(heldMs);
  }

  if (diff) {
    diff.textContent = fmt(Math.abs(diffMs));
  }

  if (startPage) {
    startPage.style.display = 'none';
  }

  resultPage.style.display = 'block';
}

  function pointsFor(diffMs){
    const d = Math.abs(diffMs) / 1000;
    if (d <= 0.0) return 50;
    if (d <= 0.1) return 40;
    if (d <= 0.2) return 30;
    if (d <= 0.3) return 20;
    if (d <= 0.4) return 10;
    if (d <= 0.5) return 0;
    if (d <= 0.6) return -10;
    if (d <= 0.7) return -20;
    if (d <= 0.8) return -30;
    if (d <= 0.9) return -40;
    return -50;
  }

  function holdResultSentence(points){
    if (points > 0) return '+' + points + ' Punkte wurden vergeben';
    if (points < 0) return points + ' Punkte wurden abgezogen';
    return '0 Punkte wurden vergeben';
  }

  function postHoldResult(btn, points, heldMs, diffMs){
    const nonce = getNonce(btn);

    if (!nonce) {
      return Promise.resolve({ ok:false, message:'missing-nonce' });
    }

    const body = new URLSearchParams({
      action: 'ip_hold_button_result',
      nonce: nonce,
      points: String(points),
      held_ms: String(Math.round(heldMs)),
      diff_ms: String(Math.round(diffMs))
    });

    return fetch(AJAX_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
      body
    }).then(r => r.json()).catch(() => ({ ok:false, message:'ajax-error' }));
  }

  function postNNDuelResult(result){
    const body = new URLSearchParams({
      action: 'network_ninja_duel_result',
      result: result
    });

    return fetch(AJAX_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
      body
    }).then(r => r.json()).catch(() => ({ ok:false, message:'ajax-error' }));
  }

  function postVpnNinjaAttack(){
    const body = new URLSearchParams({
      action: 'vpn_ninja_attack'
    });

    return fetch(AJAX_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
      body
    }).then(r => r.json()).catch(() => ({ ok:false, message:'ajax-error' }));
  }

  function postClickChallengeResult(result){
    const body = new URLSearchParams({
      action: 'click_challenge_result',
      result: result
    });

    return fetch(AJAX_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
      body
    }).then(r => r.json()).catch(() => ({ ok:false, message:'ajax-error' }));
  }

  function postCombatPoints(points){
    const body = new URLSearchParams({
      action: 'give_points_for_combat',
      punkte: String(points)
    });

    return fetch(AJAX_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
      body
    }).then(r => r.json()).catch(() => ({ ok:false, message:'ajax-error' }));
  }

  function prepareHoldGame(root){
    if (!root) return;

    hideHoldIntroHeadlines(root);

    if (root.dataset.ipHoldFinished !== '1' && root.dataset.ipHoldRunning !== '1') {
      setHoldStatsVisible(root, false);
      showHoldButton(root);
      hideHoldContinueButton(root);
      setHoldPressedState(root, false);
      showHoldStartPage(root);
    }

    if (!root.dataset.ipHoldPrepared) {
      const result = root.querySelector('.ip-hold-result');

      if (result && !result.innerHTML.trim()) {
        result.innerHTML = '';
      }

      root.dataset.ipHoldPrepared = '1';
    }
  }

  function syncHoldGames(){
    document.querySelectorAll('.ip-hold-button-game').forEach(function(root){
      prepareHoldGame(root);
    });
  }

  /* ============================
     CLICK CHALLENGE
     NEU: mehrseitig mit Start-/Gewinn-/Verlier-Bild
  ============================ */
  function ccGetRootFromAny(el){
    return el ? el.closest('#clickChallengePopup') : null;
  }

  function ccEnsureState(root){
    if (!root) return null;

    if (!root.__ccState) {
      root.__ccState = {
        started: false,
        finished: false,
        clicks: 0,
        ninja: 0,
        interval: null,
        startTs: 0,
        resultSent: false
      };
    }

    return root.__ccState;
  }

  function ccGetImage(root, result){
    if (!root) return '';

    if (result === 'win') {
      return root.getAttribute('data-cc-win-img') || 'https://informatik-pruefung.de/wp-content/uploads/2026/05/course-subnet-ninja6.png';
    }

    if (result === 'lose') {
      return root.getAttribute('data-cc-lose-img') || 'https://informatik-pruefung.de/wp-content/uploads/2026/05/course-subnet-ninja7.png';
    }

    return root.getAttribute('data-cc-start-img') || 'https://informatik-pruefung.de/wp-content/uploads/2026/05/course-subnet-ninja5.png';
  }

  function ccResultTitle(result){
    if (result === 'win') return '';
    return '';
  }

  function ccResultText(result){
    if (result === 'win') {
      return 'Stark! Du warst schneller als der Subnet Ninja und erhältst <strong>+50 Punkte</strong>.';
    }

    return 'Der Subnet Ninja war schneller. Dir werden <strong>-30 Punkte</strong> abgezogen.';
  }

  function ccSetText(root, selector, value){
    const el = root.querySelector(selector);
    if (el) el.textContent = String(value);
  }

  function ccSetTime(root, msLeft){
    const secs = Math.max(0, Math.ceil(msLeft / 1000));
    ccSetText(root, '#cc-time', secs + 's');
  }

  function ccSetClicks(root, clicks){
    ccSetText(root, '#cc-clicks', clicks);
  }

  function ccSetNinja(root, clicks){
    ccSetText(root, '#cc-ninja', clicks);
  }

  function ccShowStage(root){
    const stage = root.querySelector('#cc-stage');
    const result = root.querySelector('#cc-result');

    if (stage) stage.style.display = '';
    if (result) result.style.display = 'none';
  }

  function ccShowResult(root, result, clicks, ninja){
    const stage = root.querySelector('#cc-stage');
    const resultPage = root.querySelector('#cc-result');

    const titleEl = root.querySelector('#cc-result-title');
    const textEl = root.querySelector('#cc-result-text');
    const imgEl = root.querySelector('#cc-result-img');
    const finalClicksEl = root.querySelector('#cc-final-clicks');
    const finalNinjaEl = root.querySelector('#cc-final-ninja');

    if (titleEl) {
      titleEl.textContent = ccResultTitle(result);
    }

    if (textEl) {
      textEl.innerHTML = ccResultText(result);
    }

    if (imgEl) {
      imgEl.src = ccGetImage(root, result);
      imgEl.alt = ccResultTitle(result);
      imgEl.style.display = 'block';
    }

    if (finalClicksEl) {
      finalClicksEl.textContent = String(clicks);
    }

    if (finalNinjaEl) {
      finalNinjaEl.textContent = String(ninja);
    }

    if (stage) {
      stage.style.display = 'none';
    }

    if (resultPage) {
      resultPage.style.display = 'block';
    }
  }

  function ccInit(root){
    if (!root || root.dataset.ccPrepared === '1') return;

    const s = ccEnsureState(root);
    if (!s) return;

    ccSetTime(root, CC_DURATION_MS);
    ccSetClicks(root, 0);
    ccSetNinja(root, 0);
    ccShowStage(root);

    const resultText = root.querySelector('#cc-result-text');
    const resultTitle = root.querySelector('#cc-result-title');
    const resultImg  = root.querySelector('#cc-result-img');
    const startImg = root.querySelector('#cc-start-img');
    const startBtn = root.querySelector('#cc-start');
    const finalClicksEl = root.querySelector('#cc-final-clicks');
    const finalNinjaEl = root.querySelector('#cc-final-ninja');

    if (resultText) resultText.innerHTML = '';
    if (resultTitle) resultTitle.textContent = '';

    if (resultImg) {
      resultImg.src = '';
      resultImg.alt = '';
      resultImg.style.display = 'none';
    }

    if (startImg) {
      startImg.src = root.getAttribute('data-cc-start-img') || 'https://informatik-pruefung.de/wp-content/uploads/2026/05/course-subnet-ninja5.png';
      startImg.alt = 'Subnet Ninja Challenge';
      startImg.style.display = 'block';
    }

    if (finalClicksEl) {
      finalClicksEl.textContent = '0';
    }

    if (finalNinjaEl) {
      finalNinjaEl.textContent = '0';
    }

    if (startBtn) {
      startBtn.disabled = true;
      startBtn.style.display = 'none';
    }

    root.dataset.ccPrepared = '1';
  }

  function ccFinish(root){
    const s = ccEnsureState(root);
    if (!s || s.finished) return;

    s.finished = true;
    s.started = false;

    if (s.interval) {
      clearInterval(s.interval);
      s.interval = null;
    }

    const result = s.clicks > s.ninja ? 'win' : 'lose';

    ccShowResult(root, result, s.clicks, s.ninja);

    if (!s.resultSent) {
      s.resultSent = true;
      postClickChallengeResult(result).then(() => {});
    }
  }

  function ccTick(root){
    const s = ccEnsureState(root);
    if (!s || !s.started || s.finished) return;

    const now = Date.now();
    const elapsed = now - s.startTs;
    const left = Math.max(0, CC_DURATION_MS - elapsed);

    s.ninja = Math.min(CC_NINJA_TARGET, Math.floor((elapsed / CC_DURATION_MS) * CC_NINJA_TARGET));

    ccSetTime(root, left);
    ccSetClicks(root, s.clicks);
    ccSetNinja(root, s.ninja);

    if (left <= 0) {
      ccFinish(root);
    }
  }

  function ccStart(root){
    const s = ccEnsureState(root);
    if (!s || s.started || s.finished) return;

    s.started = true;
    s.startTs = Date.now();

    ccSetTime(root, CC_DURATION_MS);
    ccSetClicks(root, s.clicks);
    ccSetNinja(root, 0);

    s.interval = setInterval(function(){
      ccTick(root);
    }, 100);
  }

  function ccHandleAreaClick(area){
    const root = ccGetRootFromAny(area);
    if (!root) return;

    ccInit(root);

    const s = ccEnsureState(root);
    if (!s || s.finished) return;

    if (!s.started) {
      ccStart(root);
    }

    s.clicks += 1;
    ccSetClicks(root, s.clicks);
  }

  function ccPrepareAll(){
    document.querySelectorAll('#clickChallengePopup').forEach(function(root){
      ccInit(root);
    });
  }

  /* ============================
     ALTE COMBAT DICE POPUP LOGIK
     bleibt erhalten für alte Popups mit #combatPopup
  ============================ */
  function combatGetRootFromAny(el){
    return el ? el.closest('#combatPopup') : null;
  }

  function combatEnsureState(root){
    if (!root) return null;

    if (!root.__combatState) {
      root.__combatState = {
        rolled: false
      };
    }

    return root.__combatState;
  }

  function combatGetStartPage(root){
    return root ? root.querySelector('.combat-start-page') : null;
  }

  function combatGetResultPage(root){
    return root ? root.querySelector('.combat-result-page') : null;
  }

  function combatEnsureResultPage(root){
    if (!root) return null;

    let resultPage = combatGetResultPage(root);

    if (!resultPage) {
      resultPage = document.createElement('div');
      resultPage.className = 'combat-result-page';
      resultPage.style.display = 'none';
      resultPage.setAttribute('aria-live', 'polite');

      resultPage.innerHTML =
        '<h2 class="combat-result-title"></h2>' +
        '<img class="combat-result-img" src="" alt="" width="290" height="290">' +
        '<p class="combat-result-text"></p>' +
        '<div class="combat-result-details">' +
          '<div>Du: <strong><span class="combat-result-azubi">0</span></strong></div>' +
          '<div>Ninja: <strong><span class="combat-result-ninja">0</span></strong></div>' +
        '</div>' +
        '<pre class="combat-result-code"></pre>' +
        '<div class="combat-result-actions">' +
          '<button class="nn-duel-close-btn combat-btn" type="button">Weiter</button>' +
        '</div>';

      root.appendChild(resultPage);
    }

    return resultPage;
  }

  function combatShowStartPage(root){
    const startPage = combatGetStartPage(root);
    const resultPage = combatGetResultPage(root);

    if (startPage) startPage.style.display = '';
    if (resultPage) resultPage.style.display = 'none';
  }

  function combatGetImage(root, result){
    if (!root) return '';

    if (result === 'win') {
      return root.getAttribute('data-combat-win-img') || 'https://informatik-pruefung.de/wp-content/uploads/2026/05/course-networkko-ninja2.png';
    }

    if (result === 'lose') {
      return root.getAttribute('data-combat-lose-img') || 'https://informatik-pruefung.de/wp-content/uploads/2026/05/course-networkko-ninja3.png';
    }

    return root.getAttribute('data-combat-start-img') || 'https://informatik-pruefung.de/wp-content/uploads/2026/05/course-networkko-ninja1.png';
  }

  function combatResultTitle(result){
    if (result === 'win') return 'Du hast gewonnen!';
    if (result === 'lose') return 'Du hast verloren!';
    return 'Unentschieden!';
  }

  function combatResultText(result, points){
    if (result === 'win') {
      return 'Stark! Du hast den Network Ninja besiegt und <strong>+' + points + ' Punkte</strong> erhalten.';
    }

    if (result === 'lose') {
      return 'Der Network Ninja war stärker. Dir wurden <strong>' + points + ' Punkte</strong> abgezogen.';
    }

    return 'Ihr wart gleich stark. Es wurden <strong>0 Punkte</strong> vergeben.';
  }

  function combatShowResultPage(root, result, points, azubi, ninja){
    const startPage = combatGetStartPage(root);
    const resultPage = combatEnsureResultPage(root);

    if (!resultPage) return;

    const titleEl = resultPage.querySelector('.combat-result-title');
    const imgEl = resultPage.querySelector('.combat-result-img');
    const textEl = resultPage.querySelector('.combat-result-text');
    const azubiEl = resultPage.querySelector('.combat-result-azubi');
    const ninjaEl = resultPage.querySelector('.combat-result-ninja');
    const codeEl = resultPage.querySelector('.combat-result-code');

    const imageUrl = combatGetImage(root, result);

if (titleEl) {
  titleEl.textContent = '';
  titleEl.style.display = 'none';
}

    if (imgEl) {
      imgEl.src = imageUrl;
      imgEl.alt = combatResultTitle(result);
      imgEl.style.display = 'block';
    }

    if (textEl) {
      textEl.innerHTML = combatResultText(result, points);
    }

    if (azubiEl) {
      azubiEl.textContent = String(azubi);
    }

    if (ninjaEl) {
      ninjaEl.textContent = String(ninja);
    }

    if (codeEl) {
      const pointsText = points > 0 ? '+' + points : String(points);
      codeEl.textContent =
        "result = '" + result + "';\n" +
        'azubi = ' + azubi + ';\n' +
        'ninja = ' + ninja + ';\n' +
        'points = ' + pointsText + ';';
    }

    if (startPage) {
      startPage.style.display = 'none';
    }

    resultPage.style.display = 'block';
  }

  function combatInit(root){
    if (!root) return;

    combatEnsureState(root);

    if (root.dataset.combatPrepared === '1') return;

    combatShowStartPage(root);
    combatEnsureResultPage(root);

    root.dataset.combatPrepared = '1';
  }

  function combatHandleRoll(btn){
    const root = combatGetRootFromAny(btn);
    if (!root) return;

    combatInit(root);

    const s = combatEnsureState(root);
    if (!s) return;

    if (s.rolled) return;
    s.rolled = true;

    const azubi = Math.floor(Math.random() * 10) + 1;
    const ninja = Math.floor(Math.random() * 10) + 1;

    let points = 0;
    let result = 'draw';

    if (azubi > ninja) {
      points = 20;
      result = 'win';
    } else if (azubi < ninja) {
      points = -10;
      result = 'lose';
    }

    combatShowResultPage(root, result, points, azubi, ninja);

    if (points !== 0) {
      postCombatPoints(points).then(() => {});
    }
  }

  function combatPrepareAll(){
    document.querySelectorAll('#combatPopup').forEach(function(root){
      combatInit(root);
    });
  }

  /* ============================
     IP COMBAT DICE POPUP - NEUE VERSION
     nutzt eigene IDs, damit alte Combat-Logik nicht stört
  ============================ */
  function ipCombatGetRoot(el){
    return el ? el.closest('#ipCombatDicePopup') : null;
  }

  function ipCombatGetImage(root, result){
    if (!root) return '';

    if (result === 'win') {
      return root.getAttribute('data-combat-win-img') || 'https://informatik-pruefung.de/wp-content/uploads/2026/05/course-networkko-ninja2.png';
    }

    if (result === 'lose') {
      return root.getAttribute('data-combat-lose-img') || 'https://informatik-pruefung.de/wp-content/uploads/2026/05/course-networkko-ninja3.png';
    }

    return root.getAttribute('data-combat-start-img') || 'https://informatik-pruefung.de/wp-content/uploads/2026/05/course-networkko-ninja1.png';
  }

  function ipCombatTitle(result){
    if (result === 'win') return 'Du hast gewonnen!';
    if (result === 'lose') return 'Du hast verloren!';
    return 'Unentschieden!';
  }

  function ipCombatText(result, points){
    if (result === 'win') {
      return 'Stark! Du hast den Network Ninja besiegt und <strong>+' + points + ' Punkte</strong> erhalten.';
    }

    if (result === 'lose') {
      return 'Der Network Ninja war stärker. Dir wurden <strong>' + points + ' Punkte</strong> abgezogen.';
    }

    return 'Ihr wart gleich stark. Es wurden <strong>0 Punkte</strong> vergeben.';
  }

  function ipCombatHandleRoll(btn){
    const root = ipCombatGetRoot(btn);
    if (!root) return;

    if (root.dataset.ipCombatRolled === '1') return;
    root.dataset.ipCombatRolled = '1';

    const azubi = Math.floor(Math.random() * 10) + 1;
    const ninja = Math.floor(Math.random() * 10) + 1;

    let points = 0;
    let result = 'draw';

    if (azubi > ninja) {
      points = 20;
      result = 'win';
    } else if (azubi < ninja) {
      points = -10;
      result = 'lose';
    }

    const startPage = root.querySelector('.ip-combat-start-page');
    const resultPage = root.querySelector('.ip-combat-result-page');

    const titleEl = root.querySelector('.ip-combat-result-title');
    const imgEl = root.querySelector('.ip-combat-result-img');
    const textEl = root.querySelector('.ip-combat-result-text');
    const azubiEl = root.querySelector('.ip-combat-result-azubi');
    const ninjaEl = root.querySelector('.ip-combat-result-ninja');
    const codeEl = root.querySelector('.ip-combat-result-code');

if (titleEl) {
  titleEl.textContent = '';
  titleEl.style.display = 'none';
}

    if (imgEl) {
      imgEl.src = ipCombatGetImage(root, result);
      imgEl.alt = ipCombatTitle(result);
      imgEl.style.display = 'block';
    }

    if (textEl) {
      textEl.innerHTML = ipCombatText(result, points);
    }

    if (azubiEl) {
      azubiEl.textContent = String(azubi);
    }

    if (ninjaEl) {
      ninjaEl.textContent = String(ninja);
    }

    if (codeEl) {
      const pointsText = points > 0 ? '+' + points : String(points);

      codeEl.textContent =
        "result = '" + result + "';\n" +
        'azubi = ' + azubi + ';\n' +
        'ninja = ' + ninja + ';\n' +
        'points = ' + pointsText + ';';
    }

    if (startPage) {
      startPage.style.display = 'none';
    }

    if (resultPage) {
      resultPage.style.display = 'block';
    }

    if (points !== 0) {
      postCombatPoints(points).then(() => {});
    }
  }

  /* ============================
     ONBOARDING START POPUP
  ============================ */
  function onboardingInit(root){
    if (!root || root.dataset.ipOnboardingReady === '1') return;

    root.dataset.ipOnboardingReady = '1';

    const slides = root.querySelectorAll('.ip-onboarding-slide');
    const nextBtn = root.querySelector('[data-ip-next]');
    const prevBtn = root.querySelector('[data-ip-prev]');
    const currentStep = root.querySelector('[data-ip-current-step]');
    const totalSteps = root.querySelector('[data-ip-total-steps]');
    const progressFill = root.querySelector('[data-ip-progress-fill]');

    if (!slides.length || !nextBtn || !prevBtn) return;

    let currentSlide = 0;

    function showSlide(index){
      slides.forEach(function(slide, i){
        slide.classList.toggle('active', i === index);
      });

      if (currentStep) {
        currentStep.textContent = String(index + 1);
      }

      if (totalSteps) {
        totalSteps.textContent = String(slides.length);
      }

      if (progressFill) {
        const percent = ((index + 1) / slides.length) * 100;
        progressFill.style.setProperty('width', percent + '%', 'important');
      }

      prevBtn.style.display = index === 0 ? 'none' : 'inline-flex';
      nextBtn.textContent = index === slides.length - 1 ? 'Loslegen' : 'Weiter';
    }

    nextBtn.addEventListener('click', function(e){
      e.preventDefault();
      e.stopPropagation();

      if (currentSlide < slides.length - 1) {
        currentSlide++;
        showSlide(currentSlide);
        return;
      }

      closePopup();
    });

    prevBtn.addEventListener('click', function(e){
      e.preventDefault();
      e.stopPropagation();

      if (currentSlide > 0) {
        currentSlide--;
        showSlide(currentSlide);
      }
    });

    showSlide(currentSlide);
  }

  function onboardingPrepareAll(){
    document.querySelectorAll('[data-ip-onboarding]').forEach(function(root){
      onboardingInit(root);
    });
  }

  /* ============================
     HOLD THE BUTTON
  ============================ */
  function startHold(btn){
    const root = getRoot(btn);
    if (!root) return;

    const s = state.get(btn) || {};
    if (s.running) return;

    root.dataset.ipHoldRunning = '1';
    root.dataset.ipHoldFinished = '0';

    s.running = true;
    s.submitted = false;
    s.start = performance.now();

    btn.classList.add('is-holding');
    state.set(btn, s);

    hideHoldIntroHeadlines(root);
    setHoldStatsVisible(root, false);
    showHoldButton(root);
    hideHoldContinueButton(root);
    setHoldPressedState(root, true);

    setUI(root, null, null, '<span class="ip-hold-msg ip-hold-msg-neutral">… halte gedrückt …</span>');
  }

  function endHold(btn){
    const root = getRoot(btn);
    if (!root) return;

    const s = state.get(btn);
    if (!s || !s.running) return;

    s.running = false;

    const end  = performance.now();
    const held = end - s.start;
    const diff = held - TARGET_MS;
    const pts  = pointsFor(diff);

    btn.classList.remove('is-holding');

    root.dataset.ipHoldRunning = '0';
    root.dataset.ipHoldFinished = '1';

    hideHoldIntroHeadlines(root);
    setHoldStatsVisible(root, true);
    hideHoldButton(root);
    hideHoldContinueButton(root);
    setHoldPressedState(root, false);

    const cls = pts > 0 ? 'ip-hold-msg-win' : (pts < 0 ? 'ip-hold-msg-lose' : 'ip-hold-msg-neutral');

    setUI(root, held, diff,
      '<div class="ip-hold-msg ' + cls + '">' +
        '<div class="ip-hold-points">' + holdResultSentence(pts) + '</div>' +
      '</div>'
    );

    showHoldResultPage(root, pts, held, diff);

    if (s.submitted) return;
    s.submitted = true;
    state.set(btn, s);

    postHoldResult(btn, pts, held, diff).then(() => {});
  }

  /* ============================
     POPUP CLOSE
  ============================ */
  function dispatchRealClick(el){
    if (!el) return false;
    try {
      el.dispatchEvent(new MouseEvent('click', { bubbles:true, cancelable:true, view:window }));
      return true;
    } catch(e) {
      try {
        el.click();
        return true;
      } catch(_) {}
    }
    return false;
  }

  function findVisibleModalCloseButton(){
    const selectors = [
      '.mfp-close',
      '.pum-close',
      '.dialog-close-button',
      '.lp-button-close',
      '.thim-popup__close',
      '.tc-close',
      '[aria-label="Close"]',
      '[aria-label="Schließen"]',
      '[title="Close"]',
      '[title="Schließen"]'
    ];

    for (const selector of selectors) {
      const els = Array.from(document.querySelectorAll(selector)).filter(isVisible);
      if (els.length) return els[0];
    }

    const allButtons = Array.from(document.querySelectorAll('button, a, span, div')).filter(isVisible);

    return allButtons.find(el => {
      const txt = (el.textContent || '').trim().toLowerCase();
      return txt === 'x' || txt === '×' || txt === 'close' || txt === 'schließen';
    }) || null;
  }

  function hardCloseAllVisibleModals(){
    const modalSelectors = [
      '.mfp-wrap',
      '.pum',
      '.dialog-widget',
      '.lp-modal',
      '.thim-popup',
      '.ip-popup',
      '[role="dialog"]',
      '.tc-content'
    ];

    modalSelectors.forEach(selector => {
      document.querySelectorAll(selector).forEach(el => {
        if (!isVisible(el)) return;
        el.style.display = 'none';
        el.style.visibility = 'hidden';
        el.classList.remove('active', 'is-active', 'show', 'open', 'mfp-ready');
        el.setAttribute('aria-hidden', 'true');
      });
    });

    [
      '.mfp-bg',
      '.pum-overlay',
      '.dialog-widget-overlay',
      '.lp-modal-overlay',
      '.thim-popup-overlay',
      '.ip-popup-overlay',
      '.modal-backdrop'
    ].forEach(selector => {
      document.querySelectorAll(selector).forEach(el => {
        el.style.display = 'none';
        el.style.visibility = 'hidden';
        el.classList.remove('active', 'is-active', 'show', 'open');
        el.setAttribute('aria-hidden', 'true');
      });
    });

    document.documentElement.classList.remove('modal-open', 'popup-open', 'dialog-prevent-scroll', 'pum-open', 'mfp-ready', 'mfp-removing');
    document.body.classList.remove('modal-open', 'popup-open', 'dialog-prevent-scroll', 'pum-open', 'mfp-ready', 'mfp-removing');
    document.body.style.overflow = '';
    document.documentElement.style.overflow = '';
  }

  function closePopup(){
    if (typeof window.closeAllGamipressPopups === 'function') {
      try {
        window.closeAllGamipressPopups();
        return;
      } catch(e){}
    }

    const realClose = findVisibleModalCloseButton();
    if (realClose) {
      const clicked = dispatchRealClick(realClose);
      if (clicked) {
        setTimeout(() => {
          document.documentElement.classList.remove('modal-open', 'popup-open', 'dialog-prevent-scroll', 'pum-open', 'mfp-ready', 'mfp-removing');
          document.body.classList.remove('modal-open', 'popup-open', 'dialog-prevent-scroll', 'pum-open', 'mfp-ready', 'mfp-removing');
          document.body.style.overflow = '';
          document.documentElement.style.overflow = '';
        }, 60);
        return;
      }
    }

    hardCloseAllVisibleModals();
  }

  /* ============================
     NETWORK NINJA
  ============================ */
  function nnShowStep(root, selectorToShow){
    root.querySelectorAll('.nn-duel-step').forEach(el => {
      el.style.display = 'none';
    });

    const show = root.querySelector(selectorToShow);
    if (show) show.style.display = '';
  }

  function nnNormalize(s){
    return (s || '')
      .normalize('NFKC')
      .replace(/\u00A0/g, ' ')
      .replace(/[\u2010\u2011\u2012\u2013\u2014\u2212]/g, '-')
      .replace(/[„“”«»]/g, '"')
      .replace(/[‚‘’´`]/g, "'")
      .replace(/\r\n/g, '\n')
      .replace(/\r/g, '\n')
      .replace(/\s+/g, ' ')
      .trim()
      .toLowerCase();
  }

  function nnEscapeHtml(str){
    return (str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function nnGetTargetText(root){
    const original = root.querySelector('.nn-duel-text-original');
    return original ? nnNormalize(original.textContent) : '';
  }

  function nnGetUserText(root){
    const userEl = root.querySelector('.nn-duel-user-input');
    return userEl ? nnNormalize(userEl.value) : '';
  }

  function nnUserHasCompleted(root){
    const targetText = nnGetTargetText(root);
    const userText   = nnGetUserText(root);
    return targetText !== '' && userText === targetText;
  }

function nnCharComparable(char){
  return (char || '')
    .normalize('NFKC')
    .replace(/\u00A0/g, ' ')
    .replace(/[\u2010\u2011\u2012\u2013\u2014\u2212]/g, '-')
    .replace(/[„“”«»]/g, '"')
    .replace(/[‚‘’´`]/g, "'")
    .toLowerCase();
}

function nnRenderTargetWithHighlight(root){
  const original = root.querySelector('.nn-duel-text-original');
  const targetEl = root.querySelector('.nn-target');
  const userEl   = root.querySelector('.nn-duel-user-input');

  if (!original || !targetEl || !userEl) return;

  const targetRaw = ((original.textContent || '').replace(/\s+/g, ' ').trim());
  const typedRaw  = userEl.value || '';
  let html = '';

  for (let i = 0; i < targetRaw.length; i++) {
    const targetChar = targetRaw[i];
    const typedChar  = typedRaw[i];

    if (typedChar == null) {
      html += '<span>' + nnEscapeHtml(targetChar) + '</span>';
    } else if (nnCharComparable(typedChar) === nnCharComparable(targetChar)) {
      html += '<span style="background:rgba(60,180,75,.18)">' + nnEscapeHtml(targetChar) + '</span>';
    } else {
      html += '<span style="background:rgba(220,53,69,.18)">' + nnEscapeHtml(targetChar) + '</span>';
    }
  }

  targetEl.innerHTML = html;
}

  function resetNNDuel(root){
    if (!root) return;

    if (root.__nnDuelTimer) {
      clearInterval(root.__nnDuelTimer);
      root.__nnDuelTimer = null;
    }

    root.__nnDuelDone = false;
    root.__nnPointsSent = false;

    const userEl   = root.querySelector('.nn-duel-user-input');
    const ninjaEl  = root.querySelector('.nn-duel-ninja-text');
    const startBtn = root.querySelector('#nn-duel-start');
    const targetEl = root.querySelector('.nn-target');

    const text = nnGetTargetText(root);

    if (userEl) {
      userEl.value = '';
      userEl.disabled = true;
      userEl.readOnly = true;
    }

    if (ninjaEl) ninjaEl.textContent = '';
    if (targetEl) targetEl.textContent = text;

    if (startBtn) {
      startBtn.disabled = false;
      startBtn.style.display = 'inline-block';
    }

    nnRenderTargetWithHighlight(root);
  }

function finishNNDuel(root, result){
  if (!root || root.__nnDuelDone) return;

  root.__nnDuelDone = true;

  if (root.__nnDuelTimer) {
    clearInterval(root.__nnDuelTimer);
    root.__nnDuelTimer = null;
  }

  const userEl = root.querySelector('.nn-duel-user-input');
  const startBtn = root.querySelector('#nn-duel-start');

  if (userEl) {
    userEl.disabled = true;
    userEl.readOnly = true;
    userEl.blur();
  }

  if (startBtn) {
    startBtn.disabled = true;
  }

  if (!root.__nnPointsSent) {
    root.__nnPointsSent = true;
    postNNDuelResult(result).then(() => {});
  }

  nnShowStep(root, result === 'win' ? '.nn-duel-step-result-win' : '.nn-duel-step-result-lose');
}
	
  function startNNDuel(root){
    if (!root || root.__nnDuelDone) return;

    const userEl   = root.querySelector('.nn-duel-user-input');
    const ninjaEl  = root.querySelector('.nn-duel-ninja-text');
    const startBtn = root.querySelector('#nn-duel-start');

    if (!userEl || !ninjaEl || !startBtn) return;

    const targetText = nnGetTargetText(root);

    userEl.disabled = false;
    userEl.readOnly = false;
    userEl.focus({ preventScroll: true });

    startBtn.disabled = true;
    startBtn.style.display = 'none';

    let i = 0;

root.__nnDuelTimer = setInterval(() => {
  if (root.__nnDuelDone) return;

  if (nnUserHasCompleted(root)) {
    finishNNDuel(root, 'win');
    return;
  }

  if (i < targetText.length) {
    ninjaEl.textContent += targetText[i];
    i++;
  }

  if (root.__nnDuelDone) return;

  if (nnUserHasCompleted(root)) {
    finishNNDuel(root, 'win');
    return;
  }

  const ninjaDone = nnNormalize(ninjaEl.textContent) === targetText;
  if (ninjaDone) {
    finishNNDuel(root, 'lose');
  }
}, NN_TYPING_INTERVAL_MS);
  }

  /* ============================
     EVENTS
  ============================ */
  document.addEventListener('pointerdown', function(e){
    const btn = e.target.closest('.ip-hold-button');
    if (!btn) return;

    try { btn.setPointerCapture(e.pointerId); } catch(_) {}
    e.preventDefault();
    startHold(btn);
  }, { passive:false });

  document.addEventListener('pointerup', function(e){
    const btn = e.target.closest('.ip-hold-button');
    if (!btn) return;

    e.preventDefault();
    endHold(btn);
  }, { passive:false });

  document.addEventListener('pointercancel', function(e){
    const btn = e.target.closest('.ip-hold-button');
    if (!btn) return;
    endHold(btn);
  });

  document.addEventListener('click', function(e){
    const closeBtn = e.target.closest('.ip-popup-close');
    if (!closeBtn) return;

    e.preventDefault();
    closePopup();
  });

  document.addEventListener('click', function(e){
    const holdContinue = e.target.closest('.ip-hold-continue-btn');
    if (holdContinue) {
      e.preventDefault();
      e.stopPropagation();
      closePopup();
      return;
    }

    const acceptLoss = e.target.closest('#acceptLoss');
    if (acceptLoss) {
      e.preventDefault();
      e.stopPropagation();

      acceptLoss.disabled = true;

      postVpnNinjaAttack()
        .then(() => {
          closePopup();
        })
        .catch(() => {
          closePopup();
        });

      return;
    }

    const accept = e.target.closest('#nn-duel-accept');
    if (accept) {
      e.preventDefault();
      const root = accept.closest('#nn-typing-duel');
      if (!root) return;
      resetNNDuel(root);
      nnShowStep(root, '.nn-duel-step-duel');
      return;
    }

    const startBtn = e.target.closest('#nn-duel-start');
    if (startBtn) {
      e.preventDefault();
      const root = startBtn.closest('#nn-typing-duel');
      if (!root) return;
      startNNDuel(root);
      return;
    }

    const decline = e.target.closest('#nn-duel-decline');
    if (decline) {
      e.preventDefault();
      const root = decline.closest('#nn-typing-duel');
      if (!root) return;
      finishNNDuel(root, 'lose');
      return;
    }

    const close = e.target.closest('.nn-duel-close-btn');
    if (close) {
      e.preventDefault();
      e.stopPropagation();
      closePopup();
      return;
    }

    const ccAccept = e.target.closest('#cc-accept');
    if (ccAccept) {
      e.preventDefault();
      e.stopPropagation();
      closePopup();
      return;
    }

    const ccArea = e.target.closest('#cc-area');
    if (ccArea) {
      e.preventDefault();
      ccHandleAreaClick(ccArea);
      return;
    }

    const ipCombatRollDice = e.target.closest('#ipCombatRollDice');
    if (ipCombatRollDice) {
      e.preventDefault();
      e.stopPropagation();
      ipCombatHandleRoll(ipCombatRollDice);
      return;
    }

    const rollDice = e.target.closest('#rollDice');
    if (rollDice) {
      e.preventDefault();
      e.stopPropagation();
      combatHandleRoll(rollDice);
      return;
    }
  });

  document.addEventListener('input', function(e){
    const userEl = e.target.closest('.nn-duel-user-input');
    if (!userEl) return;

    const root = userEl.closest('#nn-typing-duel');
    if (!root || root.__nnDuelDone) return;

    nnRenderTargetWithHighlight(root);

    if (nnUserHasCompleted(root)) {
      finishNNDuel(root, 'win');
    }
  });

  /* ============================
     INIT / OBSERVER
  ============================ */
  syncHoldGames();
  ccPrepareAll();
  combatPrepareAll();
  onboardingPrepareAll();

  const observer = new MutationObserver(function(){
    syncHoldGames();
    ccPrepareAll();
    combatPrepareAll();
    onboardingPrepareAll();
  });

  observer.observe(document.body, {
    childList: true,
    subtree: true
  });

})();
</script>

<style>
.ip-popup .ip-popup-close,
.ip-popup-close{
  display: none !important;
}

.ip-popup{
  text-align: center !important;
}

.ip-popup *{
  max-width: 100% !important;
}

.ip-popup{
  overflow-x: hidden !important;
}

.ip-popup img{
  display: block !important;
  margin: 12px auto !important;
  width: 100% !important;
  max-width: 280px !important;
  height: auto !important;
  max-height: 28vh !important;
  object-fit: contain !important;
  transition: transform .15s ease, filter .15s ease, opacity .15s ease !important;
}

.ip-popup p{
  margin-left: auto !important;
  margin-right: auto !important;
}

.ip-popup p:nth-of-type(1){
  font-size: 26px !important;
  font-weight: 900 !important;
  line-height: 1.15 !important;
  margin-top: 10px !important;
  margin-bottom: 10px !important;
  color: #111 !important;
}

.ip-popup .ip-hold-button{
  display: block;
  margin: 10px auto !important;
  background: #f9b000 !important;
  color: #111 !important;
  border: 0 !important;
  font-weight: 800 !important;
  padding: 12px 28px !important;
  cursor: pointer !important;
  border-radius: 0 !important;
  box-shadow: 0 6px 0 rgba(0,0,0,.18) !important;
  transition: transform .08s ease, box-shadow .08s ease, filter .12s ease !important;
  will-change: transform;
}

@keyframes ipHoldPulse {
  0%   { transform: translateY(3px) scale(0.98); }
  25%  { transform: translateY(2px) scale(1.015); }
  50%  { transform: translateY(3px) scale(0.99); }
  75%  { transform: translateY(2px) scale(1.02); }
  100% { transform: translateY(3px) scale(0.985); }
}

.ip-popup .ip-hold-is-pressing .ip-hold-button{
  animation: ipHoldPulse .7s ease-in-out infinite !important;
  box-shadow: 0 2px 0 rgba(0,0,0,.18) !important;
  filter: brightness(.92) !important;
}

.ip-popup .ip-hold-is-pressing img{
  transform: scale(1.02) !important;
  filter: contrast(1.05) !important;
}

.ip-popup .ip-hold-points{
  font-weight: 800 !important;
  margin-top: 8px !important;
}

.ip-popup .ip-hold-continue-wrap{
  margin-top: 14px !important;
}

.ip-popup .ip-hold-continue-btn{
  display: inline-block !important;
  background: #f9b000 !important;
  color: #111 !important;
  border: 0 !important;
  font-weight: 800 !important;
  padding: 10px 26px !important;
  cursor: pointer !important;
  border-radius: 0 !important;
}

/* ============================
   HOLD BUTTON RESULT PAGE
============================ */
.ip-popup-hold .ip-hold-result-page {
  text-align: center !important;
  padding: 4px 8px 0 !important;
}

.ip-popup-hold .ip-hold-result-img {
  display: block !important;
  width: 220px !important;
  max-width: 220px !important;
  height: auto !important;
  max-height: 32vh !important;
  object-fit: contain !important;
  margin: 0 auto 14px !important;
}

.ip-popup-hold .ip-hold-result-title {
  display: none !important;
}

.ip-popup-hold .ip-hold-result-text {
  max-width: 460px !important;
  margin: 0 auto 14px !important;
  font-size: 18px !important;
  line-height: 1.45 !important;
  font-weight: 600 !important;
  color: #111 !important;
  text-align: center !important;
}

.ip-popup-hold .ip-hold-result-details {
  display: flex !important;
  justify-content: center !important;
  align-items: center !important;
  gap: 12px !important;
  flex-wrap: wrap !important;
  margin: 14px auto 18px !important;
  color: #111 !important;
  text-align: center !important;
}

.ip-popup-hold .ip-hold-result-details div {
  background: #f7f7f7 !important;
  border: 1px solid #ddd !important;
  padding: 9px 13px !important;
  font-size: 14px !important;
  font-weight: 700 !important;
  text-align: center !important;
  min-width: 125px !important;
}

.ip-popup-hold .ip-hold-result-actions {
  text-align: center !important;
  margin-top: 16px !important;
}

.ip-popup-hold .ip-hold-result-page .ip-hold-continue-btn {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;

  width: auto !important;
  min-width: 120px !important;
  height: 44px !important;
  min-height: 44px !important;
  max-height: 44px !important;

  padding: 0 28px !important;
  margin: 0 auto !important;

  background: #f9b000 !important;
  color: #111 !important;
  border: 0 !important;
  border-radius: 0 !important;

  font-size: 15px !important;
  font-weight: 900 !important;
  line-height: 1 !important;
  text-align: center !important;
  cursor: pointer !important;
}

#nn-typing-duel button{
  position: relative;
  z-index: 50;
  pointer-events: auto !important;
}

#nn-typing-duel .nn-duel-user-input{
  pointer-events: auto !important;
  position: relative;
  z-index: 50;
}

#nn-typing-duel .nn-target span{
  border-radius: 2px;
  padding: 0 1px;
}

#nn-typing-duel .nn-duel-step-result-win,
#nn-typing-duel .nn-duel-step-result-lose{
  position: relative;
  z-index: 50;
}

#nn-duel-start{
  display: inline-block !important;
  visibility: visible !important;
  opacity: 1 !important;
}

#clickChallengePopup{
  color:#111;
}

#clickChallengePopup .cc-title,
#clickChallengePopup .cc-subtitle,
#clickChallengePopup .cc-note,
#clickChallengePopup .cc-result-text{
  text-align:center !important;
}

#clickChallengePopup .cc-metrics{
  display:flex;
  gap:12px;
  justify-content:center;
  flex-wrap:wrap;
  margin:14px 0 16px;
}

#clickChallengePopup .cc-card{
  background:#fff;
  border:1px solid #ddd;
  padding:10px 14px;
  min-width:110px;
}

#clickChallengePopup .cc-card-label{
  font-size:12px;
  opacity:.8;
  margin-bottom:4px;
}

#clickChallengePopup .cc-card-value{
  font-size:22px;
  font-weight:800;
}

#clickChallengePopup .cc-btn{
  display:inline-flex !important;
  align-items:center !important;
  justify-content:center !important;
  background:#f9b000 !important;
  color:#111 !important;
  border:0 !important;
  font-weight:800 !important;
  padding:10px 26px !important;
  cursor:pointer !important;
  border-radius:0 !important;
  min-width:120px !important;
  height:44px !important;
}

#clickChallengePopup #cc-area{
  margin:16px auto 0;
  padding:26px 18px;
  border:2px dashed #111;
  background:#fff8dc;
  cursor:pointer;
  user-select:none;
  font-weight:700;
  max-width:360px;
}

#clickChallengePopup #cc-result-img{
  margin-bottom:14px !important;
}

/* ============================
   CLICK CHALLENGE RESULT PAGE
============================ */
#clickChallengePopup .cc-start-img,
#clickChallengePopup .cc-result-img {
  display: block !important;
  width: 220px !important;
  max-width: 220px !important;
  height: auto !important;
  max-height: 30vh !important;
  object-fit: contain !important;
  margin: 12px auto 16px !important;
}

#clickChallengePopup .cc-result-title {
  text-align: center !important;
  margin: 0 auto 16px !important;
  font-size: 28px !important;
  line-height: 1.15 !important;
  color: #f9b000 !important;
  font-weight: 900 !important;
}

#clickChallengePopup .cc-result-text {
  max-width: 440px !important;
  margin: 0 auto 16px !important;
  font-size: 17px !important;
  line-height: 1.45 !important;
  color: #111 !important;
  text-align: center !important;
  font-weight: 600 !important;
}

#clickChallengePopup .cc-result-details {
  display: flex !important;
  justify-content: center !important;
  gap: 12px !important;
  flex-wrap: wrap !important;
  margin: 14px auto 18px !important;
}

#clickChallengePopup .cc-result-details div {
  background: #f7f7f7 !important;
  border: 1px solid #ddd !important;
  padding: 9px 14px !important;
  font-size: 15px !important;
  font-weight: 700 !important;
  color: #111 !important;
}

#clickChallengePopup .cc-click-area {
  margin: 16px auto 0 !important;
  padding: 28px 18px !important;
  border: 2px dashed #111 !important;
  background: #fff8dc !important;
  cursor: pointer !important;
  user-select: none !important;
  font-weight: 800 !important;
  max-width: 360px !important;
  color: #111 !important;
}

#clickChallengePopup #cc-accept {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  width: auto !important;
  min-width: 120px !important;
  height: 44px !important;
  padding: 0 28px !important;
}

/* ============================
   ALTE COMBAT DICE TWO-PAGE POPUP
============================ */
#combatPopup {
  text-align: center !important;
  padding: 20px !important;
  max-width: 500px !important;
  margin: auto !important;
  font-family: monospace !important;
  color: #111 !important;
}

#combatPopup .combat-title,
#combatPopup .combat-result-title {
  text-align: center !important;
  margin: 0 auto 18px !important;
  font-size: 28px !important;
  line-height: 1.15 !important;
  color: #f9b000 !important;
  font-weight: 900 !important;
}

#combatPopup .combat-main-img,
#combatPopup .combat-result-img {
  display: block !important;
  width: 100% !important;
  max-width: 290px !important;
  height: auto !important;
  max-height: 32vh !important;
  object-fit: contain !important;
  margin: 12px auto 16px !important;
}

#combatPopup .combat-text,
#combatPopup .combat-result-text {
  max-width: 440px !important;
  margin: 0 auto 16px !important;
  font-size: 16px !important;
  line-height: 1.45 !important;
  color: #111 !important;
  text-align: center !important;
}

#combatPopup .combat-code,
#combatPopup .combat-result-code {
  background: #f5f5f5 !important;
  padding: 10px !important;
  border-radius: 8px !important;
  display: inline-block !important;
  text-align: left !important;
  max-width: 100% !important;
  overflow-x: auto !important;
  color: #111 !important;
}

#combatPopup .combat-action-wrap,
#combatPopup .combat-result-actions {
  margin-top: 16px !important;
  text-align: center !important;
}

#combatPopup .combat-btn,
#combatPopup button,
#combatPopup .nn-duel-close-btn {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;

  width: auto !important;
  min-width: 120px !important;
  height: 44px !important;
  min-height: 44px !important;
  max-height: 44px !important;

  padding: 0 28px !important;
  margin: 0 auto !important;

  cursor: pointer !important;
  background: #f9b000 !important;
  border: 0 !important;
  border-radius: 0 !important;

  font-size: 15px !important;
  font-weight: 900 !important;
  line-height: 1 !important;
  color: #111 !important;
}

#combatPopup .combat-rules {
  margin-top: 20px !important;
  text-align: left !important;
  color: #111 !important;
}

#combatPopup .combat-rules summary {
  cursor: pointer !important;
  font-weight: 800 !important;
}

#combatPopup .combat-rules-content {
  margin-top: 10px !important;
}

#combatPopup .combat-rules-content ul {
  margin-top: 10px !important;
  padding-left: 22px !important;
}

#combatPopup .combat-result-details {
  display: flex !important;
  justify-content: center !important;
  gap: 12px !important;
  flex-wrap: wrap !important;
  margin: 14px auto 16px !important;
}

#combatPopup .combat-result-details div {
  background: #f7f7f7 !important;
  border: 1px solid #ddd !important;
  padding: 9px 14px !important;
  font-size: 15px !important;
  font-weight: 700 !important;
}

/* ============================
   IP COMBAT DICE POPUP - NEUE VERSION
============================ */
#ipCombatDicePopup {
  text-align: center !important;
  padding: 20px !important;
  max-width: 500px !important;
  margin: auto !important;
  font-family: monospace !important;
  color: #111 !important;
}

#ipCombatDicePopup .ip-combat-title,
#ipCombatDicePopup .ip-combat-result-title {
  text-align: center !important;
  margin: 0 auto 18px !important;
  font-size: 28px !important;
  line-height: 1.15 !important;
  color: #f9b000 !important;
  font-weight: 900 !important;
}

#ipCombatDicePopup .ip-combat-main-img,
#ipCombatDicePopup .ip-combat-result-img {
  display: block !important;
  width: 100% !important;
  max-width: 290px !important;
  height: auto !important;
  max-height: 32vh !important;
  object-fit: contain !important;
  margin: 12px auto 16px !important;
}

#ipCombatDicePopup .ip-combat-text,
#ipCombatDicePopup .ip-combat-result-text {
  max-width: 440px !important;
  margin: 0 auto 16px !important;
  font-size: 16px !important;
  line-height: 1.45 !important;
  color: #111 !important;
  text-align: center !important;
}

#ipCombatDicePopup .ip-combat-code,
#ipCombatDicePopup .ip-combat-result-code {
  background: #f5f5f5 !important;
  padding: 10px !important;
  border-radius: 8px !important;
  display: inline-block !important;
  text-align: left !important;
  max-width: 100% !important;
  overflow-x: auto !important;
  color: #111 !important;
}

#ipCombatDicePopup .ip-combat-action-wrap,
#ipCombatDicePopup .ip-combat-result-actions {
  margin-top: 16px !important;
  text-align: center !important;
}

#ipCombatDicePopup .ip-combat-btn {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;

  width: auto !important;
  min-width: 120px !important;
  height: 44px !important;
  min-height: 44px !important;
  max-height: 44px !important;

  padding: 0 28px !important;
  margin: 0 auto !important;

  cursor: pointer !important;
  background: #f9b000 !important;
  border: 0 !important;
  border-radius: 0 !important;

  font-size: 15px !important;
  font-weight: 900 !important;
  line-height: 1 !important;
  color: #111 !important;
}

#ipCombatDicePopup .ip-combat-result-details {
  display: flex !important;
  justify-content: center !important;
  gap: 12px !important;
  flex-wrap: wrap !important;
  margin: 14px auto 16px !important;
}

#ipCombatDicePopup .ip-combat-result-details div {
  background: #f7f7f7 !important;
  border: 1px solid #ddd !important;
  padding: 9px 14px !important;
  font-size: 15px !important;
  font-weight: 700 !important;
}

#ipCombatDicePopup .ip-combat-rules {
  margin-top: 20px !important;
  text-align: left !important;
  color: #111 !important;
}

#ipCombatDicePopup .ip-combat-rules summary {
  cursor: pointer !important;
  font-weight: 800 !important;
}

#ipCombatDicePopup .ip-combat-rules-content {
  margin-top: 10px !important;
}

#ipCombatDicePopup .ip-combat-rules-content ul {
  margin-top: 10px !important;
  padding-left: 22px !important;
}

/* kleiner allgemeiner Weiter-Button für einfache Popups */
.ip-small-popup-btn {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;

  width: auto !important;
  min-width: 110px !important;
  max-width: 160px !important;
  height: 42px !important;
  min-height: 42px !important;
  max-height: 42px !important;

  padding: 0 22px !important;
  margin: 0 auto !important;

  background: #f9b000 !important;
  color: #111 !important;
  border: 0 !important;
  border-radius: 0 !important;

  font-size: 15px !important;
  font-weight: 800 !important;
  line-height: 1 !important;
  text-align: center !important;

  cursor: pointer !important;
  box-shadow: none !important;
  transform: none !important;
}

/* ============================
   ONBOARDING START POPUP
============================ */
.ip-onboarding-popup {
  max-width: 560px !important;
  margin: 0 auto !important;
  padding: 8px 8px 5px !important;
  font-family: 'Nunito Sans', Arial, sans-serif !important;
  text-align: center !important;
  color: #222 !important;
  overflow-x: hidden !important;
}

.ip-onboarding-popup * {
  box-sizing: border-box !important;
}

.ip-onboarding-progress-wrap {
  max-width: 360px !important;
  margin: 0 auto 26px !important;
}

.ip-onboarding-step-label {
  font-size: 14px !important;
  font-weight: 800 !important;
  color: #555 !important;
  margin-bottom: 8px !important;
  letter-spacing: .02em !important;
}

.ip-onboarding-progress-bar {
  width: 100% !important;
  height: 9px !important;
  border-radius: 999px !important;
  background: #e8e8e8 !important;
  overflow: hidden !important;
}

.ip-onboarding-progress-fill {
  display: block !important;
  width: 0 !important;
  height: 100% !important;
  border-radius: 999px !important;
  background: #f9b000 !important;
  transition: width .25s ease !important;
}

.ip-onboarding-slide {
  display: none !important;
  animation: ipSlideFade 0.25s ease !important;
}

.ip-onboarding-slide.active {
  display: block !important;
}

.ip-onboarding-main-img {
  width: 140px !important;
  height: 140px !important;
  object-fit: contain !important;
  margin: 0 auto 14px !important;
  display: block !important;
  max-height: none !important;
}

.ip-onboarding-icon {
  width: 70px !important;
  height: 70px !important;
  object-fit: contain !important;
  margin: 0 auto 16px !important;
  display: block !important;
  max-height: none !important;
}

.ip-onboarding-slide h2 {
  font-size: 32px !important;
  line-height: 1.18 !important;
  margin: 0 0 18px !important;
  color: #f9b000 !important;
  font-weight: 900 !important;
}

.ip-onboarding-slide p {
  font-size: 18px !important;
  line-height: 1.55 !important;
  margin: 0 auto 14px !important;
  max-width: 520px !important;
  color: #222 !important;
  font-weight: 500 !important;
}

.ip-onboarding-slide strong {
  color: #111 !important;
  font-weight: 900 !important;
}

.ip-start-button-example {
  max-width: 360px !important;
  margin: 20px auto 22px !important;
  padding: 16px 18px !important;
  border: 1px solid #f9b000 !important;
  border-radius: 16px !important;
  background: #fff7df !important;
}

.ip-start-button-example span {
  display: block !important;
  margin-bottom: 10px !important;
  color: #333 !important;
  font-size: 15px !important;
  font-weight: 800 !important;
}

.ip-start-button-example img {
  display: block !important;
  width: 126px !important;
  max-width: 126px !important;
  height: auto !important;
  margin: 0 auto !important;
  max-height: none !important;
}

.ip-info-box,
.ip-warning-box,
.ip-final-box {
  margin: 22px auto 4px !important;
  padding: 15px 18px !important;
  max-width: 470px !important;
  border-radius: 16px !important;
  font-size: 16px !important;
  line-height: 1.45 !important;
  font-weight: 700 !important;
}

.ip-info-box {
  background: #fff7df !important;
  border: 1px solid rgba(249, 176, 0, 0.65) !important;
  color: #333 !important;
}

.ip-warning-box {
  background: #fff0f0 !important;
  border: 1px solid rgba(220, 60, 60, 0.45) !important;
  color: #333 !important;
}

.ip-final-box {
  background: #fff7df !important;
  border: 1px solid rgba(249, 176, 0, 0.65) !important;
  color: #111 !important;
  font-weight: 900 !important;
}

.ip-onboarding-actions {
  display: flex !important;
  justify-content: center !important;
  align-items: center !important;
  gap: 18px !important;
  margin-top: 28px !important;
}

.ip-onboarding-btn {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;

  min-width: 170px !important;
  height: 66px !important;
  min-height: 66px !important;
  max-height: 66px !important;
  line-height: 1 !important;

  margin: 0 !important;
  padding: 0 32px !important;

  border-radius: 999px !important;

  font-size: 16px !important;
  font-weight: 900 !important;
  font-family: 'Nunito Sans', Arial, sans-serif !important;
  text-transform: uppercase !important;
  text-align: center !important;

  cursor: pointer !important;
  transition: all 0.2s ease !important;

  transform: none !important;
  vertical-align: middle !important;
}
#nn-typing-duel .nn-duel-actions {
  display: flex !important;
  justify-content: center !important;
  align-items: center !important;
  gap: 18px !important;
  width: fit-content !important;
  max-width: 100% !important;
  margin: 18px auto 0 !important;
  text-align: center !important;
}

#nn-typing-duel .nn-duel-action-btn {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;

  width: auto !important;
  min-width: 125px !important;
  max-width: 140px !important;
  height: 42px !important;
  min-height: 42px !important;
  max-height: 42px !important;

  padding: 0 20px !important;
  margin: 0 !important;

  font-size: 15px !important;
  font-weight: 800 !important;
  line-height: 1 !important;
  text-transform: uppercase !important;
}

#nn-typing-duel .nn-duel-decline-btn {
  background: #eeeeee !important;
  color: #111 !important;
  border: 1px solid #cccccc !important;
}
	
.ip-onboarding-btn.primary {
  background: #f9b000 !important;
  color: #111111 !important;
  border: 1px solid #f9b000 !important;
}

.ip-onboarding-btn.secondary {
  background: #eeeeee !important;
  color: #222 !important;
  border: 1px solid #d6d6d6 !important;
  box-shadow: inset 0 0 0 1px rgba(0,0,0,0.03) !important;
}

.ip-onboarding-btn.primary:hover {
  transform: translateY(-1px) !important;
  box-shadow: 0 8px 18px rgba(249, 176, 0, 0.28) !important;
}

.ip-onboarding-btn.secondary:hover {
  background: #e2e2e2 !important;
}

@keyframes ipSlideFade {
  from {
    opacity: 0;
    transform: translateY(6px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@media (max-width: 480px) {
  .ip-onboarding-popup {
    max-width: 100% !important;
    padding: 5px 0 !important;
  }

  .ip-onboarding-progress-wrap {
    max-width: 92% !important;
    margin-bottom: 20px !important;
  }

  .ip-onboarding-slide h2 {
    font-size: 24px !important;
  }

  .ip-onboarding-slide p {
    font-size: 16px !important;
  }

  .ip-onboarding-main-img {
    width: 120px !important;
    height: 120px !important;
  }

  .ip-onboarding-icon {
    width: 62px !important;
    height: 62px !important;
  }

  .ip-info-box,
  .ip-warning-box,
  .ip-final-box {
    font-size: 15px !important;
    padding: 13px 15px !important;
  }

  .ip-onboarding-actions {
    flex-direction: column !important;
    gap: 10px !important;
  }

  .ip-onboarding-btn {
    width: 100% !important;
    min-width: 0 !important;
  }

  .ip-popup-hold .ip-hold-result-img {
    width: 180px !important;
    max-width: 180px !important;
  }

  .ip-popup-hold .ip-hold-result-title {
    font-size: 24px !important;
  }

  .ip-popup-hold .ip-hold-result-text {
    font-size: 16px !important;
  }

  #combatPopup .combat-main-img,
  #combatPopup .combat-result-img,
  #ipCombatDicePopup .ip-combat-main-img,
  #ipCombatDicePopup .ip-combat-result-img,
  #clickChallengePopup .cc-start-img,
  #clickChallengePopup .cc-result-img {
    max-width: 220px !important;
  }

  #combatPopup .combat-title,
  #combatPopup .combat-result-title,
  #ipCombatDicePopup .ip-combat-title,
  #ipCombatDicePopup .ip-combat-result-title,
  #clickChallengePopup .cc-result-title {
    font-size: 24px !important;
  }

  #clickChallengePopup .cc-result-text {
    font-size: 16px !important;
  }
}
</style>
<?php }, 9999);