<?php
if ( ! defined('ABSPATH') ) exit;

/**
 * phantom-catch.php
 * ------------------------------------------------------------
 * Java Minigame: Phantom Catch
 * Gegner: NullPointer Phantom
 * - Memory-/Reaktionsspiel
 * - Spieler merkt sich die null-Karte
 * - 3 Leben
 * - Start: 40 mögliche Punkte
 * - pro Fehler: -10 mögliche Punkte und -1 Leben
 * - bei 3 Fehlern: Niederlage
 * - pro User und Challenge nur einmal wertbar
 */

/* ============================
   NONCE SHORTCODE
============================ */
add_shortcode('phantom_catch_nonce', function () {
  if ( ! is_user_logged_in() ) {
    return '';
  }

  return '<span class="phantom-catch-nonce" data-nonce="' . esc_attr( wp_create_nonce('phantom_catch_result') ) . '" style="display:none;"></span>';
});


/* ============================
   PUNKTE HELPER
============================ */
function ip_phantom_catch_change_points($user_id, $points) {
  $user_id = (int) $user_id;
  $points  = (int) $points;

  if ( $user_id <= 0 || $points === 0 ) {
    return false;
  }

  $points_type = 'punkt';

  if ( $points > 0 ) {
    if ( function_exists('gamipress_award_points_to_user') ) {
      gamipress_award_points_to_user($user_id, $points, $points_type);
      return true;
    }

    return false;
  }

  if ( $points < 0 ) {
    $abs_points = abs($points);

    if ( function_exists('ip_gamipress_deduct_points') ) {
      ip_gamipress_deduct_points($user_id, $abs_points, $points_type);
      return true;
    }

    if ( function_exists('gamipress_award_points_to_user') ) {
      gamipress_award_points_to_user($user_id, $points, $points_type);
      return true;
    }

    return false;
  }

  return false;
}


/* ============================
   AJAX: PHANTOM CATCH RESULT
============================ */
add_action('wp_ajax_ip_phantom_catch_result', 'ip_phantom_catch_result_ajax');

function ip_phantom_catch_result_ajax() {
  if ( ! is_user_logged_in() ) {
    wp_send_json_error(array(
      'message' => 'not-logged-in'
    ));
  }

  $nonce = isset($_POST['nonce']) ? sanitize_text_field( wp_unslash($_POST['nonce']) ) : '';

  if ( ! wp_verify_nonce($nonce, 'phantom_catch_result') ) {
    wp_send_json_error(array(
      'message' => 'invalid-nonce'
    ));
  }

  $user_id   = get_current_user_id();
  $result    = isset($_POST['result']) ? sanitize_key( wp_unslash($_POST['result']) ) : '';
  $challenge = isset($_POST['challenge']) ? sanitize_key( wp_unslash($_POST['challenge']) ) : 'java_nullpointer_phantom_catch_1';

  if ( ! in_array($result, array('win', 'lose'), true) ) {
    wp_send_json_error(array(
      'message' => 'invalid-result'
    ));
  }

  if ( empty($challenge) ) {
    $challenge = 'java_nullpointer_phantom_catch_1';
  }

  $meta_key = '_ip_phantom_catch_done_' . $challenge;

  if ( get_user_meta($user_id, $meta_key, true) ) {
    wp_send_json_success(array(
      'already_done' => true,
      'points'       => 0,
      'message'      => 'already-rated'
    ));
  }

  $points = isset($_POST['points']) ? intval($_POST['points']) : 0;

  if ( $result === 'win' ) {
    if ( $points < 10 ) {
      $points = 10;
    }

    if ( $points > 40 ) {
      $points = 40;
    }
  } else {
    $points = 0;
  }

  if ( $points !== 0 ) {
    ip_phantom_catch_change_points($user_id, $points);
  }

  update_user_meta($user_id, $meta_key, array(
    'result' => $result,
    'points' => $points,
    'time'   => current_time('mysql')
  ));

  wp_send_json_success(array(
    'already_done' => false,
    'result'       => $result,
    'points'       => $points,
    'message'      => 'rated'
  ));
}


