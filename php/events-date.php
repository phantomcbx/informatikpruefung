<?php
if ( ! defined('ABSPATH') ) exit;

/* ============================================================
   Eduma – Event-Datum: Tageszahl ausblenden
   Bestätigte Struktur:
     .thim-list-event .item-event .time-from
       <div class="date">26</div>      ← ausblenden
       <div class="month">Mai, 2026</div>
   ============================================================ */

add_action('wp_head', function() {
    if ( ! class_exists('Tribe__Events__Main') ) return;
    ?>
    <style id="ip-events-date-style">
      .thim-list-event .item-event .time-from .date {
        display: none !important;
      }
    </style>
    <?php
}, 99);
