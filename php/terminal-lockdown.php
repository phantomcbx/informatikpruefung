<?php
if ( ! defined('ABSPATH') ) exit;

/**
 * terminal-lockdown.php
 * ------------------------------------------------------------
 * CMD Minigame: Terminal Lockdown
 * Gegner: Batch Brat
 * - Spieler wählt passende CMD-Befehle
 * - 3 Leben
 * - Start: 40 mögliche Punkte
 * - pro Fehler: -10 mögliche Punkte und -1 Leben
 * - bei 3 Fehlern: Niederlage
 * - pro User und Challenge nur einmal wertbar
 */

/* ============================
   NONCE SHORTCODE
============================ */
add_shortcode('terminal_lockdown_nonce', function () {
  if ( ! is_user_logged_in() ) {
    return '';
  }

  return '<span class="terminal-lockdown-nonce" data-nonce="' . esc_attr( wp_create_nonce('terminal_lockdown_result') ) . '" style="display:none;"></span>';
});


/* ============================
   PUNKTE HELPER
============================ */
function ip_terminal_lockdown_change_points($user_id, $points) {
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
   AJAX: TERMINAL LOCKDOWN RESULT
============================ */
add_action('wp_ajax_ip_terminal_lockdown_result', 'ip_terminal_lockdown_result_ajax');

function ip_terminal_lockdown_result_ajax() {
  if ( ! is_user_logged_in() ) {
    wp_send_json_error(array(
      'message' => 'not-logged-in'
    ));
  }

  $nonce = isset($_POST['nonce']) ? sanitize_text_field( wp_unslash($_POST['nonce']) ) : '';

  if ( ! wp_verify_nonce($nonce, 'terminal_lockdown_result') ) {
    wp_send_json_error(array(
      'message' => 'invalid-nonce'
    ));
  }

  $user_id   = get_current_user_id();
  $result    = isset($_POST['result']) ? sanitize_key( wp_unslash($_POST['result']) ) : '';
  $challenge = isset($_POST['challenge']) ? sanitize_key( wp_unslash($_POST['challenge']) ) : 'cmd_batch_brat_terminal_lockdown_1';

  if ( ! in_array($result, array('win', 'lose'), true) ) {
    wp_send_json_error(array(
      'message' => 'invalid-result'
    ));
  }

  if ( empty($challenge) ) {
    $challenge = 'cmd_batch_brat_terminal_lockdown_1';
  }

  $meta_key = '_ip_terminal_lockdown_done_' . $challenge;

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
    ip_terminal_lockdown_change_points($user_id, $points);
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
  const TL_SUCCESS_DELAY_MS = 1500;
  const TL_FAIL_DELAY_MS = 1500;

  const TL_ROUNDS = [
    {
      prompt: 'C:\\Quest\\Start>',
      task: 'Der Batch Brat hat den Überblick versteckt. Welcher Befehl zeigt den Inhalt des aktuellen Ordners an?',
      correct: 'dir',
      options: [
        'dir',
        'cd',
        'echo'
      ],
      output: [
        'Verzeichnis von C:\\Quest\\Start',
        '',
        'logs',
        'tools',
        'escape.bat'
      ],
      success: 'Richtig. Mit dir siehst du Dateien und Ordner im aktuellen Verzeichnis.'
    },
    {
      prompt: 'C:\\Quest\\Start>',
      task: 'Du hast den Ordner logs gefunden. Welcher Befehl wechselt in diesen Ordner?',
      correct: 'cd logs',
      options: [
        'dir logs',
        'cd logs',
        'copy logs'
      ],
      output: [
        'C:\\Quest\\Start\\logs>'
      ],
      nextPrompt: 'C:\\Quest\\Start\\logs>',
      success: 'Genau. Mit cd wechselst du in ein anderes Verzeichnis.'
    },
    {
      prompt: 'C:\\Quest\\Start\\logs>',
      task: 'Im Log steht ein gesperrtes Wort. Welcher Befehl gibt den Text Zugriff erlaubt im Terminal aus?',
      correct: 'echo Zugriff erlaubt',
      options: [
        'echo Zugriff erlaubt',
        'dir Zugriff erlaubt',
        'cd Zugriff erlaubt'
      ],
      output: [
        'Zugriff erlaubt'
      ],
      success: 'Korrekt. echo gibt Text direkt in der Kommandozeile aus.'
    },
    {
      prompt: 'C:\\Quest\\Start\\logs>',
      task: 'Der Batch Brat hat das Terminal mit Chaos gefüllt. Welcher Befehl leert die Anzeige?',
      correct: 'cls',
      options: [
        'clear',
        'cls',
        'clean'
      ],
      output: [
        'Der Bildschirm wurde geleert.',
        'Ausgang gefunden.'
      ],
      success: 'Richtig. Mit cls leerst du die CMD-Anzeige und findest den Ausgang.'
    }
  ];

  function tlGetRoot(el){
    return el ? el.closest('#terminalLockdownPopup') : null;
  }

  function tlGetNonce(root){
    const el = root ? root.querySelector('.terminal-lockdown-nonce') : null;
    return el ? (el.getAttribute('data-nonce') || '') : '';
  }

  function tlEscapeHtml(str){
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function tlShowPage(root, pageSelector){
    if (!root) return;

    root.querySelectorAll('.tl-page').forEach(function(page){
      page.style.display = 'none';
    });

    const pageToShow = root.querySelector(pageSelector);

    if (pageToShow) {
      pageToShow.style.display = 'block';
    }
  }

  function tlGetImage(root, result){
    if (!root) return '';

    if (result === 'win') {
      return root.getAttribute('data-tl-win-img') || '';
    }

    if (result === 'lose') {
      return root.getAttribute('data-tl-lose-img') || '';
    }

    return root.getAttribute('data-tl-start-img') || '';
  }

  function tlEnsureState(root){
    if (!root) return null;

    if (!root.__tlState) {
      root.__tlState = {
        step: 0,
        lives: 3,
        score: 40,
        fixed: 0,
        finished: false,
        sent: false,
        locked: false,
        prompt: 'C:\\Quest\\Start>'
      };
    }

    return root.__tlState;
  }

  function tlSetText(root, selector, value){
    const el = root.querySelector(selector);
    if (el) el.textContent = String(value);
  }

  function tlUpdateStatus(root){
    const s = tlEnsureState(root);
    if (!s) return;

    tlSetText(root, '.tl-current-step', Math.min(s.step + 1, TL_ROUNDS.length));
    tlSetText(root, '.tl-total-steps', TL_ROUNDS.length);
    tlSetText(root, '.tl-lives', s.lives);
    tlSetText(root, '.tl-score', s.score);
  }

  function tlSetPrompt(root, value){
    const el = root.querySelector('.tl-prompt');
    if (el) el.textContent = value;
  }

  function tlSetOutput(root, lines){
    const output = root.querySelector('.tl-terminal-output');
    if (!output) return;

    output.innerHTML = '';

    lines.forEach(function(line){
      const div = document.createElement('div');
      div.className = 'tl-output-line';
      div.textContent = line;
      output.appendChild(div);
    });
  }

  function tlAppendOutput(root, line){
    const output = root.querySelector('.tl-terminal-output');
    if (!output) return;

    const div = document.createElement('div');
    div.className = 'tl-output-line';
    div.textContent = line;
    output.appendChild(div);
  }

  function tlRenderOptions(root){
    const s = tlEnsureState(root);
    if (!s || s.finished) return;

    const round = TL_ROUNDS[s.step];
    const wrap = root.querySelector('.tl-answer-list');
    if (!round || !wrap) return;

    wrap.innerHTML = '';

    round.options.forEach(function(option){
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'tl-answer-btn';
      btn.setAttribute('data-tl-command', option);
      btn.innerHTML = '<code>' + tlEscapeHtml(option) + '</code>';

      if (s.locked) {
        btn.disabled = true;
      }

      wrap.appendChild(btn);
    });
  }

  function tlRenderRound(root){
    const s = tlEnsureState(root);
    if (!s || s.finished) return;

    const round = TL_ROUNDS[s.step];
    if (!round) return;

    s.locked = false;
    s.prompt = round.prompt || s.prompt;

    const feedback = root.querySelector('.tl-feedback');

    if (feedback) {
      feedback.textContent = '';
      feedback.classList.remove('tl-good', 'tl-bad');
    }

    tlSetText(root, '.tl-task-text', round.task);
    tlSetPrompt(root, s.prompt);
    tlSetOutput(root, [
      'Batch Brat> Ich habe deinen Pfad verdreht...',
      'Wähle den richtigen Befehl.'
    ]);

    tlUpdateStatus(root);
    tlRenderOptions(root);
  }

  function tlPostResult(root, result){
    const s = tlEnsureState(root);
    const nonce = tlGetNonce(root);
    const challenge = root.getAttribute('data-tl-challenge') || 'cmd_batch_brat_terminal_lockdown_1';
    const finalPoints = result === 'win' ? Math.max(10, Math.min(40, s.score)) : 0;

    const body = new URLSearchParams({
      action: 'ip_terminal_lockdown_result',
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

  function tlShowResult(root, result, response){
    const s = tlEnsureState(root);
    if (!s) return;

    const img = root.querySelector('.tl-result-img');
    const text = root.querySelector('.tl-result-text');
    const points = root.querySelector('.tl-result-points');
    const fixedCount = root.querySelector('.tl-fixed-count');

    const data = response && response.data ? response.data : {};
    const alreadyDone = !!data.already_done;

    let earnedPoints = result === 'win' ? s.score : 0;

    if (typeof data.points !== 'undefined') {
      earnedPoints = parseInt(data.points, 10);
    }

    if (img) {
      img.src = tlGetImage(root, result);
      img.alt = result === 'win' ? 'Terminal Lockdown gewonnen' : 'Terminal Lockdown verloren';
      img.style.display = 'block';
    }

    if (text) {
      if (alreadyDone) {
        text.innerHTML = 'Diese Challenge wurde bereits gewertet.';
      } else if (result === 'win') {
        text.innerHTML = 'Du bist dem Terminal-Labyrinth entkommen und hast den Batch Brat gestoppt.';
      } else {
        text.innerHTML = 'Der Batch Brat hat dich im Verzeichnis-Chaos gefangen. Dieses Mal hat er gewonnen.';
      }
    }

    if (points) {
      points.classList.remove('tl-win', 'tl-lose', 'tl-neutral');

      if (alreadyDone) {
        points.textContent = 'Bereits gewertet';
        points.classList.add('tl-neutral');
      } else if (earnedPoints > 0) {
        points.textContent = '+' + earnedPoints + ' Punkte';
        points.classList.add('tl-win');
      } else {
        points.textContent = '0 Punkte';
        points.classList.add('tl-neutral');
      }
    }

    if (fixedCount) {
      fixedCount.textContent = s.fixed + ' von ' + TL_ROUNDS.length;
    }

    tlShowPage(root, '.tl-page-result');
  }

  function tlFinish(root, result){
    const s = tlEnsureState(root);
    if (!s || s.finished) return;

    s.finished = true;

    if (s.sent) return;
    s.sent = true;

    tlPostResult(root, result).then(function(response){
      tlShowResult(root, result, response);
    });
  }

  function tlHandleCommand(btn){
    const root = tlGetRoot(btn);
    if (!root) return;

    const s = tlEnsureState(root);
    if (!s || s.finished || s.locked) return;

    const round = TL_ROUNDS[s.step];
    if (!round) return;

    s.locked = true;

    const command = btn.getAttribute('data-tl-command') || '';
    const feedback = root.querySelector('.tl-feedback');

    root.querySelectorAll('.tl-answer-btn').forEach(function(answerBtn){
      answerBtn.disabled = true;
    });

    tlSetOutput(root, []);
    tlAppendOutput(root, (round.prompt || s.prompt) + ' ' + command);

    if (command === round.correct) {
      s.fixed++;

      if (round.output && round.output.length) {
        round.output.forEach(function(line){
          tlAppendOutput(root, line);
        });
      }

      if (round.nextPrompt) {
        s.prompt = round.nextPrompt;
        tlSetPrompt(root, s.prompt);
      }

      if (feedback) {
        feedback.textContent = round.success || 'Befehl korrekt.';
        feedback.classList.remove('tl-bad');
        feedback.classList.add('tl-good');
      }

      root.classList.add('tl-hit');

      setTimeout(function(){
        root.classList.remove('tl-hit');
      }, 250);

      s.step++;
      tlUpdateStatus(root);

      if (s.step >= TL_ROUNDS.length) {
        setTimeout(function(){
          tlFinish(root, 'win');
        }, TL_SUCCESS_DELAY_MS);
        return;
      }

      setTimeout(function(){
        tlRenderRound(root);
      }, TL_SUCCESS_DELAY_MS);

      return;
    }

    s.lives--;
    s.score = Math.max(0, s.score - 10);

    tlAppendOutput(root, 'Batch Brat> Falscher Befehl. Chaos-Skript ausgeführt.');
    tlAppendOutput(root, 'Fehler: Der Pfad bleibt gesperrt.');

    if (feedback) {
      feedback.textContent = 'Falscher Befehl. -10 mögliche Punkte und ein Leben verloren.';
      feedback.classList.remove('tl-good');
      feedback.classList.add('tl-bad');
    }

    root.classList.add('tl-shake');

    setTimeout(function(){
      root.classList.remove('tl-shake');
    }, 350);

    tlUpdateStatus(root);

    if (s.lives <= 0) {
      setTimeout(function(){
        tlFinish(root, 'lose');
      }, TL_FAIL_DELAY_MS);
      return;
    }

    setTimeout(function(){
      s.locked = false;
      tlRenderOptions(root);
    }, TL_FAIL_DELAY_MS);
  }

  function tlStartGame(root){
    root.__tlState = {
      step: 0,
      lives: 3,
      score: 40,
      fixed: 0,
      finished: false,
      sent: false,
      locked: false,
      prompt: 'C:\\Quest\\Start>'
    };

    const ruleScreen = root.querySelector('.tl-rule-screen');
    const playScreen = root.querySelector('.tl-play-screen');

    if (ruleScreen) {
      ruleScreen.style.display = 'block';
    }

    if (playScreen) {
      playScreen.style.display = 'none';
    }

    tlShowPage(root, '.tl-page-game');
    tlUpdateStatus(root);
  }

  function tlBeginRealGame(root){
    const s = tlEnsureState(root);
    if (!s || s.finished) return;

    const ruleScreen = root.querySelector('.tl-rule-screen');
    const playScreen = root.querySelector('.tl-play-screen');

    if (ruleScreen) {
      ruleScreen.style.display = 'none';
    }

    if (playScreen) {
      playScreen.style.display = 'block';
    }

    tlRenderRound(root);
  }

  function tlInit(root){
    if (!root || root.dataset.tlPrepared === '1') return;

    const startImg = root.querySelector('.tl-main-img');
    const startImgUrl = root.getAttribute('data-tl-start-img') || '';

    if (startImg && startImgUrl) {
      startImg.src = startImgUrl;
    }

    const resultImg = root.querySelector('.tl-result-img');

    if (resultImg && startImgUrl) {
      resultImg.src = startImgUrl;
      resultImg.alt = 'Batch Brat';
    }

    tlShowPage(root, '.tl-page-start');
    root.dataset.tlPrepared = '1';
  }

  function tlPrepareAll(){
    document.querySelectorAll('#terminalLockdownPopup').forEach(function(root){
      tlInit(root);
    });
  }

  function tlClosePopup(){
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
    const startBtn = e.target.closest('.tl-start-btn');

    if (startBtn) {
      e.preventDefault();
      e.stopPropagation();

      const root = tlGetRoot(startBtn);
      if (!root) return;

      tlStartGame(root);
      return;
    }

    const realStartBtn = e.target.closest('.tl-real-start-btn');

    if (realStartBtn) {
      e.preventDefault();
      e.stopPropagation();

      const root = tlGetRoot(realStartBtn);
      if (!root) return;

      tlBeginRealGame(root);
      return;
    }

    const answerBtn = e.target.closest('.tl-answer-btn');

    if (answerBtn) {
      e.preventDefault();
      e.stopPropagation();

      tlHandleCommand(answerBtn);
      return;
    }

    const closeBtn = e.target.closest('.tl-close-btn');

    if (closeBtn) {
      e.preventDefault();
      e.stopPropagation();

      tlClosePopup();
      return;
    }
  });

  tlPrepareAll();

  const observer = new MutationObserver(function(){
    tlPrepareAll();
  });

  observer.observe(document.body, {
    childList: true,
    subtree: true
  });

})();
</script>

<style>
/* ============================
   TERMINAL LOCKDOWN POPUP
============================ */
#terminalLockdownPopup {
  max-width: 760px !important;
  margin: 0 auto !important;
  padding: 14px 10px 4px !important;
  text-align: center !important;
  color: #111 !important;
  font-family: 'Nunito Sans', Arial, sans-serif !important;
}

#terminalLockdownPopup * {
  box-sizing: border-box !important;
}

#terminalLockdownPopup .tl-main-img,
#terminalLockdownPopup .tl-result-img {
  display: block !important;
  width: 220px !important;
  max-width: 220px !important;
  height: auto !important;
  max-height: 30vh !important;
  object-fit: contain !important;
  margin: 0 auto 14px !important;
}