/* ============================
   FRONTEND JS + CSS
============================ */
add_action('wp_footer', function () { ?>
<script>
(function(){
  const AJAX_URL = '<?php echo esc_js( admin_url('admin-ajax.php') ); ?>';
  const PC_MEMORIZE_MS = 2300;

  const PC_ROUNDS = [
    {
      cards: [
        { name: 'player', value: 'new Player()', isNull: false },
        { name: 'enemy', value: 'null', isNull: true },
        { name: 'score', value: '100', isNull: false }
      ]
    },
    {
      cards: [
        { name: 'config', value: 'new Config()', isNull: false },
        { name: 'session', value: 'null', isNull: true },
        { name: 'items', value: 'new ArrayList<>()', isNull: false }
      ]
    },
    {
      cards: [
        { name: 'user', value: 'new User()', isNull: false },
        { name: 'profile', value: 'new Profile()', isNull: false },
        { name: 'email', value: 'null', isNull: true },
        { name: 'role', value: '"admin"', isNull: false }
      ]
    },
    {
      cards: [
        { name: 'connection', value: 'new Connection()', isNull: false },
        { name: 'request', value: 'new Request()', isNull: false },
        { name: 'token', value: 'null', isNull: true },
        { name: 'retryCount', value: '3', isNull: false }
      ]
    }
  ];

  function pcGetRoot(el){
    return el ? el.closest('#phantomCatchPopup') : null;
  }

  function pcGetNonce(root){
    const el = root ? root.querySelector('.phantom-catch-nonce') : null;
    return el ? (el.getAttribute('data-nonce') || '') : '';
  }

  function pcEscapeHtml(str){
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function pcShowPage(root, pageSelector){
    if (!root) return;

    root.querySelectorAll('.pc-page').forEach(function(page){
      page.style.display = 'none';
    });

    const pageToShow = root.querySelector(pageSelector);

    if (pageToShow) {
      pageToShow.style.display = 'block';
    }
  }

  function pcGetImage(root, result){
    if (!root) return '';

    if (result === 'win') {
      return root.getAttribute('data-pc-win-img') || '';
    }

    if (result === 'lose') {
      return root.getAttribute('data-pc-lose-img') || '';
    }

    return root.getAttribute('data-pc-start-img') || '';
  }

  function pcEnsureState(root){
    if (!root) return null;

    if (!root.__pcState) {
      root.__pcState = {
        step: 0,
        lives: 3,
        score: 40,
        fixed: 0,
        phase: 'idle',
        finished: false,
        sent: false,
        lock: false,
        timer: null
      };
    }

    return root.__pcState;
  }

  function pcSetText(root, selector, value){
    const el = root.querySelector(selector);
    if (el) el.textContent = String(value);
  }

  function pcUpdateStatus(root){
    const s = pcEnsureState(root);
    if (!s) return;

    pcSetText(root, '.pc-current-step', Math.min(s.step + 1, PC_ROUNDS.length));
    pcSetText(root, '.pc-total-steps', PC_ROUNDS.length);
    pcSetText(root, '.pc-lives', s.lives);
    pcSetText(root, '.pc-score', s.score);
  }

  function pcShuffle(arr){
    const copy = arr.slice();

    for (let i = copy.length - 1; i > 0; i--) {
      const j = Math.floor(Math.random() * (i + 1));
      const tmp = copy[i];
      copy[i] = copy[j];
      copy[j] = tmp;
    }

    return copy;
  }

  function pcRenderCards(root, reveal){
    const s = pcEnsureState(root);
    if (!s || s.finished) return;

    const round = PC_ROUNDS[s.step];
    const grid = root.querySelector('.pc-card-grid');

    if (!grid || !round) return;

    grid.innerHTML = '';

    const cards = pcShuffle(round.cards);

    cards.forEach(function(card){
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'pc-code-card';
      btn.setAttribute('data-pc-null', card.isNull ? '1' : '0');

      const valueHtml = reveal ? pcEscapeHtml(card.value) : '???';

      btn.innerHTML =
        '<div class="pc-card-name">' + pcEscapeHtml(card.name) + '</div>' +
        '<pre class="pc-card-code">' + pcEscapeHtml(card.name) + ' = ' + valueHtml + ';</pre>';

      if (reveal) {
        btn.disabled = true;
        btn.classList.add('pc-reveal-mode');
      } else {
        btn.disabled = false;
        btn.classList.add('pc-catch-mode');
      }

      grid.appendChild(btn);
    });
  }

  function pcStartMemorizePhase(root){
    const s = pcEnsureState(root);
    if (!s || s.finished) return;

    s.phase = 'memorize';
    s.lock = true;

    const feedback = root.querySelector('.pc-feedback');
    const fill = root.querySelector('.pc-timer-fill');

    if (feedback) {
      feedback.textContent = '';
      feedback.classList.remove('pc-good', 'pc-bad');
    }

    pcSetText(root, '.pc-phase-text', 'Einprägen: Wo versteckt sich null?');

    if (fill) {
      fill.style.transition = 'none';
      fill.style.width = '100%';

      setTimeout(function(){
        fill.style.transition = 'width ' + PC_MEMORIZE_MS + 'ms linear';
        fill.style.width = '0%';
      }, 30);
    }

    pcRenderCards(root, true);
    pcUpdateStatus(root);

    if (s.timer) {
      clearTimeout(s.timer);
    }

    s.timer = setTimeout(function(){
      pcStartCatchPhase(root);
    }, PC_MEMORIZE_MS);
  }

  function pcStartCatchPhase(root){
    const s = pcEnsureState(root);
    if (!s || s.finished) return;

    s.phase = 'catch';
    s.lock = false;

    pcSetText(root, '.pc-phase-text', 'Jetzt klicken: Welche Karte war null?');

    pcRenderCards(root, false);
    pcUpdateStatus(root);
  }

  function pcPostResult(root, result){
    const s = pcEnsureState(root);
    const nonce = pcGetNonce(root);
    const challenge = root.getAttribute('data-pc-challenge') || 'java_nullpointer_phantom_catch_1';
    const finalPoints = result === 'win' ? Math.max(10, Math.min(40, s.score)) : 0;

    const body = new URLSearchParams({
      action: 'ip_phantom_catch_result',
      nonce: nonce,
      result: result,
      challenge: challenge,
      points: String(finalPoints)
    });

    return fetch(AJAX_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
      body
    })
    .then(function(r){ return r.json(); })
    .catch(function(){
      return {
        success: false,
        data: {
          message: 'ajax-error'
        }
      };
    });
  }

  function pcShowResult(root, result, response){
    const s = pcEnsureState(root);
    if (!s) return;

    const img = root.querySelector('.pc-result-img');
    const text = root.querySelector('.pc-result-text');
    const points = root.querySelector('.pc-result-points');
    const fixedCount = root.querySelector('.pc-fixed-count');

    const data = response && response.data ? response.data : {};
    const alreadyDone = !!data.already_done;

    let earnedPoints = result === 'win' ? s.score : 0;

    if (typeof data.points !== 'undefined') {
      earnedPoints = parseInt(data.points, 10);
    }

    if (img) {
      img.src = pcGetImage(root, result);
      img.alt = result === 'win' ? 'Phantom Catch gewonnen' : 'Phantom Catch verloren';
      img.style.display = 'block';
    }

    if (text) {
      if (alreadyDone) {
        text.innerHTML = 'Diese Challenge wurde bereits gewertet.';
      } else if (result === 'win') {
        text.innerHTML = 'Du hast die null-Spuren gefunden und das NullPointer Phantom vertrieben.';
      } else {
        text.innerHTML = 'Das NullPointer Phantom war zu schnell. Es hat deinen Code erwischt.';
      }
    }

    if (points) {
      points.classList.remove('pc-win', 'pc-lose', 'pc-neutral');

      if (alreadyDone) {
        points.textContent = 'Bereits gewertet';
        points.classList.add('pc-neutral');
      } else if (earnedPoints > 0) {
        points.textContent = '+' + earnedPoints + ' Punkte';
        points.classList.add('pc-win');
      } else {
        points.textContent = '0 Punkte';
        points.classList.add('pc-neutral');
      }
    }

    if (fixedCount) {
      fixedCount.textContent = s.fixed + ' von ' + PC_ROUNDS.length;
    }

    pcShowPage(root, '.pc-page-result');
  }

  function pcFinish(root, result){
    const s = pcEnsureState(root);
    if (!s || s.finished) return;

    s.finished = true;
    s.lock = true;

    if (s.timer) {
      clearTimeout(s.timer);
      s.timer = null;
    }

    if (s.sent) return;
    s.sent = true;

    pcPostResult(root, result).then(function(response){
      pcShowResult(root, result, response);
    });
  }

  function pcHandleCardClick(btn){
    const root = pcGetRoot(btn);
    if (!root) return;

    const s = pcEnsureState(root);
    if (!s || s.finished || s.lock || s.phase !== 'catch') return;

    s.lock = true;

    const isNull = btn.getAttribute('data-pc-null') === '1';
    const feedback = root.querySelector('.pc-feedback');

    root.querySelectorAll('.pc-code-card').forEach(function(cardBtn){
      cardBtn.disabled = true;

      if (cardBtn.getAttribute('data-pc-null') === '1') {
        cardBtn.classList.add('pc-correct-card');
      }
    });

    if (isNull) {
      s.fixed++;

      btn.classList.add('pc-picked-correct');

      if (feedback) {
        feedback.textContent = 'Gefangen! Du hast die null-Stelle gefunden.';
        feedback.classList.remove('pc-bad');
        feedback.classList.add('pc-good');
      }

      root.classList.add('pc-hit');

      setTimeout(function(){
        root.classList.remove('pc-hit');
      }, 250);

      s.step++;

      pcUpdateStatus(root);

      if (s.step >= PC_ROUNDS.length) {
        setTimeout(function(){
          pcFinish(root, 'win');
        }, 800);
        return;
      }

      setTimeout(function(){
        pcStartMemorizePhase(root);
      }, 950);

      return;
    }

    s.lives--;
    s.score = Math.max(0, s.score - 10);

    btn.classList.add('pc-picked-wrong');

    if (feedback) {
      feedback.textContent = 'Falsch. Das Phantom hat dich getäuscht. -10 mögliche Punkte.';
      feedback.classList.remove('pc-good');
      feedback.classList.add('pc-bad');
    }

    root.classList.add('pc-shake');

    setTimeout(function(){
      root.classList.remove('pc-shake');
    }, 350);

    pcUpdateStatus(root);

    if (s.lives <= 0) {
      setTimeout(function(){
        pcFinish(root, 'lose');
      }, 850);
      return;
    }

    setTimeout(function(){
      pcStartMemorizePhase(root);
    }, 1050);
  }

  function pcStartGame(root){
    root.__pcState = {
      step: 0,
      lives: 3,
      score: 40,
      fixed: 0,
      phase: 'rules',
      finished: false,
      sent: false,
      lock: true,
      timer: null
    };

    const ruleScreen = root.querySelector('.pc-rule-screen');
    const playScreen = root.querySelector('.pc-play-screen');

    if (ruleScreen) {
      ruleScreen.style.display = 'block';
    }

    if (playScreen) {
      playScreen.style.display = 'none';
    }

    pcShowPage(root, '.pc-page-game');
    pcUpdateStatus(root);
  }

  function pcBeginRealGame(root){
    const s = pcEnsureState(root);
    if (!s || s.finished) return;

    const ruleScreen = root.querySelector('.pc-rule-screen');
    const playScreen = root.querySelector('.pc-play-screen');

    if (ruleScreen) {
      ruleScreen.style.display = 'none';
    }

    if (playScreen) {
      playScreen.style.display = 'block';
    }

    s.phase = 'idle';
    s.lock = false;

    pcStartMemorizePhase(root);
  }

  function pcInit(root){
    if (!root || root.dataset.pcPrepared === '1') return;

    const startImg = root.querySelector('.pc-main-img');
    const startImgUrl = root.getAttribute('data-pc-start-img') || '';

    if (startImg && startImgUrl) {
      startImg.src = startImgUrl;
    }

    pcShowPage(root, '.pc-page-start');
    root.dataset.pcPrepared = '1';
  }

  function pcPrepareAll(){
    document.querySelectorAll('#phantomCatchPopup').forEach(function(root){
      pcInit(root);
    });
  }

  function pcClosePopup(){
    if (typeof window.closeAllGamipressPopups === 'function') {
      try {
        window.closeAllGamipressPopups();
        return;
      } catch(e){}
    }

    const closeBtn = document.querySelector('.mfp-close, .pum-close, .dialog-close-button, .lp-button-close, .thim-popup__close');

    if (closeBtn) {
      try {
        closeBtn.click();
        return;
      } catch(e){}
    }
  }

  document.addEventListener('click', function(e){
    const startBtn = e.target.closest('.pc-start-btn');

    if (startBtn) {
      e.preventDefault();
      e.stopPropagation();

      const root = pcGetRoot(startBtn);
      if (!root) return;

      pcStartGame(root);
      return;
    }

    const realStartBtn = e.target.closest('.pc-real-start-btn');

    if (realStartBtn) {
      e.preventDefault();
      e.stopPropagation();

      const root = pcGetRoot(realStartBtn);
      if (!root) return;

      pcBeginRealGame(root);
      return;
    }

    const cardBtn = e.target.closest('.pc-code-card');

    if (cardBtn) {
      e.preventDefault();
      e.stopPropagation();

      pcHandleCardClick(cardBtn);
      return;
    }

    const closeBtn = e.target.closest('.pc-close-btn');

    if (closeBtn) {
      e.preventDefault();
      e.stopPropagation();

      pcClosePopup();
      return;
    }
  });

  pcPrepareAll();

  const observer = new MutationObserver(function(){
    pcPrepareAll();
  });

  observer.observe(document.body, {
    childList: true,
    subtree: true
  });

})();
</script>

<style>
/* ============================
   PHANTOM CATCH POPUP
============================ */
#phantomCatchPopup {
  max-width: 720px !important;
  margin: 0 auto !important;
  padding: 14px 10px 4px !important;
  text-align: center !important;
  color: #111 !important;
  font-family: 'Nunito Sans', Arial, sans-serif !important;
}

#phantomCatchPopup * {
  box-sizing: border-box !important;
}

