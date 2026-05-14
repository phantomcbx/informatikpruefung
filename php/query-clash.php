<?php
if ( ! defined('ABSPATH') ) exit;

/**
 * query-clash.php
 * ------------------------------------------------------------
 * SQL Sorcerer Minigame: Query Clash
 * - HTML im Popup bleibt reines HTML
 * - JavaScript wird über wp_footer ausgegeben
 * - Punkte werden per AJAX vergeben
 * - Pro User und Challenge nur einmal wertbar
 */

/* ============================
   NONCE SHORTCODE
============================ */
add_shortcode('query_clash_nonce', function () {
  if ( ! is_user_logged_in() ) {
    return '';
  }

  return '<span class="query-clash-nonce" data-nonce="' . esc_attr( wp_create_nonce('query_clash_result') ) . '" style="display:none;"></span>';
});


/* ============================
   PUNKTE HELPER
============================ */
function ip_query_clash_change_points($user_id, $points) {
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
   AJAX: QUERY CLASH RESULT
============================ */
add_action('wp_ajax_ip_query_clash_result', 'ip_query_clash_result_ajax');

function ip_query_clash_result_ajax() {
  if ( ! is_user_logged_in() ) {
    wp_send_json_error(array(
      'message' => 'not-logged-in'
    ));
  }

  $nonce = isset($_POST['nonce']) ? sanitize_text_field( wp_unslash($_POST['nonce']) ) : '';

  if ( ! wp_verify_nonce($nonce, 'query_clash_result') ) {
    wp_send_json_error(array(
      'message' => 'invalid-nonce'
    ));
  }

  $user_id = get_current_user_id();

  $result = isset($_POST['result']) ? sanitize_key( wp_unslash($_POST['result']) ) : '';
  $challenge = isset($_POST['challenge']) ? sanitize_key( wp_unslash($_POST['challenge']) ) : 'sql_sorcerer_query_clash_1';

  if ( ! in_array($result, array('win', 'lose'), true) ) {
    wp_send_json_error(array(
      'message' => 'invalid-result'
    ));
  }

  if ( empty($challenge) ) {
    $challenge = 'sql_sorcerer_query_clash_1';
  }

  $meta_key = '_ip_query_clash_done_' . $challenge;

  if ( get_user_meta($user_id, $meta_key, true) ) {
    wp_send_json_success(array(
      'already_done' => true,
      'points'       => 0,
      'message'      => 'already-rated'
    ));
  }

  $points = ($result === 'win') ? 30 : -10;

  ip_query_clash_change_points($user_id, $points);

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

  function qcGetRoot(el){
    return el ? el.closest('#queryClashPopup') : null;
  }

  function qcGetNonce(root){
    const el = root ? root.querySelector('.query-clash-nonce') : null;
    return el ? (el.getAttribute('data-nonce') || '') : '';
  }

  function qcShowPage(root, pageSelector){
    if (!root) return;

    root.querySelectorAll('.qc-page').forEach(function(page){
      page.style.display = 'none';
    });

    const pageToShow = root.querySelector(pageSelector);

    if (pageToShow) {
      pageToShow.style.display = 'block';
    }
  }

  function qcGetImage(root, result){
    if (!root) return '';

    if (result === 'win') {
      return root.getAttribute('data-qc-win-img') || '';
    }

    if (result === 'lose') {
      return root.getAttribute('data-qc-lose-img') || '';
    }

    return root.getAttribute('data-qc-start-img') || '';
  }

  function qcResultText(result){
    if (result === 'win') {
      return 'Query erfolgreich ausgeführt. Der Zauber wurde gebrochen.';
    }

    return 'Die Query war leider nicht korrekt. Der SQL Sorcerer bleibt mächtig.';
  }

  function qcResultPointsText(points, alreadyDone){
    if (alreadyDone) {
      return 'Diese Challenge wurde bereits gewertet.';
    }

    if (points > 0) {
      return '+' + points + ' Punkte';
    }

    if (points < 0) {
      return points + ' Punkte';
    }

    return '0 Punkte';
  }

  function qcPostResult(root, result){
    const nonce = qcGetNonce(root);
    const challenge = root.getAttribute('data-qc-challenge') || 'sql_sorcerer_query_clash_1';

    const body = new URLSearchParams({
      action: 'ip_query_clash_result',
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

function qcEscapeHtml(str){
  return String(str || '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

function qcQueryOutputHtml(resultKey){
  if (resultKey === 'right') {
    return '' +
      '<table class="qc-output-table">' +
        '<thead>' +
          '<tr>' +
            '<th>id</th>' +
            '<th>name</th>' +
            '<th>klasse</th>' +
            '<th>punkte</th>' +
          '</tr>' +
        '</thead>' +
        '<tbody>' +
          '<tr>' +
            '<td>1</td>' +
            '<td>Alex</td>' +
            '<td>FIAE</td>' +
            '<td>80</td>' +
          '</tr>' +
          '<tr>' +
            '<td>4</td>' +
            '<td>Sara</td>' +
            '<td>FIAE</td>' +
            '<td>70</td>' +
          '</tr>' +
        '</tbody>' +
      '</table>';
  }

  if (resultKey === 'wrong_or') {
    return '' +
      '<table class="qc-output-table">' +
        '<thead>' +
          '<tr>' +
            '<th>id</th>' +
            '<th>name</th>' +
            '<th>klasse</th>' +
            '<th>punkte</th>' +
          '</tr>' +
        '</thead>' +
        '<tbody>' +
          '<tr>' +
            '<td>1</td>' +
            '<td>Alex</td>' +
            '<td>FIAE</td>' +
            '<td>80</td>' +
          '</tr>' +
          '<tr>' +
            '<td>2</td>' +
            '<td>Mira</td>' +
            '<td>FISI</td>' +
            '<td>95</td>' +
          '</tr>' +
          '<tr>' +
            '<td>4</td>' +
            '<td>Sara</td>' +
            '<td>FIAE</td>' +
            '<td>70</td>' +
          '</tr>' +
        '</tbody>' +
      '</table>' +
      '<p class="qc-output-hint">Diese Query liefert zu viele Datensätze, weil <strong>OR</strong> breiter filtert als gesucht.</p>';
  }

  if (resultKey === 'wrong_lt') {
    return '' +
      '<table class="qc-output-table">' +
        '<thead>' +
          '<tr>' +
            '<th>name</th>' +
          '</tr>' +
        '</thead>' +
        '<tbody>' +
          '<tr>' +
            '<td>Tom</td>' +
          '</tr>' +
        '</tbody>' +
      '</table>' +
      '<p class="qc-output-hint">Diese Query sucht nach weniger als 50 Punkten und gibt außerdem nur die Spalte <strong>name</strong> aus.</p>';
  }

  return '<p class="qc-output-hint">Kein Ergebnis gefunden.</p>';
}

function qcShowResult(root, result, response, resultKey, selectedQuery){
  const img = root.querySelector('.qc-result-img');
  const text = root.querySelector('.qc-result-text');
  const points = root.querySelector('.qc-result-points');
  const selectedQueryEl = root.querySelector('.qc-selected-query');
  const queryOutputEl = root.querySelector('.qc-query-output');

  const data = response && response.data ? response.data : {};
  const alreadyDone = !!data.already_done;

  let earnedPoints = result === 'win' ? 30 : -10;

  if (typeof data.points !== 'undefined') {
    earnedPoints = parseInt(data.points, 10);
  }

  if (img) {
    img.src = qcGetImage(root, result);
    img.alt = result === 'win' ? 'Query Clash gewonnen' : 'Query Clash verloren';
    img.style.display = 'block';
  }

  if (text) {
    if (alreadyDone) {
      text.innerHTML = 'Diese Query-Clash-Challenge wurde bereits gewertet.';
    } else if (result === 'win') {
      text.innerHTML = 'Query erfolgreich ausgeführt. Der Zauber wurde gebrochen.';
    } else {
      text.innerHTML = 'Die Query wurde ausgeführt, aber sie löst die Aufgabe nicht korrekt.';
    }
  }

  if (points) {
    points.classList.remove('qc-win', 'qc-lose', 'qc-neutral');

    if (alreadyDone) {
      points.textContent = 'Bereits gewertet';
      points.classList.add('qc-neutral');
    } else if (earnedPoints > 0) {
      points.textContent = '+' + earnedPoints + ' Punkte';
      points.classList.add('qc-win');
    } else if (earnedPoints < 0) {
      points.textContent = earnedPoints + ' Punkte';
      points.classList.add('qc-lose');
    } else {
      points.textContent = '0 Punkte';
      points.classList.add('qc-neutral');
    }
  }

  if (selectedQueryEl) {
    selectedQueryEl.textContent = selectedQuery || '';
  }

  if (queryOutputEl) {
    queryOutputEl.innerHTML = qcQueryOutputHtml(resultKey);
  }

  qcShowPage(root, '.qc-page-result');
}

  function qcInit(root){
    if (!root || root.dataset.qcPrepared === '1') return;

    const startImg = root.querySelector('.qc-main-img');
    const startImgUrl = root.getAttribute('data-qc-start-img') || '';

    if (startImg && startImgUrl) {
      startImg.src = startImgUrl;
    }

    qcShowPage(root, '.qc-page-start');

    root.dataset.qcPrepared = '1';
  }

  function qcPrepareAll(){
    document.querySelectorAll('#queryClashPopup').forEach(function(root){
      qcInit(root);
    });
  }

  document.addEventListener('click', function(e){
    const startBtn = e.target.closest('.qc-start-btn');

    if (startBtn) {
      e.preventDefault();
      e.stopPropagation();

      const root = qcGetRoot(startBtn);
      if (!root) return;

      qcShowPage(root, '.qc-page-game');
      return;
    }

    const answerBtn = e.target.closest('.qc-answer-btn');

    if (answerBtn) {
      e.preventDefault();
      e.stopPropagation();

      const root = qcGetRoot(answerBtn);
      if (!root) return;

      if (root.dataset.qcAnswered === '1') return;
      root.dataset.qcAnswered = '1';

      root.querySelectorAll('.qc-answer-btn').forEach(function(btn){
        btn.disabled = true;
      });

const answer = answerBtn.getAttribute('data-qc-answer') || 'wrong';
const resultKey = answerBtn.getAttribute('data-qc-result-key') || 'unknown';
const selectedQuery = answerBtn.getAttribute('data-qc-query') || answerBtn.textContent || '';

const result = answer === 'right' ? 'win' : 'lose';

qcPostResult(root, result).then(function(response){
  qcShowResult(root, result, response, resultKey, selectedQuery);
});
      return;
    }
  });

  qcPrepareAll();

  const observer = new MutationObserver(function(){
    qcPrepareAll();
  });

  observer.observe(document.body, {
    childList: true,
    subtree: true
  });

})();
</script>

<style>
/* ============================
   QUERY CLASH POPUP
============================ */
#queryClashPopup {
  max-width: 620px !important;
  margin: 0 auto !important;
  padding: 14px 10px 4px !important;
  text-align: center !important;
  color: #111 !important;
  font-family: 'Nunito Sans', Arial, sans-serif !important;
}

#queryClashPopup * {
  box-sizing: border-box !important;
}

#queryClashPopup .qc-main-img,
#queryClashPopup .qc-result-img {
  display: block !important;
  width: 220px !important;
  max-width: 220px !important;
  height: auto !important;
  max-height: 30vh !important;
  object-fit: contain !important;
  margin: 0 auto 14px !important;
}

#queryClashPopup .qc-title {
  margin: 0 auto 14px !important;
  font-size: 30px !important;
  line-height: 1.15 !important;
  font-weight: 900 !important;
  color: #f9b000 !important;
  text-align: center !important;
}

#queryClashPopup .qc-text,
#queryClashPopup .qc-task,
#queryClashPopup .qc-result-text {
  max-width: 540px !important;
  margin: 0 auto 14px !important;
  font-size: 17px !important;
  line-height: 1.5 !important;
  font-weight: 500 !important;
  color: #111 !important;
  text-align: center !important;
}

