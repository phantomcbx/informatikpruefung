<?php
if ( ! defined('ABSPATH') ) exit;

/**
 * html-repair-rush.php
 * ------------------------------------------------------------
 * HTML Minigame: HTML Repair Rush
 * - Mehrseitiges Popup
 * - kleine JS-Game-Logik
 * - Punkte per AJAX
 * - pro User und Challenge nur einmal wertbar
 */

/* ============================
   NONCE SHORTCODE
============================ */
add_shortcode('html_repair_rush_nonce', function () {
  if ( ! is_user_logged_in() ) {
    return '';
  }

  return '<span class="html-repair-rush-nonce" data-nonce="' . esc_attr( wp_create_nonce('html_repair_rush_result') ) . '" style="display:none;"></span>';
});


/* ============================
   PUNKTE HELPER
============================ */
function ip_html_repair_rush_change_points($user_id, $points) {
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
   AJAX: HTML REPAIR RUSH RESULT
============================ */
add_action('wp_ajax_ip_html_repair_rush_result', 'ip_html_repair_rush_result_ajax');

function ip_html_repair_rush_result_ajax() {
  if ( ! is_user_logged_in() ) {
    wp_send_json_error(array(
      'message' => 'not-logged-in'
    ));
  }

  $nonce = isset($_POST['nonce']) ? sanitize_text_field( wp_unslash($_POST['nonce']) ) : '';

  if ( ! wp_verify_nonce($nonce, 'html_repair_rush_result') ) {
    wp_send_json_error(array(
      'message' => 'invalid-nonce'
    ));
  }

  $user_id   = get_current_user_id();
  $result    = isset($_POST['result']) ? sanitize_key( wp_unslash($_POST['result']) ) : '';
  $challenge = isset($_POST['challenge']) ? sanitize_key( wp_unslash($_POST['challenge']) ) : 'html_repair_rush_1';

  if ( ! in_array($result, array('win', 'lose'), true) ) {
    wp_send_json_error(array(
      'message' => 'invalid-result'
    ));
  }

  if ( empty($challenge) ) {
    $challenge = 'html_repair_rush_1';
  }

  $meta_key = '_ip_html_repair_rush_done_' . $challenge;

  if ( get_user_meta($user_id, $meta_key, true) ) {
    wp_send_json_success(array(
      'already_done' => true,
      'points'       => 0,
      'message'      => 'already-rated'
    ));
  }

  /*
   * Neue Punkte-Logik:
   * - Sieg: verbleibende Punkte aus dem Spiel: 40 / 30 / 20 / 10
   * - Niederlage: 0 Punkte
   */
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
    ip_html_repair_rush_change_points($user_id, $points);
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

  const HRR_TASKS = [
    {
      key: 'title',
      task: 'Die Webseite braucht eine große Hauptüberschrift. Welcher HTML-Baustein ist richtig?',
      correct: '<h1>Willkommen im HTML-Lab</h1>',
      options: [
        '<h1>Willkommen im HTML-Lab</h1>',
        '<p>Willkommen im HTML-Lab</p>',
        '<title>Willkommen im HTML-Lab</title>'
      ],
      success: 'Die Hauptüberschrift wurde eingefügt.'
    },
    {
      key: 'text',
      task: 'Jetzt fehlt ein normaler Textabschnitt. Welcher HTML-Baustein erzeugt einen Absatz?',
      correct: '<p>HTML beschreibt die Struktur einer Webseite.</p>',
      options: [
        '<div src="HTML beschreibt die Struktur einer Webseite.">',
        '<p>HTML beschreibt die Struktur einer Webseite.</p>',
        '<text>HTML beschreibt die Struktur einer Webseite.</text>'
      ],
      success: 'Der Absatz wurde repariert.'
    },
    {
      key: 'image',
      task: 'Das Bild ist verschwunden. Welcher HTML-Baustein fügt ein Bild mit Alternativtext ein?',
      correct: '<img src="bild.jpg" alt="Beispielbild">',
      options: [
        '<image src="bild.jpg">',
        '<img src="bild.jpg" alt="Beispielbild">',
        '<pic href="bild.jpg" alt="Beispielbild">'
      ],
      success: 'Das Bild wird wieder korrekt angezeigt.'
    },
    {
      key: 'list',
      task: 'Zum Schluss fehlt eine ungeordnete Liste. Welcher HTML-Code ist richtig?',
      correct: '<ul><li>HTML</li><li>CSS</li><li>JavaScript</li></ul>',
      options: [
        '<ul><li>HTML</li><li>CSS</li><li>JavaScript</li></ul>',
        '<list><item>HTML</item><item>CSS</item></list>',
        '<ol><p>HTML</p><p>CSS</p><p>JavaScript</p></ol>'
      ],
      success: 'Die Liste wurde wiederhergestellt.'
    }
  ];

  function hrrGetRoot(el){
    return el ? el.closest('#htmlRepairRushPopup') : null;
  }

  function hrrGetNonce(root){
    const el = root ? root.querySelector('.html-repair-rush-nonce') : null;
    return el ? (el.getAttribute('data-nonce') || '') : '';
  }

  function hrrEscapeHtml(str){
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function hrrShowPage(root, pageSelector){
    if (!root) return;

    root.querySelectorAll('.hrr-page').forEach(function(page){
      page.style.display = 'none';
    });

    const pageToShow = root.querySelector(pageSelector);

    if (pageToShow) {
      pageToShow.style.display = 'block';
    }
  }

  function hrrGetImage(root, result){
    if (!root) return '';

    if (result === 'win') {
      return root.getAttribute('data-hrr-win-img') || '';
    }

    if (result === 'lose') {
      return root.getAttribute('data-hrr-lose-img') || '';
    }

    return root.getAttribute('data-hrr-start-img') || '';
  }

  function hrrEnsureState(root){
    if (!root) return null;

    if (!root.__hrrState) {
      root.__hrrState = {
        step: 0,
        lives: 3,
        score: 40,
        fixed: 0,
        finished: false,
        sent: false
      };
    }

    return root.__hrrState;
  }

  function hrrSetText(root, selector, value){
    const el = root.querySelector(selector);
    if (el) el.textContent = String(value);
  }

  function hrrUpdateStatus(root){
    const s = hrrEnsureState(root);
    if (!s) return;

    const total = HRR_TASKS.length;
    const percent = Math.round((s.step / total) * 100);
    const fill = root.querySelector('.hrr-progress-fill');

    hrrSetText(root, '.hrr-current-step', Math.min(s.step + 1, total));
    hrrSetText(root, '.hrr-total-steps', total);
    hrrSetText(root, '.hrr-lives', s.lives);
    hrrSetText(root, '.hrr-score', s.score);

    if (fill) {
      fill.style.width = percent + '%';
    }
  }

  function hrrRenderTask(root){
    const s = hrrEnsureState(root);
    if (!s || s.finished) return;

    const task = HRR_TASKS[s.step];
    if (!task) return;

    const taskText = root.querySelector('.hrr-task-text');
    const optionsWrap = root.querySelector('.hrr-options');
    const feedback = root.querySelector('.hrr-feedback');

    if (taskText) {
      taskText.textContent = task.task;
    }

    if (feedback) {
      feedback.textContent = '';
      feedback.classList.remove('hrr-good', 'hrr-bad');
    }

    if (optionsWrap) {
      optionsWrap.innerHTML = '';

      task.options.forEach(function(option){
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'hrr-option-btn';
        btn.setAttribute('data-hrr-option', option);
        btn.innerHTML = '<code>' + hrrEscapeHtml(option) + '</code>';

        optionsWrap.appendChild(btn);
      });
    }

    hrrUpdateStatus(root);
  }

  function hrrRepairPreview(root, key){
    const preview = root.querySelector('.hrr-website-preview');
    if (!preview) return;

    preview.classList.add('hrr-fixed-' + key);

    if (key === 'title') {
      const slot = root.querySelector('.hrr-slot-title');
      if (slot) {
        slot.innerHTML = '<h1>Willkommen im HTML-Lab</h1>';
      }
    }

    if (key === 'text') {
      const slot = root.querySelector('.hrr-slot-text');
      if (slot) {
        slot.innerHTML = '<p>HTML beschreibt die Struktur einer Webseite.</p>';
      }
    }

    if (key === 'image') {
      const slot = root.querySelector('.hrr-slot-image');
      if (slot) {
        slot.innerHTML = '<div class="hrr-demo-image">Bild</div>';
      }
    }

    if (key === 'list') {
      const slot = root.querySelector('.hrr-slot-list');
      if (slot) {
        slot.innerHTML =
          '<ul>' +
            '<li>HTML</li>' +
            '<li>CSS</li>' +
            '<li>JavaScript</li>' +
          '</ul>';
      }
    }
  }

  function hrrPostResult(root, result){
    const s = hrrEnsureState(root);
    const nonce = hrrGetNonce(root);
    const challenge = root.getAttribute('data-hrr-challenge') || 'html_repair_rush_1';
    const finalPoints = result === 'win' ? Math.max(10, Math.min(40, s.score)) : 0;

    const body = new URLSearchParams({
      action: 'ip_html_repair_rush_result',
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

  function hrrShowResult(root, result, response){
    const s = hrrEnsureState(root);
    if (!s) return;

    const img = root.querySelector('.hrr-result-img');
    const text = root.querySelector('.hrr-result-text');
    const points = root.querySelector('.hrr-result-points');
    const fixedCount = root.querySelector('.hrr-fixed-count');

    const data = response && response.data ? response.data : {};
    const alreadyDone = !!data.already_done;

    let earnedPoints = result === 'win' ? s.score : 0;

    if (typeof data.points !== 'undefined') {
      earnedPoints = parseInt(data.points, 10);
    }

    if (img) {
      img.src = hrrGetImage(root, result);
      img.alt = result === 'win' ? 'HTML Repair Rush gewonnen' : 'HTML Repair Rush verloren';
      img.style.display = 'block';
    }

    if (text) {
      if (alreadyDone) {
        text.innerHTML = 'Diese Challenge wurde bereits gewertet.';
      } else if (result === 'win') {
        text.innerHTML = 'Die Webseite wurde erfolgreich repariert. Der Markup Goblin wurde zurückgedrängt.';
      } else {
        text.innerHTML = 'Die Webseite ist zusammengebrochen. Der Markup Goblin hat dieses Mal gewonnen.';
      }
    }

    if (points) {
      points.classList.remove('hrr-win', 'hrr-lose', 'hrr-neutral');

      if (alreadyDone) {
        points.textContent = 'Bereits gewertet';
        points.classList.add('hrr-neutral');
      } else if (earnedPoints > 0) {
        points.textContent = '+' + earnedPoints + ' Punkte';
        points.classList.add('hrr-win');
      } else {
        points.textContent = '0 Punkte';
        points.classList.add('hrr-neutral');
      }
    }

    if (fixedCount) {
      fixedCount.textContent = s.fixed + ' von ' + HRR_TASKS.length;
    }

    hrrShowPage(root, '.hrr-page-result');
  }

  function hrrFinish(root, result){
    const s = hrrEnsureState(root);
    if (!s || s.finished) return;

    s.finished = true;

    if (s.sent) return;
    s.sent = true;

    hrrPostResult(root, result).then(function(response){
      hrrShowResult(root, result, response);
    });
  }

  function hrrHandleOption(btn){
    const root = hrrGetRoot(btn);
    if (!root) return;

    const s = hrrEnsureState(root);
    if (!s || s.finished) return;

    const task = HRR_TASKS[s.step];
    if (!task) return;

    const chosen = btn.getAttribute('data-hrr-option') || '';
    const feedback = root.querySelector('.hrr-feedback');

    root.querySelectorAll('.hrr-option-btn').forEach(function(optionBtn){
      optionBtn.disabled = true;
    });

    if (chosen === task.correct) {
      s.fixed++;
      hrrRepairPreview(root, task.key);

      if (feedback) {
        feedback.textContent = task.success;
        feedback.classList.remove('hrr-bad');
        feedback.classList.add('hrr-good');
      }

      root.classList.add('hrr-hit');
      setTimeout(function(){
        root.classList.remove('hrr-hit');
      }, 250);

      s.step++;

      if (s.step >= HRR_TASKS.length) {
        hrrUpdateStatus(root);
        setTimeout(function(){
          hrrFinish(root, 'win');
        }, 650);
        return;
      }

      hrrUpdateStatus(root);

      setTimeout(function(){
        hrrRenderTask(root);
      }, 650);

      return;
    }

    /*
     * Neue Fehler-Logik:
     * - falsche Antwort: -1 Leben
     * - falsche Antwort: -10 mögliche Punkte
     * - nach 3 Fehlern: Goblin gewinnt
     */
    s.lives--;
    s.score = Math.max(0, s.score - 10);

    if (feedback) {
      feedback.textContent = 'Das war nicht der passende HTML-Baustein. -10 mögliche Punkte.';
      feedback.classList.remove('hrr-good');
      feedback.classList.add('hrr-bad');
    }

    root.classList.add('hrr-shake');
    setTimeout(function(){
      root.classList.remove('hrr-shake');
    }, 350);

    hrrUpdateStatus(root);

    if (s.lives <= 0) {
      setTimeout(function(){
        hrrFinish(root, 'lose');
      }, 650);
      return;
    }

    setTimeout(function(){
      hrrRenderTask(root);
    }, 750);
  }

  function hrrResetPreview(root){
    const preview = root.querySelector('.hrr-website-preview');
    if (preview) {
      preview.classList.remove('hrr-fixed-title', 'hrr-fixed-text', 'hrr-fixed-image', 'hrr-fixed-list');
    }

    const title = root.querySelector('.hrr-slot-title');
    const text = root.querySelector('.hrr-slot-text');
    const image = root.querySelector('.hrr-slot-image');
    const list = root.querySelector('.hrr-slot-list');

    if (title) title.innerHTML = '<span class="hrr-missing">Fehlende Überschrift</span>';
    if (text) text.innerHTML = '<span class="hrr-missing">Fehlender Absatz</span>';
    if (image) image.innerHTML = '<span class="hrr-missing">Fehlendes Bild</span>';
    if (list) list.innerHTML = '<span class="hrr-missing">Fehlende Liste</span>';
  }

  function hrrStartGame(root){
    root.__hrrState = {
      step: 0,
      lives: 3,
      score: 40,
      fixed: 0,
      finished: false,
      sent: false
    };

    hrrResetPreview(root);
    hrrShowPage(root, '.hrr-page-game');
    hrrRenderTask(root);
  }

  function hrrInit(root){
    if (!root || root.dataset.hrrPrepared === '1') return;

    const startImg = root.querySelector('.hrr-main-img');
    const startImgUrl = root.getAttribute('data-hrr-start-img') || '';

    if (startImg && startImgUrl) {
      startImg.src = startImgUrl;
    }

    hrrShowPage(root, '.hrr-page-start');
    root.dataset.hrrPrepared = '1';
  }

  function hrrPrepareAll(){
    document.querySelectorAll('#htmlRepairRushPopup').forEach(function(root){
      hrrInit(root);
    });
  }

  function hrrClosePopup(){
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
    const startBtn = e.target.closest('.hrr-start-btn');

    if (startBtn) {
      e.preventDefault();
      e.stopPropagation();

      const root = hrrGetRoot(startBtn);
      if (!root) return;

      hrrStartGame(root);
      return;
    }

    const optionBtn = e.target.closest('.hrr-option-btn');

    if (optionBtn) {
      e.preventDefault();
      e.stopPropagation();

      hrrHandleOption(optionBtn);
      return;
    }

    const closeBtn = e.target.closest('.hrr-close-btn');

    if (closeBtn) {
      e.preventDefault();
      e.stopPropagation();

      hrrClosePopup();
      return;
    }
  });

  hrrPrepareAll();

  const observer = new MutationObserver(function(){
    hrrPrepareAll();
  });

  observer.observe(document.body, {
    childList: true,
    subtree: true
  });

})();
</script>

<style>
/* ============================
   HTML REPAIR RUSH POPUP
============================ */
#htmlRepairRushPopup {
  max-width: 680px !important;
  margin: 0 auto !important;
  padding: 14px 10px 4px !important;
  text-align: center !important;
  color: #111 !important;
  font-family: 'Nunito Sans', Arial, sans-serif !important;
}

#htmlRepairRushPopup * {
  box-sizing: border-box !important;
}

#htmlRepairRushPopup .hrr-main-img,
#htmlRepairRushPopup .hrr-result-img {
  display: block !important;
  width: 220px !important;
  max-width: 220px !important;
  height: auto !important;
  max-height: 30vh !important;
  object-fit: contain !important;
  margin: 0 auto 14px !important;
}

