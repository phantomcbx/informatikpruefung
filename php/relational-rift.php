<?php
if ( ! defined('ABSPATH') ) exit;

/**
 * relational-rift.php
 * ------------------------------------------------------------
 * SQL Sorcerer Minigame: Relational Rift
 * - Mehrseitiges Popup
 * - Punkte per AJAX
 * - Nur einmal pro Challenge wertbar
 */

/* ============================
   NONCE SHORTCODE
============================ */
add_shortcode('relational_rift_nonce', function () {
  if ( ! is_user_logged_in() ) {
    return '';
  }

  return '<span class="relational-rift-nonce" data-nonce="' . esc_attr( wp_create_nonce('relational_rift_result') ) . '" style="display:none;"></span>';
});


/* ============================
   PUNKTE HELPER
============================ */
function ip_relational_rift_change_points($user_id, $points) {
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
   AJAX: RELATIONAL RIFT RESULT
============================ */
add_action('wp_ajax_ip_relational_rift_result', 'ip_relational_rift_result_ajax');

function ip_relational_rift_result_ajax() {
  if ( ! is_user_logged_in() ) {
    wp_send_json_error(array(
      'message' => 'not-logged-in'
    ));
  }

  $nonce = isset($_POST['nonce']) ? sanitize_text_field( wp_unslash($_POST['nonce']) ) : '';

  if ( ! wp_verify_nonce($nonce, 'relational_rift_result') ) {
    wp_send_json_error(array(
      'message' => 'invalid-nonce'
    ));
  }

  $user_id   = get_current_user_id();
  $result    = isset($_POST['result']) ? sanitize_key( wp_unslash($_POST['result']) ) : '';
  $challenge = isset($_POST['challenge']) ? sanitize_key( wp_unslash($_POST['challenge']) ) : 'sql_sorcerer_relational_rift_1';

  if ( ! in_array($result, array('win', 'lose'), true) ) {
    wp_send_json_error(array(
      'message' => 'invalid-result'
    ));
  }

  if ( empty($challenge) ) {
    $challenge = 'sql_sorcerer_relational_rift_1';
  }

  $meta_key = '_ip_relational_rift_done_' . $challenge;

  if ( get_user_meta($user_id, $meta_key, true) ) {
    wp_send_json_success(array(
      'already_done' => true,
      'points'       => 0,
      'message'      => 'already-rated'
    ));
  }

  $points = ($result === 'win') ? 30 : -10;

  ip_relational_rift_change_points($user_id, $points);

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

  function rrGetRoot(el){
    return el ? el.closest('#relationalRiftPopup') : null;
  }

  function rrGetNonce(root){
    const el = root ? root.querySelector('.relational-rift-nonce') : null;
    return el ? (el.getAttribute('data-nonce') || '') : '';
  }

  function rrShowPage(root, pageSelector){
    if (!root) return;

    root.querySelectorAll('.rr-page').forEach(function(page){
      page.style.display = 'none';
    });

    const pageToShow = root.querySelector(pageSelector);

    if (pageToShow) {
      pageToShow.style.display = 'block';
    }
  }

  function rrGetImage(root, result){
    if (!root) return '';

    if (result === 'win') {
      return root.getAttribute('data-rr-win-img') || '';
    }

    if (result === 'lose') {
      return root.getAttribute('data-rr-lose-img') || '';
    }

    return root.getAttribute('data-rr-start-img') || '';
  }

  function rrExplanation(resultKey){
    if (resultKey === 'right') {
      return 'Richtig. Um von Kunden zu einer Produktkategorie zu gelangen, musst du über Bestellungen und Bestellpositionen zu den Produkten und anschließend zu den Kategorien gehen.';
    }

    if (resultKey === 'wrong_direct') {
      return 'Falsch. Kunden sind nicht direkt mit Produkten verbunden. Dazwischen liegen Bestellungen und Bestellpositionen.';
    }

    if (resultKey === 'wrong_order') {
      return 'Falsch. Die Reihenfolge der Beziehungen stimmt nicht. Du musst vom Kunden über die Bestellung schrittweise zu den gekauften Produkten gelangen.';
    }

    return 'Der gewählte Pfad ist nicht korrekt.';
  }

  function rrPostResult(root, result){
    const nonce = rrGetNonce(root);
    const challenge = root.getAttribute('data-rr-challenge') || 'sql_sorcerer_relational_rift_1';

    const body = new URLSearchParams({
      action: 'ip_relational_rift_result',
      nonce: nonce,
      result: result,
      challenge: challenge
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

  function rrShowResult(root, result, response, resultKey, selectedPath){
    const img = root.querySelector('.rr-result-img');
    const text = root.querySelector('.rr-result-text');
    const points = root.querySelector('.rr-result-points');
    const selectedPathEl = root.querySelector('.rr-selected-path');
    const explanationEl = root.querySelector('.rr-explanation');

    const data = response && response.data ? response.data : {};
    const alreadyDone = !!data.already_done;

    let earnedPoints = result === 'win' ? 30 : -10;

    if (typeof data.points !== 'undefined') {
      earnedPoints = parseInt(data.points, 10);
    }

    if (img) {
      img.src = rrGetImage(root, result);
      img.alt = result === 'win' ? 'Relational Rift gewonnen' : 'Relational Rift verloren';
      img.style.display = 'block';
    }

    if (text) {
      if (alreadyDone) {
        text.innerHTML = 'Diese Challenge wurde bereits gewertet.';
      } else if (result === 'win') {
        text.innerHTML = 'Du hast den richtigen Datenpfad gefunden und den Riss geschlossen.';
      } else {
        text.innerHTML = 'Der Datenpfad war nicht korrekt. Der SQL Sorcerer behält vorerst die Kontrolle.';
      }
    }

    if (points) {
      points.classList.remove('rr-win', 'rr-lose', 'rr-neutral');

      if (alreadyDone) {
        points.textContent = 'Bereits gewertet';
        points.classList.add('rr-neutral');
      } else if (earnedPoints > 0) {
        points.textContent = '+' + earnedPoints + ' Punkte';
        points.classList.add('rr-win');
      } else if (earnedPoints < 0) {
        points.textContent = earnedPoints + ' Punkte';
        points.classList.add('rr-lose');
      } else {
        points.textContent = '0 Punkte';
        points.classList.add('rr-neutral');
      }
    }

    if (selectedPathEl) {
      selectedPathEl.textContent = selectedPath || '';
    }

    if (explanationEl) {
      explanationEl.innerHTML = rrExplanation(resultKey);
    }

    rrShowPage(root, '.rr-page-result');
  }

  function rrInit(root){
    if (!root || root.dataset.rrPrepared === '1') return;

    const startImg = root.querySelector('.rr-main-img');
    const startImgUrl = root.getAttribute('data-rr-start-img') || '';

    if (startImg && startImgUrl) {
      startImg.src = startImgUrl;
    }

    rrShowPage(root, '.rr-page-start');
    root.dataset.rrPrepared = '1';
  }

  function rrPrepareAll(){
    document.querySelectorAll('#relationalRiftPopup').forEach(function(root){
      rrInit(root);
    });
  }

  function rrClosePopup(){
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
    const startBtn = e.target.closest('.rr-start-btn');

    if (startBtn) {
      e.preventDefault();
      e.stopPropagation();

      const root = rrGetRoot(startBtn);
      if (!root) return;

      rrShowPage(root, '.rr-page-game');
      return;
    }

    const answerBtn = e.target.closest('.rr-answer-btn');

    if (answerBtn) {
      e.preventDefault();
      e.stopPropagation();

      const root = rrGetRoot(answerBtn);
      if (!root) return;

      if (root.dataset.rrAnswered === '1') return;
      root.dataset.rrAnswered = '1';

      root.querySelectorAll('.rr-answer-btn').forEach(function(btn){
        btn.disabled = true;
      });

      const answer = answerBtn.getAttribute('data-rr-answer') || 'wrong';
      const resultKey = answerBtn.getAttribute('data-rr-result-key') || 'unknown';
      const selectedPath = answerBtn.getAttribute('data-rr-path') || answerBtn.textContent || '';
      const result = answer === 'right' ? 'win' : 'lose';

      rrPostResult(root, result).then(function(response){
        rrShowResult(root, result, response, resultKey, selectedPath);
      });

      return;
    }

    const closeBtn = e.target.closest('.rr-close-btn');
    if (closeBtn) {
      e.preventDefault();
      e.stopPropagation();
      rrClosePopup();
      return;
    }
  });

  rrPrepareAll();

  const observer = new MutationObserver(function(){
    rrPrepareAll();
  });

  observer.observe(document.body, {
    childList: true,
    subtree: true
  });

})();
</script>

<style>
/* ============================
   RELATIONAL RIFT POPUP
============================ */
#relationalRiftPopup {
  max-width: 620px !important;
  margin: 0 auto !important;
  padding: 14px 10px 4px !important;
  text-align: center !important;
  color: #111 !important;
  font-family: 'Nunito Sans', Arial, sans-serif !important;
}

#relationalRiftPopup * {
  box-sizing: border-box !important;
}

