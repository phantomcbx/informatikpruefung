<?php
if ( ! defined('ABSPATH') ) exit;

/**
 * indent-escape.php
 * ------------------------------------------------------------
 * Python Minigame: Indent Escape
 * Gegner: Indentation Imp
 * - Spieler korrigiert Python-Einrückungen
 * - 3 Leben
 * - Start: 40 mögliche Punkte
 * - pro Fehler: -10 mögliche Punkte und -1 Leben
 * - bei 3 Fehlern: Niederlage
 * - pro User und Challenge nur einmal wertbar
 */

/* ============================
   NONCE SHORTCODE
============================ */
add_shortcode('indent_escape_nonce', function () {
  if ( ! is_user_logged_in() ) {
    return '';
  }

  return '<span class="indent-escape-nonce" data-nonce="' . esc_attr( wp_create_nonce('indent_escape_result') ) . '" style="display:none;"></span>';
});


/* ============================
   PUNKTE HELPER
============================ */
function ip_indent_escape_change_points($user_id, $points) {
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
   AJAX: INDENT ESCAPE RESULT
============================ */
add_action('wp_ajax_ip_indent_escape_result', 'ip_indent_escape_result_ajax');

function ip_indent_escape_result_ajax() {
  if ( ! is_user_logged_in() ) {
    wp_send_json_error(array(
      'message' => 'not-logged-in'
    ));
  }

  $nonce = isset($_POST['nonce']) ? sanitize_text_field( wp_unslash($_POST['nonce']) ) : '';

  if ( ! wp_verify_nonce($nonce, 'indent_escape_result') ) {
    wp_send_json_error(array(
      'message' => 'invalid-nonce'
    ));
  }

  $user_id   = get_current_user_id();
  $result    = isset($_POST['result']) ? sanitize_key( wp_unslash($_POST['result']) ) : '';
  $challenge = isset($_POST['challenge']) ? sanitize_key( wp_unslash($_POST['challenge']) ) : 'python_indentation_imp_escape_1';

  if ( ! in_array($result, array('win', 'lose'), true) ) {
    wp_send_json_error(array(
      'message' => 'invalid-result'
    ));
  }

  if ( empty($challenge) ) {
    $challenge = 'python_indentation_imp_escape_1';
  }

  $meta_key = '_ip_indent_escape_done_' . $challenge;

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
    ip_indent_escape_change_points($user_id, $points);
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
  const IE_SUCCESS_DELAY_MS = 1800;
  const IE_FAIL_DELAY_MS = 1800;

  const IE_ROUNDS = [
    {
      task: 'Repariere die Einrückung der if-else-Bedingung.',
      hint: 'Logik: print("Bestanden") gehört in den if-Block. print("Nicht bestanden") gehört in den else-Block.',
      success: 'Sehr gut. Die beiden Ausgaben stehen jetzt in den passenden Blöcken.',
      lines: [
        { text: 'punkte = 42', indent: 0, correct: 0, locked: false },
        { text: 'if punkte >= 50:', indent: 0, correct: 0, locked: false },
        { text: 'print("Bestanden")', indent: 0, correct: 1, locked: false },
        { text: 'else:', indent: 0, correct: 0, locked: false },
        { text: 'print("Nicht bestanden")', indent: 0, correct: 1, locked: false }
      ]
    },
    {
      task: 'Repariere die for-Schleife.',
      hint: 'Logik: print(name) soll für jeden Namen ausgeführt werden. print("Fertig") soll erst nach der Schleife kommen.',
      success: 'Richtig. Die Schleife gibt jetzt jeden Namen aus und meldet danach Fertig.',
      lines: [
        { text: 'namen = ["Alex", "Mira", "Tom"]', indent: 0, correct: 0, locked: false },
        { text: 'for name in namen:', indent: 0, correct: 0, locked: false },
        { text: 'print(name)', indent: 0, correct: 1, locked: false },
        { text: 'print("Fertig")', indent: 0, correct: 0, locked: false }
      ]
    },
    {
      task: 'Repariere die Einrückung von Schleife und Bedingung.',
      hint: 'Logik: Die if-Abfrage gehört in die for-Schleife. Die Ausgabe "Bestanden" gehört in den if-Block. Die Ausgabe "Prüfung fertig" kommt erst ganz am Ende.',
      success: 'Stark. Die Schleife prüft jetzt jeden Punktestand und gibt nur bei mindestens 50 Punkten eine Meldung aus.',
      lines: [
        { text: 'punkte_liste = [80, 40, 70]', indent: 0, correct: 0, locked: false },
        { text: 'for punkte in punkte_liste:', indent: 0, correct: 0, locked: false },
        { text: 'if punkte >= 50:', indent: 0, correct: 1, locked: false },
        { text: 'print("Bestanden")', indent: 0, correct: 2, locked: false },
        { text: 'print("Prüfung fertig")', indent: 0, correct: 0, locked: false }
      ]
    }
  ];

  function ieGetRoot(el){
    return el ? el.closest('#indentEscapePopup') : null;
  }

  function ieGetNonce(root){
    const el = root ? root.querySelector('.indent-escape-nonce') : null;
    return el ? (el.getAttribute('data-nonce') || '') : '';
  }

  function ieEscapeHtml(str){
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function ieShowPage(root, pageSelector){
    if (!root) return;

    root.querySelectorAll('.ie-page').forEach(function(page){
      page.style.display = 'none';
    });

    const pageToShow = root.querySelector(pageSelector);

    if (pageToShow) {
      pageToShow.style.display = 'block';
    }
  }

  function ieGetImage(root, result){
    if (!root) return '';

    if (result === 'win') {
      return root.getAttribute('data-ie-win-img') || '';
    }

    if (result === 'lose') {
      return root.getAttribute('data-ie-lose-img') || '';
    }

    return root.getAttribute('data-ie-start-img') || '';
  }

  function ieEnsureState(root){
    if (!root) return null;

    if (!root.__ieState) {
      root.__ieState = {
        step: 0,
        lives: 3,
        score: 40,
        fixed: 0,
        finished: false,
        sent: false,
        locked: false,
        lines: []
      };
    }

    return root.__ieState;
  }

  function ieSetText(root, selector, value){
    const el = root.querySelector(selector);
    if (el) el.textContent = String(value);
  }

  function ieUpdateStatus(root){
    const s = ieEnsureState(root);
    if (!s) return;

    ieSetText(root, '.ie-current-step', Math.min(s.step + 1, IE_ROUNDS.length));
    ieSetText(root, '.ie-total-steps', IE_ROUNDS.length);
    ieSetText(root, '.ie-lives', s.lives);
    ieSetText(root, '.ie-score', s.score);
  }

  function ieRenderLines(root){
    const s = ieEnsureState(root);
    if (!s || s.finished) return;

    const wrap = root.querySelector('.ie-code-lines');
    if (!wrap) return;

    wrap.innerHTML = '';

    s.lines.forEach(function(line, index){
      const row = document.createElement('div');
      row.className = 'ie-code-row';
      row.setAttribute('data-ie-line-index', String(index));

      const controls = document.createElement('div');
      controls.className = 'ie-indent-controls';

      const outBtn = document.createElement('button');
      outBtn.type = 'button';
      outBtn.className = 'ie-indent-btn ie-indent-minus';
      outBtn.setAttribute('data-ie-dir', '-1');
      outBtn.setAttribute('data-ie-line-index', String(index));
      outBtn.textContent = '−';

      const inBtn = document.createElement('button');
      inBtn.type = 'button';
      inBtn.className = 'ie-indent-btn ie-indent-plus';
      inBtn.setAttribute('data-ie-dir', '1');
      inBtn.setAttribute('data-ie-line-index', String(index));
      inBtn.textContent = '+';

      if (s.locked) {
        outBtn.disabled = true;
        inBtn.disabled = true;
      }

      controls.appendChild(outBtn);
      controls.appendChild(inBtn);

      const code = document.createElement('pre');
      code.className = 'ie-code-line';
      code.style.paddingLeft = (line.indent * 28 + 10) + 'px';
      code.innerHTML =
        '<span class="ie-indent-level">Ebene ' + line.indent + '</span>' +
        ieEscapeHtml(line.text);

      row.appendChild(controls);
      row.appendChild(code);

      wrap.appendChild(row);
    });
  }

  function ieRenderRound(root){
    const s = ieEnsureState(root);
    if (!s || s.finished) return;

    const round = IE_ROUNDS[s.step];
    if (!round) return;

    s.locked = false;

    s.lines = round.lines.map(function(line){
      return {
        text: line.text,
        indent: line.indent,
        correct: line.correct,
        locked: !!line.locked
      };
    });

    const feedback = root.querySelector('.ie-feedback');

    if (feedback) {
      feedback.textContent = '';
      feedback.classList.remove('ie-good', 'ie-bad');
    }

    ieSetText(root, '.ie-task-text', round.task);
    ieSetText(root, '.ie-round-hint', round.hint || '');
    ieUpdateStatus(root);
    ieRenderLines(root);
  }

  function ieChangeIndent(root, index, dir){
    const s = ieEnsureState(root);
    if (!s || s.finished || s.locked) return;

    const line = s.lines[index];
    if (!line || line.locked) return;

    line.indent = Math.max(0, Math.min(3, line.indent + dir));

    ieRenderLines(root);
  }

  function ieRoundIsCorrect(root){
    const s = ieEnsureState(root);
    if (!s || !s.lines.length) return false;

    return s.lines.every(function(line){
      return line.indent === line.correct;
    });
  }

  function iePostResult(root, result){
    const s = ieEnsureState(root);
    const nonce = ieGetNonce(root);
    const challenge = root.getAttribute('data-ie-challenge') || 'python_indentation_imp_escape_1';
    const finalPoints = result === 'win' ? Math.max(10, Math.min(40, s.score)) : 0;

    const body = new URLSearchParams({
      action: 'ip_indent_escape_result',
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

  function ieShowResult(root, result, response){
    const s = ieEnsureState(root);
    if (!s) return;

    const img = root.querySelector('.ie-result-img');
    const text = root.querySelector('.ie-result-text');
    const points = root.querySelector('.ie-result-points');
    const fixedCount = root.querySelector('.ie-fixed-count');

    const data = response && response.data ? response.data : {};
    const alreadyDone = !!data.already_done;

    let earnedPoints = result === 'win' ? s.score : 0;

    if (typeof data.points !== 'undefined') {
      earnedPoints = parseInt(data.points, 10);
    }

    if (img) {
      img.src = ieGetImage(root, result);
      img.alt = result === 'win' ? 'Indent Escape gewonnen' : 'Indent Escape verloren';
      img.style.display = 'block';
    }

    if (text) {
      if (alreadyDone) {
        text.innerHTML = 'Diese Challenge wurde bereits gewertet.';
      } else if (result === 'win') {
        text.innerHTML = 'Du hast die Python-Einrückungen repariert und den Indentation Imp vertrieben.';
      } else {
        text.innerHTML = 'Der Indentation Imp hat den Code weiter verdreht. Dieses Mal hat er gewonnen.';
      }
    }

    if (points) {
      points.classList.remove('ie-win', 'ie-lose', 'ie-neutral');

      if (alreadyDone) {
        points.textContent = 'Bereits gewertet';
        points.classList.add('ie-neutral');
      } else if (earnedPoints > 0) {
        points.textContent = '+' + earnedPoints + ' Punkte';
        points.classList.add('ie-win');
      } else {
        points.textContent = '0 Punkte';
        points.classList.add('ie-neutral');
      }
    }

    if (fixedCount) {
      fixedCount.textContent = s.fixed + ' von ' + IE_ROUNDS.length;
    }

    ieShowPage(root, '.ie-page-result');
  }

  function ieFinish(root, result){
    const s = ieEnsureState(root);
    if (!s || s.finished) return;

    s.finished = true;

    if (s.sent) return;
    s.sent = true;

    iePostResult(root, result).then(function(response){
      ieShowResult(root, result, response);
    });
  }

  function ieRunCode(root){
    const s = ieEnsureState(root);
    if (!s || s.finished || s.locked) return;

    s.locked = true;
    ieRenderLines(root);

    const feedback = root.querySelector('.ie-feedback');
    const round = IE_ROUNDS[s.step];

    if (ieRoundIsCorrect(root)) {
      s.fixed++;

      if (feedback) {
        feedback.textContent = round && round.success ? round.success : 'Der Code läuft wieder.';
        feedback.classList.remove('ie-bad');
        feedback.classList.add('ie-good');
      }

      root.classList.add('ie-hit');

      setTimeout(function(){
        root.classList.remove('ie-hit');
      }, 250);

      s.step++;
      ieUpdateStatus(root);

      if (s.step >= IE_ROUNDS.length) {
        setTimeout(function(){
          ieFinish(root, 'win');
        }, IE_SUCCESS_DELAY_MS);
        return;
      }

      setTimeout(function(){
        ieRenderRound(root);
      }, IE_SUCCESS_DELAY_MS);

      return;
    }

    s.lives--;
    s.score = Math.max(0, s.score - 10);

    if (feedback) {
      feedback.textContent = 'Der Code läuft noch nicht. Prüfe, welche Zeilen in welchen Block gehören. -10 mögliche Punkte.';
      feedback.classList.remove('ie-good');
      feedback.classList.add('ie-bad');
    }

    root.classList.add('ie-shake');

    setTimeout(function(){
      root.classList.remove('ie-shake');
    }, 350);

    ieUpdateStatus(root);

    if (s.lives <= 0) {
      setTimeout(function(){
        ieFinish(root, 'lose');
      }, IE_FAIL_DELAY_MS);
      return;
    }

    setTimeout(function(){
      s.locked = false;
      ieRenderLines(root);
    }, IE_FAIL_DELAY_MS);
  }

  function ieStartGame(root){
    root.__ieState = {
      step: 0,
      lives: 3,
      score: 40,
      fixed: 0,
      finished: false,
      sent: false,
      locked: false,
      lines: []
    };

    const ruleScreen = root.querySelector('.ie-rule-screen');
    const playScreen = root.querySelector('.ie-play-screen');

    if (ruleScreen) {
      ruleScreen.style.display = 'block';
    }

    if (playScreen) {
      playScreen.style.display = 'none';
    }

    ieShowPage(root, '.ie-page-game');
    ieUpdateStatus(root);
  }

  function ieBeginRealGame(root){
    const s = ieEnsureState(root);
    if (!s || s.finished) return;

    const ruleScreen = root.querySelector('.ie-rule-screen');
    const playScreen = root.querySelector('.ie-play-screen');

    if (ruleScreen) {
      ruleScreen.style.display = 'none';
    }

    if (playScreen) {
      playScreen.style.display = 'block';
    }

    ieRenderRound(root);
  }

  function ieInit(root){
    if (!root || root.dataset.iePrepared === '1') return;

    const startImg = root.querySelector('.ie-main-img');
    const startImgUrl = root.getAttribute('data-ie-start-img') || '';

    if (startImg && startImgUrl) {
      startImg.src = startImgUrl;
    }

    const resultImg = root.querySelector('.ie-result-img');

    if (resultImg && startImgUrl) {
      resultImg.src = startImgUrl;
      resultImg.alt = 'Indentation Imp';
    }

    ieShowPage(root, '.ie-page-start');
    root.dataset.iePrepared = '1';
  }

  function iePrepareAll(){
    document.querySelectorAll('#indentEscapePopup').forEach(function(root){
      ieInit(root);
    });
  }

  function ieClosePopup(){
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
    const startBtn = e.target.closest('.ie-start-btn');

    if (startBtn) {
      e.preventDefault();
      e.stopPropagation();

      const root = ieGetRoot(startBtn);
      if (!root) return;

      ieStartGame(root);
      return;
    }

    const realStartBtn = e.target.closest('.ie-real-start-btn');

    if (realStartBtn) {
      e.preventDefault();
      e.stopPropagation();

      const root = ieGetRoot(realStartBtn);
      if (!root) return;

      ieBeginRealGame(root);
      return;
    }

    const indentBtn = e.target.closest('.ie-indent-btn');

    if (indentBtn) {
      e.preventDefault();
      e.stopPropagation();

      const root = ieGetRoot(indentBtn);
      if (!root) return;

      const index = parseInt(indentBtn.getAttribute('data-ie-line-index'), 10);
      const dir = parseInt(indentBtn.getAttribute('data-ie-dir'), 10);

      if (!isNaN(index) && !isNaN(dir)) {
        ieChangeIndent(root, index, dir);
      }

      return;
    }

    const runBtn = e.target.closest('.ie-run-btn');

    if (runBtn) {
      e.preventDefault();
      e.stopPropagation();

      const root = ieGetRoot(runBtn);
      if (!root) return;

      ieRunCode(root);
      return;
    }

    const closeBtn = e.target.closest('.ie-close-btn');

    if (closeBtn) {
      e.preventDefault();
      e.stopPropagation();

      ieClosePopup();
      return;
    }
  });

  iePrepareAll();

  const observer = new MutationObserver(function(){
    iePrepareAll();
  });

  observer.observe(document.body, {
    childList: true,
    subtree: true
  });

})();
</script>

<style>
/* ============================
   INDENT ESCAPE POPUP
============================ */
#indentEscapePopup {
  max-width: 760px !important;
  margin: 0 auto !important;
  padding: 14px 10px 4px !important;
  text-align: center !important;
  color: #111 !important;
  font-family: 'Nunito Sans', Arial, sans-serif !important;
}

#indentEscapePopup * {
  box-sizing: border-box !important;
}

#indentEscapePopup .ie-main-img,
#indentEscapePopup .ie-result-img {
  display: block !important;
  width: 220px !important;
  max-width: 220px !important;
  height: auto !important;
  max-height: 30vh !important;
  object-fit: contain !important;
  margin: 0 auto 14px !important;
}