#terminalLockdownPopup .tl-title {
  margin: 0 auto 14px !important;
  font-size: 30px !important;
  line-height: 1.15 !important;
  font-weight: 900 !important;
  color: #f9b000 !important;
  text-align: center !important;
}

#terminalLockdownPopup .tl-text,
#terminalLockdownPopup .tl-task-text,
#terminalLockdownPopup .tl-result-text,
#terminalLockdownPopup .tl-feedback {
  max-width: 620px !important;
  margin: 0 auto 14px !important;
  font-size: 17px !important;
  line-height: 1.5 !important;
  font-weight: 500 !important;
  color: #111 !important;
  text-align: center !important;
}

#terminalLockdownPopup .tl-task-text {
  font-weight: 800 !important;
}

#terminalLockdownPopup .tl-feedback {
  min-height: 28px !important;
  font-weight: 900 !important;
  padding-top: 4px !important;
}

#terminalLockdownPopup .tl-feedback.tl-good {
  color: #137333 !important;
}

#terminalLockdownPopup .tl-feedback.tl-bad {
  color: #b3261e !important;
}

#terminalLockdownPopup .tl-actions {
  margin-top: 18px !important;
  text-align: center !important;
}

#terminalLockdownPopup .tl-btn {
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

#terminalLockdownPopup .tl-rule-screen,
#terminalLockdownPopup .tl-play-screen {
  max-width: 660px !important;
  margin: 0 auto !important;
  text-align: center !important;
}