#htmlRepairRushPopup .hrr-title {
  margin: 0 auto 14px !important;
  font-size: 30px !important;
  line-height: 1.15 !important;
  font-weight: 900 !important;
  color: #f9b000 !important;
  text-align: center !important;
}

#htmlRepairRushPopup .hrr-text,
#htmlRepairRushPopup .hrr-task-text,
#htmlRepairRushPopup .hrr-result-text,
#htmlRepairRushPopup .hrr-feedback {
  max-width: 560px !important;
  margin: 0 auto 14px !important;
  font-size: 17px !important;
  line-height: 1.5 !important;
  font-weight: 500 !important;
  color: #111 !important;
  text-align: center !important;
}

#htmlRepairRushPopup .hrr-task-text {
  font-weight: 800 !important;
  margin-top: 16px !important;
}

#htmlRepairRushPopup .hrr-feedback {
  min-height: 24px !important;
  font-weight: 900 !important;
}

#htmlRepairRushPopup .hrr-feedback.hrr-good {
  color: #137333 !important;
}

#htmlRepairRushPopup .hrr-feedback.hrr-bad {
  color: #b3261e !important;
}

#htmlRepairRushPopup .hrr-actions {
  margin-top: 18px !important;
  text-align: center !important;
}

#htmlRepairRushPopup .hrr-btn {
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