#indentEscapePopup .ie-title {
  margin: 0 auto 14px !important;
  font-size: 30px !important;
  line-height: 1.15 !important;
  font-weight: 900 !important;
  color: #f9b000 !important;
  text-align: center !important;
}

#indentEscapePopup .ie-text,
#indentEscapePopup .ie-task-text,
#indentEscapePopup .ie-result-text,
#indentEscapePopup .ie-feedback {
  max-width: 620px !important;
  margin: 0 auto 14px !important;
  font-size: 17px !important;
  line-height: 1.5 !important;
  font-weight: 500 !important;
  color: #111 !important;
  text-align: center !important;
}

#indentEscapePopup .ie-task-text {
  font-weight: 800 !important;
}

#indentEscapePopup .ie-round-hint {
  max-width: 620px !important;
  margin: 0 auto 16px !important;
  padding: 10px 14px !important;
  background: #fff7df !important;
  border: 1px solid rgba(249,176,0,.55) !important;
  color: #111 !important;
  font-size: 15px !important;
  line-height: 1.45 !important;
  font-weight: 700 !important;
  text-align: center !important;
}

#indentEscapePopup .ie-feedback {
  min-height: 28px !important;
  font-weight: 900 !important;
  padding-top: 4px !important;
}

#indentEscapePopup .ie-feedback.ie-good {
  color: #137333 !important;
}