#phantomCatchPopup .pc-main-img,
#phantomCatchPopup .pc-result-img {
  display: block !important;
  width: 220px !important;
  max-width: 220px !important;
  height: auto !important;
  max-height: 30vh !important;
  object-fit: contain !important;
  margin: 0 auto 14px !important;
}

#phantomCatchPopup .pc-title {
  margin: 0 auto 14px !important;
  font-size: 30px !important;
  line-height: 1.15 !important;
  font-weight: 900 !important;
  color: #f9b000 !important;
  text-align: center !important;
}

#phantomCatchPopup .pc-text,
#phantomCatchPopup .pc-task-text,
#phantomCatchPopup .pc-result-text,
#phantomCatchPopup .pc-feedback {
  max-width: 590px !important;
  margin: 0 auto 14px !important;
  font-size: 17px !important;
  line-height: 1.5 !important;
  font-weight: 500 !important;
  color: #111 !important;
  text-align: center !important;
}

#phantomCatchPopup .pc-task-text {
  font-weight: 800 !important;
}

#phantomCatchPopup .pc-feedback {
  min-height: 24px !important;
  font-weight: 900 !important;
}

#phantomCatchPopup .pc-feedback.pc-good {
  color: #137333 !important;
}

#phantomCatchPopup .pc-feedback.pc-bad {
  color: #b3261e !important;
}