#relationalRiftPopup .rr-main-img,
#relationalRiftPopup .rr-result-img {
  display: block !important;
  width: 220px !important;
  max-width: 220px !important;
  height: auto !important;
  max-height: 30vh !important;
  object-fit: contain !important;
  margin: 0 auto 14px !important;
}

#relationalRiftPopup .rr-title {
  margin: 0 auto 14px !important;
  font-size: 30px !important;
  line-height: 1.15 !important;
  font-weight: 900 !important;
  color: #f9b000 !important;
  text-align: center !important;
}

#relationalRiftPopup .rr-text,
#relationalRiftPopup .rr-task,
#relationalRiftPopup .rr-result-text,
#relationalRiftPopup .rr-subtitle {
  max-width: 540px !important;
  margin: 0 auto 14px !important;
  font-size: 17px !important;
  line-height: 1.5 !important;
  font-weight: 500 !important;
  color: #111 !important;
  text-align: center !important;
}

#relationalRiftPopup .rr-subtitle {
  font-weight: 800 !important;
}

#relationalRiftPopup .rr-task {
  font-weight: 800 !important;
  margin-top: 16px !important;
}

#relationalRiftPopup .rr-info-box {
  max-width: 540px !important;
  margin: 0 auto 16px !important;
  padding: 12px 14px !important;
  background: #fff7df !important;
  border: 1px solid rgba(249, 176, 0, 0.45) !important;
  color: #111 !important;
  text-align: center !important;
  line-height: 1.5 !important;
}