#indentEscapePopup .ie-feedback.ie-bad {
  color: #b3261e !important;
}

#indentEscapePopup .ie-actions {
  margin-top: 18px !important;
  text-align: center !important;
}

#indentEscapePopup .ie-btn {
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

#indentEscapePopup .ie-rule-screen,
#indentEscapePopup .ie-play-screen {
  max-width: 660px !important;
  margin: 0 auto !important;
  text-align: center !important;
}

#indentEscapePopup .ie-game-top {
  display: flex !important;
  justify-content: center !important;
  gap: 12px !important;
  flex-wrap: wrap !important;
  margin: 0 auto 16px !important;
  max-width: 640px !important;
}

#indentEscapePopup .ie-status-card {
  background: #fff7df !important;
  border: 1px solid rgba(249,176,0,.55) !important;
  padding: 10px 12px !important;
  min-width: 150px !important;
}

#indentEscapePopup .ie-status-label {
  font-size: 12px !important;
  font-weight: 900 !important;
  color: #555 !important;
  margin-bottom: 6px !important;
  text-transform: uppercase !important;
}

#indentEscapePopup .ie-round,
#indentEscapePopup .ie-lives,
#indentEscapePopup .ie-score {
  font-size: 28px !important;
  font-weight: 900 !important;
  color: #111 !important;
  line-height: 1 !important;
}