#htmlRepairRushPopup .hrr-game-top {
  display: flex !important;
  justify-content: center !important;
  gap: 12px !important;
  flex-wrap: wrap !important;
  margin: 0 auto 16px !important;
  max-width: 560px !important;
}

#htmlRepairRushPopup .hrr-status-card {
  background: #fff7df !important;
  border: 1px solid rgba(249,176,0,.55) !important;
  padding: 10px 12px !important;
  min-width: 150px !important;
}

#htmlRepairRushPopup .hrr-status-label {
  font-size: 12px !important;
  font-weight: 900 !important;
  color: #555 !important;
  margin-bottom: 6px !important;
  text-transform: uppercase !important;
}

#htmlRepairRushPopup .hrr-progress-bar {
  width: 180px !important;
  max-width: 100% !important;
  height: 9px !important;
  background: #e2e2e2 !important;
  overflow: hidden !important;
  border-radius: 999px !important;
  margin: 0 auto 6px !important;
}

#htmlRepairRushPopup .hrr-progress-fill {
  display: block !important;
  height: 100% !important;
  width: 0;
  background: #f9b000 !important;
  border-radius: 999px !important;
  transition: width .25s ease !important;
}

#htmlRepairRushPopup .hrr-progress-text {
  font-size: 13px !important;
  font-weight: 800 !important;
  color: #111 !important;
}