#phantomCatchPopup .pc-actions {
  margin-top: 18px !important;
  text-align: center !important;
}

#phantomCatchPopup .pc-btn {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  width: auto !important;
  min-width: 120px !important;
  height: 42px !important;
  min-height: 42px !important;
  max-height: 42px !important;
  padding: 0 24px !important;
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

#phantomCatchPopup .pc-rule-screen {
  max-width: 590px !important;
  margin: 0 auto !important;
  text-align: center !important;
}

#phantomCatchPopup .pc-play-screen {
  text-align: center !important;
}

#phantomCatchPopup .pc-game-top {
  display: flex !important;
  justify-content: center !important;
  gap: 12px !important;
  flex-wrap: wrap !important;
  margin: 0 auto 16px !important;
  max-width: 620px !important;
}

#phantomCatchPopup .pc-status-card {
  background: #fff7df !important;
  border: 1px solid rgba(249,176,0,.55) !important;
  padding: 10px 12px !important;
  min-width: 150px !important;
}

#phantomCatchPopup .pc-status-label {
  font-size: 12px !important;
  font-weight: 900 !important;
  color: #555 !important;
  margin-bottom: 6px !important;
  text-transform: uppercase !important;
}

#phantomCatchPopup .pc-round,
#phantomCatchPopup .pc-lives,
#phantomCatchPopup .pc-score {
  font-size: 28px !important;
  font-weight: 900 !important;
  color: #111 !important;
  line-height: 1 !important;
}