#indentEscapePopup .ie-code-lab {
  max-width: 680px !important;
  margin: 0 auto 16px !important;
  border: 2px solid #111 !important;
  background: #fff !important;
  box-shadow: 0 6px 0 rgba(0,0,0,.13) !important;
  text-align: left !important;
}

#indentEscapePopup .ie-code-header {
  background: #111 !important;
  color: #f9b000 !important;
  font-size: 14px !important;
  font-weight: 900 !important;
  padding: 9px 12px !important;
  text-align: left !important;
}

#indentEscapePopup .ie-code-lines {
  padding: 12px !important;
  background: #f7f7f7 !important;
}

#indentEscapePopup .ie-code-row {
  display: grid !important;
  grid-template-columns: 82px 1fr !important;
  gap: 8px !important;
  align-items: stretch !important;
  margin-bottom: 8px !important;
}

#indentEscapePopup .ie-code-row:last-child {
  margin-bottom: 0 !important;
}

#indentEscapePopup .ie-indent-controls {
  display: flex !important;
  gap: 6px !important;
  align-items: center !important;
  justify-content: center !important;
}

#indentEscapePopup .ie-indent-btn {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  width: 34px !important;
  height: 34px !important;
  min-width: 34px !important;
  min-height: 34px !important;
  border: 0 !important;
  background: #f9b000 !important;
  color: #111 !important;
  font-size: 20px !important;
  font-weight: 900 !important;
  cursor: pointer !important;
  border-radius: 0 !important;
  line-height: 1 !important;
}