#terminalLockdownPopup .tl-game-top {
  display: flex !important;
  justify-content: center !important;
  gap: 12px !important;
  flex-wrap: wrap !important;
  margin: 0 auto 16px !important;
  max-width: 640px !important;
}

#terminalLockdownPopup .tl-status-card {
  background: #fff7df !important;
  border: 1px solid rgba(249,176,0,.55) !important;
  padding: 10px 12px !important;
  min-width: 150px !important;
}

#terminalLockdownPopup .tl-status-label {
  font-size: 12px !important;
  font-weight: 900 !important;
  color: #555 !important;
  margin-bottom: 6px !important;
  text-transform: uppercase !important;
}

#terminalLockdownPopup .tl-round,
#terminalLockdownPopup .tl-lives,
#terminalLockdownPopup .tl-score {
  font-size: 28px !important;
  font-weight: 900 !important;
  color: #111 !important;
  line-height: 1 !important;
}

#terminalLockdownPopup .tl-terminal {
  max-width: 660px !important;
  margin: 0 auto 16px !important;
  border: 2px solid #111 !important;
  background: #050505 !important;
  box-shadow: 0 6px 0 rgba(0,0,0,.13) !important;
  text-align: left !important;
  color: #e8e8e8 !important;
  font-family: Consolas, Monaco, monospace !important;
}