#htmlRepairRushPopup .hrr-lives,
#htmlRepairRushPopup .hrr-score {
  font-size: 28px !important;
  font-weight: 900 !important;
  color: #111 !important;
  line-height: 1 !important;
}

#htmlRepairRushPopup .hrr-preview-wrap {
  max-width: 560px !important;
  margin: 0 auto 16px !important;
}

#htmlRepairRushPopup .hrr-browser {
  border: 2px solid #111 !important;
  background: #fff !important;
  box-shadow: 0 6px 0 rgba(0,0,0,.12) !important;
}

#htmlRepairRushPopup .hrr-browser-bar {
  height: 28px !important;
  background: #111 !important;
  display: flex !important;
  align-items: center !important;
  gap: 6px !important;
  padding: 0 10px !important;
}

#htmlRepairRushPopup .hrr-browser-bar span {
  width: 9px !important;
  height: 9px !important;
  border-radius: 50% !important;
  background: #f9b000 !important;
  display: block !important;
}

#htmlRepairRushPopup .hrr-website-preview {
  padding: 14px !important;
  min-height: 220px !important;
  text-align: left !important;
}

#htmlRepairRushPopup .hrr-slot {
  border: 1px dashed #bbb !important;
  background: #fafafa !important;
  margin-bottom: 10px !important;
  padding: 10px !important;
  min-height: 42px !important;
}