#indentEscapePopup .ie-indent-btn:disabled {
  opacity: .55 !important;
  cursor: default !important;
}

#indentEscapePopup .ie-code-line {
  margin: 0 !important;
  min-height: 38px !important;
  display: flex !important;
  align-items: center !important;
  background: #ffffff !important;
  border: 1px solid #dddddd !important;
  color: #111 !important;
  font-family: Consolas, Monaco, monospace !important;
  font-size: 14px !important;
  line-height: 1.35 !important;
  white-space: pre-wrap !important;
  transition: padding-left .15s ease !important;
}

#indentEscapePopup .ie-indent-level {
  display: inline-block !important;
  min-width: 58px !important;
  margin-right: 8px !important;
  padding: 3px 6px !important;
  background: #fff7df !important;
  border: 1px solid rgba(249,176,0,.55) !important;
  color: #111 !important;
  font-family: 'Nunito Sans', Arial, sans-serif !important;
  font-size: 11px !important;
  font-weight: 900 !important;
  text-align: center !important;
}

#indentEscapePopup .ie-run-btn {
  min-width: 150px !important;
}

#indentEscapePopup .ie-result-box {
  max-width: 260px !important;
  margin: 14px auto 0 !important;
  padding: 12px 14px !important;
  background: #f7f7f7 !important;
  border: 1px solid #dddddd !important;
  text-align: center !important;
  font-weight: 900 !important;
}