#terminalLockdownPopup .tl-terminal-bar {
  background: #111 !important;
  color: #f9b000 !important;
  font-size: 13px !important;
  font-weight: 900 !important;
  padding: 8px 12px !important;
  border-bottom: 1px solid #333 !important;
}

#terminalLockdownPopup .tl-terminal-body {
  min-height: 160px !important;
  padding: 14px !important;
  background: #050505 !important;
  color: #e8e8e8 !important;
  font-size: 14px !important;
  line-height: 1.45 !important;
}

#terminalLockdownPopup .tl-output-line {
  min-height: 20px !important;
  white-space: pre-wrap !important;
}

#terminalLockdownPopup .tl-prompt-line {
  margin-top: 10px !important;
  color: #f9b000 !important;
  font-weight: 900 !important;
}

#terminalLockdownPopup .tl-cursor {
  animation: tlBlink 1s steps(1) infinite !important;
}

@keyframes tlBlink {
  0%, 50% { opacity: 1; }
  51%, 100% { opacity: 0; }
}

#terminalLockdownPopup .tl-answer-list {
  display: flex !important;
  flex-direction: column !important;
  gap: 10px !important;
  max-width: 560px !important;
  margin: 0 auto !important;
}

#terminalLockdownPopup .tl-answer-btn {
  display: block !important;
  width: 100% !important;
  padding: 12px 14px !important;
  background: #ffffff !important;
  color: #111 !important;
  border: 1px solid #dddddd !important;
  border-radius: 8px !important;
  cursor: pointer !important;
  text-align: left !important;
  font-size: 14px !important;
  line-height: 1.45 !important;
  box-shadow: none !important;
}