#htmlRepairRushPopup .hrr-slot h1 {
  margin: 0 !important;
  font-size: 24px !important;
  color: #111 !important;
}

#htmlRepairRushPopup .hrr-slot p {
  margin: 0 !important;
  color: #111 !important;
  font-size: 15px !important;
  text-align: left !important;
}

#htmlRepairRushPopup .hrr-slot ul {
  margin: 0 !important;
  padding-left: 22px !important;
  color: #111 !important;
}

#htmlRepairRushPopup .hrr-missing {
  color: #777 !important;
  font-style: italic !important;
  font-size: 13px !important;
}

#htmlRepairRushPopup .hrr-demo-image {
  height: 58px !important;
  max-width: 160px !important;
  background: #fff7df !important;
  border: 2px solid #f9b000 !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  color: #111 !important;
  font-weight: 900 !important;
}

#htmlRepairRushPopup .hrr-options {
  display: flex !important;
  flex-direction: column !important;
  gap: 10px !important;
  max-width: 580px !important;
  margin: 0 auto !important;
}

#htmlRepairRushPopup .hrr-option-btn {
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

#htmlRepairRushPopup .hrr-option-btn:hover {
  border-color: #f9b000 !important;
  background: #fff7df !important;
}

#htmlRepairRushPopup .hrr-option-btn:disabled {
  cursor: default !important;
  opacity: .75 !important;
}