#indentEscapePopup .ie-result-points {
  display: inline-block !important;
  font-size: 20px !important;
  font-weight: 900 !important;
  color: #111 !important;
}

#indentEscapePopup .ie-result-points.ie-win {
  color: #137333 !important;
}

#indentEscapePopup .ie-result-points.ie-lose {
  color: #b3261e !important;
}

#indentEscapePopup .ie-result-points.ie-neutral {
  color: #111 !important;
}

#indentEscapePopup .ie-result-summary {
  max-width: 360px !important;
  margin: 16px auto 0 !important;
  padding: 12px 14px !important;
  background: #fff7df !important;
  border: 1px solid rgba(249,176,0,.55) !important;
}

#indentEscapePopup .ie-label {
  font-size: 13px !important;
  font-weight: 900 !important;
  color: #555 !important;
  margin-bottom: 4px !important;
}

#indentEscapePopup .ie-fixed-count {
  font-size: 18px !important;
  font-weight: 900 !important;
  color: #111 !important;
}

#indentEscapePopup.ie-shake .ie-code-lab {
  animation: ieShake .28s ease-in-out !important;
}

#indentEscapePopup.ie-hit .ie-code-lab {
  animation: ieHit .25s ease-in-out !important;
}

@keyframes ieShake {
  0% { transform: translateX(0); }
  25% { transform: translateX(-7px); }
  50% { transform: translateX(7px); }
  75% { transform: translateX(-4px); }
  100% { transform: translateX(0); }
}

@keyframes ieHit {
  0% { transform: scale(1); }
  50% { transform: scale(1.015); }
  100% { transform: scale(1); }
}

@media (max-width: 560px) {
  #indentEscapePopup {
    max-width: 100% !important;
    padding: 8px 0 4px !important;
  }

  #indentEscapePopup .ie-main-img,
  #indentEscapePopup .ie-result-img {
    width: 180px !important;
    max-width: 180px !important;
  }

  #indentEscapePopup .ie-title {
    font-size: 24px !important;
  }

  #indentEscapePopup .ie-text,
  #indentEscapePopup .ie-task-text,
  #indentEscapePopup .ie-result-text,
  #indentEscapePopup .ie-feedback {
    font-size: 15px !important;
  }

  #indentEscapePopup .ie-round-hint {
    font-size: 14px !important;
  }

  #indentEscapePopup .ie-code-row {
    grid-template-columns: 72px 1fr !important;
  }

  #indentEscapePopup .ie-indent-btn {
    width: 30px !important;
    height: 30px !important;
    min-width: 30px !important;
    min-height: 30px !important;
  }

  #indentEscapePopup .ie-code-line {
    font-size: 13px !important;
  }

  #indentEscapePopup .ie-indent-level {
    min-width: 48px !important;
    font-size: 10px !important;
  }
}
</style>
<?php }, 9999);