#terminalLockdownPopup .tl-answer-btn:hover:not(:disabled) {
  border-color: #f9b000 !important;
  background: #fff7df !important;
}

#terminalLockdownPopup .tl-answer-btn:disabled {
  cursor: default !important;
  opacity: .75 !important;
}

#terminalLockdownPopup .tl-answer-btn code {
  white-space: normal !important;
  color: #111 !important;
  background: transparent !important;
  font-family: Consolas, Monaco, monospace !important;
  font-size: 14px !important;
  font-weight: 900 !important;
}

#terminalLockdownPopup .tl-result-box {
  max-width: 260px !important;
  margin: 14px auto 0 !important;
  padding: 12px 14px !important;
  background: #f7f7f7 !important;
  border: 1px solid #dddddd !important;
  text-align: center !important;
  font-weight: 900 !important;
}

#terminalLockdownPopup .tl-result-points {
  display: inline-block !important;
  font-size: 20px !important;
  font-weight: 900 !important;
  color: #111 !important;
}

#terminalLockdownPopup .tl-result-points.tl-win {
  color: #137333 !important;
}

#terminalLockdownPopup .tl-result-points.tl-lose {
  color: #b3261e !important;
}

#terminalLockdownPopup .tl-result-points.tl-neutral {
  color: #111 !important;
}