#queryClashPopup .qc-task {
  font-weight: 800 !important;
  margin-top: 16px !important;
}

#queryClashPopup .qc-table-wrap {
  max-width: 540px !important;
  margin: 0 auto 16px !important;
  overflow-x: auto !important;
}

#queryClashPopup .qc-table {
  width: 100% !important;
  border-collapse: collapse !important;
  background: #fff !important;
  color: #111 !important;
  font-size: 14px !important;
}

#queryClashPopup .qc-table th,
#queryClashPopup .qc-table td {
  border: 1px solid #dddddd !important;
  padding: 8px 10px !important;
  text-align: center !important;
}

#queryClashPopup .qc-table th {
  background: #fff7df !important;
  font-weight: 900 !important;
}

#queryClashPopup .qc-answer-list {
  display: flex !important;
  flex-direction: column !important;
  gap: 10px !important;
  max-width: 560px !important;
  margin: 0 auto !important;
}

#queryClashPopup .qc-answer-btn {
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

#queryClashPopup .qc-answer-btn:hover {
  border-color: #f9b000 !important;
  background: #fff7df !important;
}

#queryClashPopup .qc-answer-btn:disabled {
  cursor: default !important;
  opacity: .75 !important;
}

#queryClashPopup .qc-answer-btn code {
  white-space: normal !important;
  color: #111 !important;
  background: transparent !important;
  font-family: Consolas, Monaco, monospace !important;
  font-size: 14px !important;
}