#phantomCatchPopup .pc-timer-wrap {
  max-width: 520px !important;
  margin: 0 auto 16px !important;
}

#phantomCatchPopup .pc-timer-bar {
  height: 9px !important;
  background: #e2e2e2 !important;
  overflow: hidden !important;
  border-radius: 999px !important;
  margin-bottom: 7px !important;
}

#phantomCatchPopup .pc-timer-fill {
  display: block !important;
  height: 100% !important;
  width: 100%;
  background: #f9b000 !important;
  border-radius: 999px !important;
}

#phantomCatchPopup .pc-phase-text {
  font-size: 14px !important;
  font-weight: 900 !important;
  color: #111 !important;
}

#phantomCatchPopup .pc-card-grid {
  display: grid !important;
  grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
  gap: 12px !important;
  max-width: 640px !important;
  margin: 0 auto 16px !important;
}

#phantomCatchPopup .pc-code-card {
  display: block !important;
  width: 100% !important;
  min-height: 112px !important;
  padding: 12px !important;
  background: #ffffff !important;
  color: #111 !important;
  border: 2px solid #111 !important;
  border-radius: 10px !important;
  cursor: pointer !important;
  text-align: left !important;
  box-shadow: 0 5px 0 rgba(0,0,0,.13) !important;
  transition: transform .12s ease, background .12s ease, border-color .12s ease !important;
}