#terminalLockdownPopup .tl-result-summary {
  max-width: 360px !important;
  margin: 16px auto 0 !important;
  padding: 12px 14px !important;
  background: #fff7df !important;
  border: 1px solid rgba(249,176,0,.55) !important;
}

#terminalLockdownPopup .tl-label {
  font-size: 13px !important;
  font-weight: 900 !important;
  color: #555 !important;
  margin-bottom: 4px !important;
}

#terminalLockdownPopup .tl-fixed-count {
  font-size: 18px !important;
  font-weight: 900 !important;
  color: #111 !important;
}

#terminalLockdownPopup.tl-shake .tl-terminal {
  animation: tlShake .28s ease-in-out !important;
}

#terminalLockdownPopup.tl-hit .tl-terminal {
  animation: tlHit .25s ease-in-out !important;
}

@keyframes tlShake {
  0% { transform: translateX(0); }
  25% { transform: translateX(-7px); }
  50% { transform: translateX(7px); }
  75% { transform: translateX(-4px); }
  100% { transform: translateX(0); }
}

@keyframes tlHit {
  0% { transform: scale(1); }
  50% { transform: scale(1.015); }
  100% { transform: scale(1); }
}

@media (max-width: 560px) {
  #terminalLockdownPopup {
    max-width: 100% !important;
    padding: 8px 0 4px !important;
  }

  #terminalLockdownPopup .tl-main-img,
  #terminalLockdownPopup .tl-result-img {
    width: 180px !important;
    max-width: 180px !important;
  }

  #terminalLockdownPopup .tl-title {
    font-size: 24px !important;
  }

  #terminalLockdownPopup .tl-text,
  #terminalLockdownPopup .tl-task-text,
  #terminalLockdownPopup .tl-result-text,
  #terminalLockdownPopup .tl-feedback {
    font-size: 15px !important;
  }

  #terminalLockdownPopup .tl-terminal-body {
    font-size: 13px !important;
  }

  #terminalLockdownPopup .tl-answer-btn,
  #terminalLockdownPopup .tl-answer-btn code {
    font-size: 13px !important;
  }
}
</style>
<?php }, 9999);