#htmlRepairRushPopup .hrr-option-btn code {
  white-space: normal !important;
  color: #111 !important;
  background: transparent !important;
  font-family: Consolas, Monaco, monospace !important;
  font-size: 14px !important;
}

#htmlRepairRushPopup .hrr-result-box {
  max-width: 260px !important;
  margin: 14px auto 0 !important;
  padding: 12px 14px !important;
  background: #f7f7f7 !important;
  border: 1px solid #dddddd !important;
  text-align: center !important;
  font-weight: 900 !important;
}

#htmlRepairRushPopup .hrr-result-points {
  display: inline-block !important;
  font-size: 20px !important;
  font-weight: 900 !important;
  color: #111 !important;
}

#htmlRepairRushPopup .hrr-result-points.hrr-win {
  color: #137333 !important;
}

#htmlRepairRushPopup .hrr-result-points.hrr-lose {
  color: #b3261e !important;
}

#htmlRepairRushPopup .hrr-result-points.hrr-neutral {
  color: #111 !important;
}

#htmlRepairRushPopup .hrr-result-summary {
  max-width: 360px !important;
  margin: 16px auto 0 !important;
  padding: 12px 14px !important;
  background: #fff7df !important;
  border: 1px solid rgba(249,176,0,.55) !important;
}

#htmlRepairRushPopup .hrr-label {
  font-size: 13px !important;
  font-weight: 900 !important;
  color: #555 !important;
  margin-bottom: 4px !important;
}

#htmlRepairRushPopup .hrr-fixed-count {
  font-size: 18px !important;
  font-weight: 900 !important;
  color: #111 !important;
}

#htmlRepairRushPopup.hrr-shake .hrr-browser {
  animation: hrrShake .28s ease-in-out !important;
}

#htmlRepairRushPopup.hrr-hit .hrr-browser {
  animation: hrrHit .25s ease-in-out !important;
}

@keyframes hrrShake {
  0% { transform: translateX(0); }
  25% { transform: translateX(-7px); }
  50% { transform: translateX(7px); }
  75% { transform: translateX(-4px); }
  100% { transform: translateX(0); }
}

@keyframes hrrHit {
  0% { transform: scale(1); }
  50% { transform: scale(1.015); }
  100% { transform: scale(1); }
}

@media (max-width: 480px) {
  #htmlRepairRushPopup {
    max-width: 100% !important;
    padding: 8px 0 4px !important;
  }

  #htmlRepairRushPopup .hrr-main-img,
  #htmlRepairRushPopup .hrr-result-img {
    width: 180px !important;
    max-width: 180px !important;
  }

  #htmlRepairRushPopup .hrr-title {
    font-size: 24px !important;
  }

  #htmlRepairRushPopup .hrr-text,
  #htmlRepairRushPopup .hrr-task-text,
  #htmlRepairRushPopup .hrr-result-text,
  #htmlRepairRushPopup .hrr-feedback {
    font-size: 15px !important;
  }

  #htmlRepairRushPopup .hrr-option-btn,
  #htmlRepairRushPopup .hrr-option-btn code {
    font-size: 13px !important;
  }

  #htmlRepairRushPopup .hrr-progress-bar {
    width: 140px !important;
  }
}
</style>
<?php }, 9999);