#relationalRiftPopup .rr-answer-list {
  display: flex !important;
  flex-direction: column !important;
  gap: 10px !important;
  max-width: 560px !important;
  margin: 0 auto !important;
}

#relationalRiftPopup .rr-answer-btn {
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
  font-weight: 700 !important;
  box-shadow: none !important;
}

#relationalRiftPopup .rr-answer-btn:hover {
  border-color: #f9b000 !important;
  background: #fff7df !important;
}

#relationalRiftPopup .rr-answer-btn:disabled {
  cursor: default !important;
  opacity: .75 !important;
}

#relationalRiftPopup .rr-actions {
  margin-top: 18px !important;
  text-align: center !important;
}

#relationalRiftPopup .rr-btn {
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

#relationalRiftPopup .rr-result-box {
  max-width: 260px !important;
  margin: 14px auto 0 !important;
  padding: 12px 14px !important;
  background: #f7f7f7 !important;
  border: 1px solid #dddddd !important;
  text-align: center !important;
  font-weight: 900 !important;
}

#relationalRiftPopup .rr-result-points {
  display: inline-block !important;
  font-size: 20px !important;
  font-weight: 900 !important;
  color: #111 !important;
}

#relationalRiftPopup .rr-result-points.rr-win {
  color: #137333 !important;
}

#relationalRiftPopup .rr-result-points.rr-lose {
  color: #b3261e !important;
}

#relationalRiftPopup .rr-result-points.rr-neutral {
  color: #111 !important;
}

#relationalRiftPopup .rr-result-area {
  max-width: 560px !important;
  margin: 18px auto 0 !important;
  text-align: center !important;
}

#relationalRiftPopup .rr-label {
  margin: 14px auto 6px !important;
  font-size: 14px !important;
  font-weight: 900 !important;
  color: #111 !important;
  text-align: center !important;
}

#relationalRiftPopup .rr-selected-path {
  display: block !important;
  max-width: 560px !important;
  margin: 0 auto 10px !important;
  padding: 10px 12px !important;
  background: #f5f5f5 !important;
  border: 1px solid #dddddd !important;
  border-radius: 8px !important;
  color: #111 !important;
  font-family: Consolas, Monaco, monospace !important;
  font-size: 13px !important;
  line-height: 1.45 !important;
  text-align: left !important;
  white-space: pre-wrap !important;
  overflow-x: auto !important;
}

#relationalRiftPopup .rr-explanation {
  max-width: 520px !important;
  margin: 0 auto !important;
  font-size: 14px !important;
  line-height: 1.45 !important;
  color: #333 !important;
  text-align: center !important;
}

@media (max-width: 480px) {
  #relationalRiftPopup {
    max-width: 100% !important;
    padding: 8px 0 4px !important;
  }

  #relationalRiftPopup .rr-main-img,
  #relationalRiftPopup .rr-result-img {
    width: 180px !important;
    max-width: 180px !important;
  }

  #relationalRiftPopup .rr-title {
    font-size: 24px !important;
  }

  #relationalRiftPopup .rr-text,
  #relationalRiftPopup .rr-task,
  #relationalRiftPopup .rr-result-text,
  #relationalRiftPopup .rr-subtitle {
    font-size: 15px !important;
  }

  #relationalRiftPopup .rr-answer-btn {
    font-size: 13px !important;
  }
}
</style>
<?php }, 9999);