#queryClashPopup .qc-actions {
  margin-top: 18px !important;
  text-align: center !important;
}

#queryClashPopup .qc-btn {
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

#queryClashPopup .qc-result-box {
  max-width: 260px !important;
  margin: 14px auto 0 !important;
  padding: 12px 14px !important;
  background: #f7f7f7 !important;
  border: 1px solid #dddddd !important;
  text-align: center !important;
  font-weight: 900 !important;
}

#queryClashPopup .qc-result-points {
  display: inline-block !important;
  font-size: 20px !important;
  font-weight: 900 !important;
  color: #111 !important;
}

#queryClashPopup .qc-result-points.qc-win {
  color: #137333 !important;
}

#queryClashPopup .qc-result-points.qc-lose {
  color: #b3261e !important;
}

#queryClashPopup .qc-result-points.qc-neutral {
  color: #111 !important;
}
#queryClashPopup .qc-query-result-area {
  max-width: 560px !important;
  margin: 18px auto 0 !important;
  text-align: center !important;
}

#queryClashPopup .qc-query-label {
  margin: 14px auto 6px !important;
  font-size: 14px !important;
  font-weight: 900 !important;
  color: #111 !important;
  text-align: center !important;
}

#queryClashPopup .qc-selected-query {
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

#queryClashPopup .qc-output-table {
  width: 100% !important;
  border-collapse: collapse !important;
  background: #fff !important;
  color: #111 !important;
  font-size: 14px !important;
  margin: 0 auto !important;
}

#queryClashPopup .qc-output-table th,
#queryClashPopup .qc-output-table td {
  border: 1px solid #dddddd !important;
  padding: 8px 10px !important;
  text-align: center !important;
}

#queryClashPopup .qc-output-table th {
  background: #fff7df !important;
  font-weight: 900 !important;
}

#queryClashPopup .qc-output-hint {
  max-width: 520px !important;
  margin: 10px auto 0 !important;
  font-size: 14px !important;
  line-height: 1.45 !important;
  color: #333 !important;
  text-align: center !important;
}
	
@media (max-width: 480px) {
  #queryClashPopup {
    max-width: 100% !important;
    padding: 8px 0 4px !important;
  }

  #queryClashPopup .qc-main-img,
  #queryClashPopup .qc-result-img {
    width: 180px !important;
    max-width: 180px !important;
  }

  #queryClashPopup .qc-title {
    font-size: 24px !important;
  }

  #queryClashPopup .qc-text,
  #queryClashPopup .qc-task,
  #queryClashPopup .qc-result-text {
    font-size: 15px !important;
  }

  #queryClashPopup .qc-answer-btn,
  #queryClashPopup .qc-answer-btn code {
    font-size: 13px !important;
  }
}
</style>
<?php }, 9999);