#phantomCatchPopup .pc-code-card:hover:not(:disabled) {
  transform: translateY(-2px) !important;
  background: #fff7df !important;
  border-color: #f9b000 !important;
}

#phantomCatchPopup .pc-code-card:disabled {
  cursor: default !important;
}

#phantomCatchPopup .pc-card-name {
  font-size: 13px !important;
  font-weight: 900 !important;
  color: #f9b000 !important;
  margin-bottom: 8px !important;
  text-transform: uppercase !important;
}

#phantomCatchPopup .pc-card-code {
  margin: 0 !important;
  white-space: pre-wrap !important;
  color: #111 !important;
  background: #f7f7f7 !important;
  border: 1px solid #ddd !important;
  padding: 9px !important;
  font-family: Consolas, Monaco, monospace !important;
  font-size: 14px !important;
  line-height: 1.35 !important;
}

#phantomCatchPopup .pc-correct-card {
  border-color: #137333 !important;
  background: #effaf2 !important;
}

#phantomCatchPopup .pc-picked-correct {
  background: #e7f7eb !important;
  border-color: #137333 !important;
}

#phantomCatchPopup .pc-picked-wrong {
  background: #fff0f0 !important;
  border-color: #b3261e !important;
}

#phantomCatchPopup .pc-result-box {
  max-width: 260px !important;
  margin: 14px auto 0 !important;
  padding: 12px 14px !important;
  background: #f7f7f7 !important;
  border: 1px solid #dddddd !important;
  text-align: center !important;
  font-weight: 900 !important;
}

#phantomCatchPopup .pc-result-points {
  display: inline-block !important;
  font-size: 20px !important;
  font-weight: 900 !important;
  color: #111 !important;
}

#phantomCatchPopup .pc-result-points.pc-win {
  color: #137333 !important;
}

#phantomCatchPopup .pc-result-points.pc-lose {
  color: #b3261e !important;
}

#phantomCatchPopup .pc-result-points.pc-neutral {
  color: #111 !important;
}

#phantomCatchPopup .pc-result-summary {
  max-width: 360px !important;
  margin: 16px auto 0 !important;
  padding: 12px 14px !important;
  background: #fff7df !important;
  border: 1px solid rgba(249,176,0,.55) !important;
}

#phantomCatchPopup .pc-label {
  font-size: 13px !important;
  font-weight: 900 !important;
  color: #555 !important;
  margin-bottom: 4px !important;
}

#phantomCatchPopup .pc-fixed-count {
  font-size: 18px !important;
  font-weight: 900 !important;
  color: #111 !important;
}

#phantomCatchPopup.pc-shake .pc-card-grid {
  animation: pcShake .28s ease-in-out !important;
}

#phantomCatchPopup.pc-hit .pc-card-grid {
  animation: pcHit .25s ease-in-out !important;
}

@keyframes pcShake {
  0% { transform: translateX(0); }
  25% { transform: translateX(-7px); }
  50% { transform: translateX(7px); }
  75% { transform: translateX(-4px); }
  100% { transform: translateX(0); }
}

@keyframes pcHit {
  0% { transform: scale(1); }
  50% { transform: scale(1.015); }
  100% { transform: scale(1); }
}

@media (max-width: 560px) {
  #phantomCatchPopup {
    max-width: 100% !important;
    padding: 8px 0 4px !important;
  }

  #phantomCatchPopup .pc-main-img,
  #phantomCatchPopup .pc-result-img {
    width: 180px !important;
    max-width: 180px !important;
  }

  #phantomCatchPopup .pc-title {
    font-size: 24px !important;
  }

  #phantomCatchPopup .pc-text,
  #phantomCatchPopup .pc-task-text,
  #phantomCatchPopup .pc-result-text,
  #phantomCatchPopup .pc-feedback {
    font-size: 15px !important;
  }

  #phantomCatchPopup .pc-card-grid {
    grid-template-columns: 1fr !important;
  }

  #phantomCatchPopup .pc-card-code {
    font-size: 13px !important;
  }
}
</style>
<?php }, 9999);