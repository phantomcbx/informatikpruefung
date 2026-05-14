<?php
if ( ! defined('ABSPATH') ) exit;

/* ============================================================
   LearnPress / Eduma – Suche
   - nur Kurse + Lektionen
   - Kurse immer zuerst (SQL)
   - Badge Kurs/Lektion
   - Lektionen mit Excerpt rund um Suchbegriff
   - Suchwort gelb highlighten
   - Datum links durch kleines Kursbild ersetzen
   - bei Lektionen: Bild des zugehörigen Kurses, Link zum Kurs
   - großes Bild im Suchergebnis ausblenden
   ============================================================ */

/* ------------------------------------------------------------
   Basis: Suchquery auf Kurse + Lektionen beschränken
------------------------------------------------------------ */

add_filter('request', function( $vars ) {
    if ( is_admin() ) return $vars;

    if ( isset($vars['s']) && trim((string) $vars['s']) !== '' ) {
        $vars['post_type']   = ['lp_course', 'lp_lesson'];
        $vars['post_status'] = 'publish';
    }

    return $vars;
});

add_action('pre_get_posts', function( $q ) {
    if ( is_admin() || ! $q->is_main_query() || ! $q->is_search() ) return;

    $q->set('post_type', ['lp_course', 'lp_lesson']);
    $q->set('post_status', 'publish');
    $q->set('suppress_filters', false);
}, 1);

/* ------------------------------------------------------------
   Helper
------------------------------------------------------------ */

if ( ! function_exists('ip_search_is_front_search') ) {
    function ip_search_is_front_search() : bool {
        return ! is_admin() && is_search();
    }
}

if ( ! function_exists('ip_search_get_terms') ) {
    function ip_search_get_terms() : array {
        $raw = get_search_query(false);

        if ( ! is_string($raw) || trim($raw) === '' ) {
            return [];
        }

        $raw   = wp_strip_all_tags($raw);
        $parts = preg_split('/\s+/u', trim($raw));

        if ( ! is_array($parts) ) {
            return [];
        }

        $parts = array_filter(array_map('trim', $parts), function($v){
            return $v !== '';
        });

        return array_values(array_unique($parts));
    }
}

if ( ! function_exists('ip_search_highlight_text') ) {
    function ip_search_highlight_text( string $text ) : string {
        $terms   = ip_search_get_terms();
        $escaped = esc_html($text);

        if ( empty($terms) ) {
            return $escaped;
        }

        foreach ( $terms as $term ) {
            $quoted = preg_quote(esc_html($term), '/');
            $escaped = preg_replace(
                '/(' . $quoted . ')/iu',
                '<mark class="ip-search-highlight">$1</mark>',
                $escaped
            );
        }

        return $escaped;
    }
}

if ( ! function_exists('ip_search_build_context_excerpt') ) {
    function ip_search_build_context_excerpt( string $content, int $radius = 120 ) : string {
        $content = wp_strip_all_tags($content);
        $content = preg_replace('/\s+/u', ' ', $content);
        $content = trim((string) $content);

        if ( $content === '' ) {
            return '';
        }

        $terms = ip_search_get_terms();

        if ( empty($terms) ) {
            return wp_trim_words($content, 24, ' …');
        }

        $match_pos = null;
        $match_len = 0;

        foreach ( $terms as $term ) {
            if ( $term === '' ) continue;

            $pos = mb_stripos($content, $term, 0, 'UTF-8');
            if ( $pos !== false ) {
                $match_pos = (int) $pos;
                $match_len = mb_strlen($term, 'UTF-8');
                break;
            }
        }

        if ( $match_pos === null ) {
            return wp_trim_words($content, 24, ' …');
        }

        $start  = max(0, $match_pos - $radius);
        $length = ($radius * 2) + $match_len;

        $excerpt = mb_substr($content, $start, $length, 'UTF-8');
        $excerpt = trim($excerpt);

        if ( $start > 0 ) {
            $excerpt = '… ' . ltrim($excerpt);
        }

        $full_length = mb_strlen($content, 'UTF-8');
        if ( ($start + $length) < $full_length ) {
            $excerpt .= ' …';
        }

        return $excerpt;
    }
}

if ( ! function_exists('ip_search_get_course_for_lesson') ) {
    function ip_search_get_course_for_lesson( int $lesson_id ) {
        if ( function_exists('learn_press_get_course_by_item') ) {
            $course = learn_press_get_course_by_item($lesson_id);

            if ( is_numeric($course) ) {
                $course = get_post((int) $course);
            }

            if ( $course instanceof WP_Post ) {
                return $course;
            }
        }

        if ( function_exists('learn_press_get_item_course') ) {
            $course = learn_press_get_item_course($lesson_id);

            if ( is_numeric($course) ) {
                $course = get_post((int) $course);
            }

            if ( $course instanceof WP_Post ) {
                return $course;
            }
        }

        return null;
    }
}

if ( ! function_exists('ip_search_get_visual_target_for_post') ) {
    function ip_search_get_visual_target_for_post( WP_Post $post ) : array {
        if ( $post->post_type === 'lp_course' ) {
            return [
                'image_post_id' => $post->ID,
                'link_post_id'  => $post->ID,
                'type'          => 'course',
            ];
        }

        if ( $post->post_type === 'lp_lesson' ) {
            $course = ip_search_get_course_for_lesson($post->ID);

            if ( $course instanceof WP_Post ) {
                return [
                    'image_post_id' => $course->ID,
                    'link_post_id'  => $course->ID,
                    'type'          => 'lesson',
                ];
            }

            return [
                'image_post_id' => $post->ID,
                'link_post_id'  => $post->ID,
                'type'          => 'lesson',
            ];
        }

        return [
            'image_post_id' => $post->ID,
            'link_post_id'  => $post->ID,
            'type'          => 'other',
        ];
    }
}

if ( ! function_exists('ip_search_get_visual_target_data') ) {
    function ip_search_get_visual_target_data( WP_Post $post ) : array {
        $target = ip_search_get_visual_target_for_post($post);

        $image_post_id = (int) $target['image_post_id'];
        $link_post_id  = (int) $target['link_post_id'];
        $type          = (string) $target['type'];

        $thumb_url = '';
        if ( $image_post_id && has_post_thumbnail($image_post_id) ) {
            $thumb = wp_get_attachment_image_src(get_post_thumbnail_id($image_post_id), 'thumbnail');
            if ( is_array($thumb) && ! empty($thumb[0]) ) {
                $thumb_url = $thumb[0];
            }
        }

        return [
            'thumb_url' => $thumb_url,
            'link_url'  => get_permalink($link_post_id) ?: '',
            'type'      => $type,
        ];
    }
}

if ( ! function_exists('ip_search_get_best_excerpt_for_post') ) {
    function ip_search_get_best_excerpt_for_post( WP_Post $post ) : string {
        if ( $post->post_type === 'lp_lesson' ) {
            $base = $post->post_content ?: $post->post_excerpt ?: $post->post_title;
            return ip_search_build_context_excerpt((string) $base, 120);
        }

        $base = $post->post_excerpt ?: $post->post_content ?: $post->post_title;
        return wp_trim_words(wp_strip_all_tags((string) $base), 22, ' …');
    }
}

/* ------------------------------------------------------------
   SQL-Sortierung: Kurse zuerst
   -> Pagination bleibt korrekt
------------------------------------------------------------ */

add_filter('posts_clauses', function( $clauses, $query ) {
    global $wpdb;

    if ( is_admin() || ! $query instanceof WP_Query || ! $query->is_main_query() || ! $query->is_search() ) {
        return $clauses;
    }

    $search_terms = ip_search_get_terms();
    $title_score_parts = [];

    foreach ( $search_terms as $term ) {
        $like = '%' . $wpdb->esc_like($term) . '%';
        $title_score_parts[] = $wpdb->prepare(
            "CASE WHEN {$wpdb->posts}.post_title LIKE %s THEN 1 ELSE 0 END",
            $like
        );
    }

    $title_score_sql = '0';
    if ( ! empty($title_score_parts) ) {
        $title_score_sql = '(' . implode(' + ', $title_score_parts) . ')';
    }

    $course_first_sql = "CASE WHEN {$wpdb->posts}.post_type = 'lp_course' THEN 0 ELSE 1 END";

    $clauses['orderby'] = $course_first_sql . " ASC, " . $title_score_sql . " DESC, {$wpdb->posts}.post_date DESC";

    return $clauses;
}, 20, 2);

/* ------------------------------------------------------------
   Ergebnis-Klassen
------------------------------------------------------------ */

add_filter('post_class', function( $classes, $class = [], $post_id = 0 ) {
    if ( is_admin() || ! ip_search_is_front_search() ) {
        return $classes;
    }

    $post = get_post($post_id);
    if ( ! $post ) {
        return $classes;
    }

    if ( $post->post_type === 'lp_course' ) {
        $classes[] = 'ip-search-result';
        $classes[] = 'ip-search-course';
    } elseif ( $post->post_type === 'lp_lesson' ) {
        $classes[] = 'ip-search-result';
        $classes[] = 'ip-search-lesson';
    }

    return $classes;
}, 10, 3);

/* ------------------------------------------------------------
   Excerpt anpassen:
   - Badge
   - Highlighting
   - versteckte Metadaten für JS
------------------------------------------------------------ */

add_filter('get_the_excerpt', function( $excerpt, $post ) {
    if ( is_admin() || ! ip_search_is_front_search() ) {
        return $excerpt;
    }

    if ( ! $post instanceof WP_Post ) {
        return $excerpt;
    }

    if ( $post->post_type !== 'lp_course' && $post->post_type !== 'lp_lesson' ) {
        return $excerpt;
    }

    return ip_search_get_best_excerpt_for_post($post);
}, 20, 2);

add_filter('the_excerpt', function( $excerpt ) {
    if ( is_admin() || ! ip_search_is_front_search() ) {
        return $excerpt;
    }

    $post = get_post();
    if ( ! $post instanceof WP_Post ) {
        return $excerpt;
    }

    if ( $post->post_type !== 'lp_course' && $post->post_type !== 'lp_lesson' ) {
        return $excerpt;
    }

    $excerpt = wp_strip_all_tags((string) $excerpt);
    $excerpt = trim($excerpt);

    $visual = ip_search_get_visual_target_data($post);

    $type_class = ($visual['type'] === 'course') ? 'ip-search-type-course' : 'ip-search-type-lesson';
    $type_label = ($visual['type'] === 'course') ? 'Kurs' : 'Lektion';

    $meta = '<div class="ip-search-meta"'
          . ' data-thumb-url="' . esc_attr($visual['thumb_url']) . '"'
          . ' data-link-url="' . esc_attr($visual['link_url']) . '"'
          . ' data-type="' . esc_attr($visual['type']) . '"'
          . ' style="display:none !important"></div>';

    $badge = '<div class="ip-search-type-wrap"><span class="ip-search-type ' . esc_attr($type_class) . '">' . esc_html($type_label) . '</span></div>';

    $text = $excerpt !== '' ? '<div class="ip-search-excerpt-text">' . ip_search_highlight_text($excerpt) . '</div>' : '';

    return '<div class="ip-search-excerpt">' . $meta . $badge . $text . '</div>';
}, 20);

/* ------------------------------------------------------------
   Styling
------------------------------------------------------------ */

add_action('wp_head', function() {
    if ( ! ip_search_is_front_search() ) return;
    ?>
    <style>
      /* --- Highlight --- */
      .ip-search-highlight {
        background: #f9b000;
        color: #111;
        padding: 0 2px;
        border-radius: 2px;
      }

      /* --- Excerpt-Block --- */
      .ip-search-excerpt {
        margin-top: 8px;
        line-height: 1.6;
      }

      .ip-search-excerpt-text {
        display: block;
      }

      /* --- Badges --- */
      .ip-search-type-wrap {
        margin-bottom: 8px;
      }

      .ip-search-type {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        line-height: 1.4;
        vertical-align: middle;
      }

      .ip-search-type-course {
        background: #f9b000;
        color: #111;
      }

      .ip-search-type-lesson {
        background: #111;
        color: #f9b000;
      }

      /* -----------------------------------------------------------
         Datumsblock: Wrapper unsichtbar machen, Bild einblenden
         Eduma rendert das Datum in .content-date-search (o.ä.)
         Der JS ersetzt den Inhalt – CSS sorgt für korrektes Layout
      ----------------------------------------------------------- */

      /* Datumsblock-Container: Originale Texte ausblenden */
      .ip-search-date-box .day,
      .ip-search-date-box .month,
      .ip-search-date-box .year,
      .ip-search-date-box time,
      .ip-search-date-box .date,
      .ip-search-date-box .entry-date,
      .ip-search-date-box span:not(.ip-search-date-thumb-inner) {
        display: none !important;
      }

      /* Container für das Kursbild */
      .ip-search-date-box {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        /* Breite/Höhe von Edumas Datumsspalte beibehalten */
        min-width: 70px !important;
        padding: 0 !important;
      }

      /* Link-Wrapper */
      .ip-search-date-thumb-link {
        display: block !important;
        width: 80px !important;
        height: 80px !important;
        flex-shrink: 0 !important;
        text-decoration: none !important;
        border-radius: 8px !important;
        overflow: hidden !important;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15) !important;
        transition: opacity 0.2s ease, transform 0.2s ease !important;
      }

      .ip-search-date-thumb-link:hover {
        opacity: 0.85 !important;
        transform: scale(1.03) !important;
      }

      /* Das Bild selbst */
      .ip-search-date-thumb {
        width: 80px !important;
        height: 80px !important;
        object-fit: cover !important;
        display: block !important;
      }

      /* Platzhalter wenn kein Bild vorhanden */
      .ip-search-date-placeholder {
        width: 80px !important;
        height: 80px !important;
        border-radius: 8px !important;
        background: #f9b000 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 28px !important;
        color: #111 !important;
        font-weight: 900 !important;
        flex-shrink: 0 !important;
      }

      /* Große Bilder im Suchergebnis ausblenden */
      .search article.ip-search-result .post-thumbnail,
      .search article.ip-search-result .entry-thumbnail,
      .search article.ip-search-result .thumbnail,
      .search article.ip-search-result .featured-image,
      .search article.ip-search-result .course-thumbnail,
      .search article.ip-search-result .course-cover,
      .search article.ip-search-result .wp-post-image:not(.ip-search-date-thumb) {
        display: none !important;
      }
    </style>
    <?php
}, 99);

/* ------------------------------------------------------------
   JS:
   - Datum-Block durch Kursbild ersetzen (Eduma-spezifisch)
   - Fallback auf generische Selektoren
   - große Ergebnisbilder im Artikel verstecken
------------------------------------------------------------ */

add_action('wp_footer', function() {
    if ( ! ip_search_is_front_search() ) return;
    ?>
    <script>
    (function(){
      'use strict';

      /* -------------------------------------------------------
         Eduma-spezifische Selektoren für den Datums-Container,
         sortiert von spezifisch nach generisch.
         Im Browser: rechtsklick auf Datum → "Untersuchen" zeigt
         den exakten Klassennamen falls keiner greift.
      ------------------------------------------------------- */
      var DATE_SELECTORS = [
        /* Eduma / ThimPress typische Klassen */
        '.content-date-search',
        '.search-date',
        '.item-date',
        '.post-date-box',
        '.date-box',
        /* Eduma Blog-Layout */
        '.content-search .left-box',
        '.content-search > .left',
        /* ThimPress generisch */
        '.thim-date',
        '.blog-date-box',
        /* Ältere Eduma-Versionen */
        '.date-comments',
        '.wrapper-date',
        /* WordPress-Standard */
        '.posted-on',
        '.entry-date',
        '.post-date',
        '.date'
      ];

      /* Hole den Datums-Container eines Artikels */
      function findDateBox(article) {
        for (var i = 0; i < DATE_SELECTORS.length; i++) {
          var el = article.querySelector(DATE_SELECTORS[i]);
          /* Nicht aus dem eigenen Excerpt-Block nehmen */
          if (el && !el.closest('.ip-search-excerpt')) {
            return el;
          }
        }

        /*
         * Letzter Fallback: Suche nach einem Element, das
         * nur eine Zahl (Tag) und daneben Monatstext enthält.
         * Typisch für Eduma: <div>26<span>JUNI</span></div>
         */
        var allDivs = article.querySelectorAll('div, span, aside');
        for (var j = 0; j < allDivs.length; j++) {
          var el2 = allDivs[j];
          if (el2.closest('.ip-search-excerpt')) continue;
          var txt = el2.textContent || '';
          /* Muster: kurzer Text mit Ziffer + Monat */
          if (/^\s*\d{1,2}\s*[A-Za-zÄÖÜäöü]{3,}\s*$/.test(txt.trim())) {
            return el2;
          }
        }

        return null;
      }

      /* Alle Artikel mit ip-search-meta sammeln */
      function getSearchArticles() {
        var metas = document.querySelectorAll('.ip-search-meta');
        var articles = [];
        var seen = new Set();

        metas.forEach(function(meta) {
          var article = meta.closest('article');
          if (!article) return;
          if (seen.has(article)) return;
          seen.add(article);
          articles.push(article);
        });

        return articles;
      }

      /* Datums-Container durch Kursbild ersetzen */
      function replaceDateWithImage(article) {
        if (!article || article.dataset.ipDone === '1') return;

        var meta = article.querySelector('.ip-search-meta');
        if (!meta) return;

        var thumbUrl = meta.getAttribute('data-thumb-url') || '';
        var linkUrl  = meta.getAttribute('data-link-url')  || '';

        var dateBox = findDateBox(article);
        if (!dateBox) return;

        /* Klasse setzen (CSS greift darüber) */
        dateBox.classList.add('ip-search-date-box');

        if (thumbUrl && linkUrl) {
          /* Bild vorhanden → als klickbares Bild anzeigen */
          dateBox.innerHTML =
            '<a class="ip-search-date-thumb-link" href="' + encodeURI(linkUrl) + '" title="Zum Kurs">' +
              '<img class="ip-search-date-thumb" src="' + thumbUrl + '" alt="Kursbild" loading="lazy">' +
            '</a>';
        } else if (linkUrl) {
          /* Kein Bild → farbigen Platzhalter anzeigen */
          dateBox.innerHTML =
            '<a class="ip-search-date-thumb-link" href="' + encodeURI(linkUrl) + '" title="Zum Kurs">' +
              '<div class="ip-search-date-placeholder">📚</div>' +
            '</a>';
        } else {
          /* Wirklich nichts → Datum einfach leeren */
          dateBox.innerHTML = '<div class="ip-search-date-placeholder">📚</div>';
        }

        article.dataset.ipDone = '1';
      }

      /* Große Bilder im Artikel ausblenden */
      function hideLargeImages(article) {
        if (!article) return;

        article.querySelectorAll('img').forEach(function(img) {
          if (img.classList.contains('ip-search-date-thumb')) return;
          if (img.closest('.ip-search-date-box'))             return;
          if (img.closest('.ip-search-excerpt'))              return;

          var wrap = img.closest(
            '.post-thumbnail, .entry-thumbnail, .thumbnail, ' +
            '.featured-image, .course-thumbnail, .course-cover, figure'
          );

          if (wrap && !wrap.closest('.ip-search-date-box')) {
            wrap.style.display = 'none';
          } else {
            img.style.display = 'none';
          }
        });
      }

      /* Alles zusammen */
      function processResults() {
        getSearchArticles().forEach(function(article) {
          replaceDateWithImage(article);
          hideLargeImages(article);
        });
      }

      /* Ausführen: sofort + nach DOMContentLoaded + nach load */
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', processResults);
      } else {
        processResults();
      }
      window.addEventListener('load', processResults);

      /* MutationObserver für dynamisch nachgeladene Inhalte */
      var observer = new MutationObserver(function(mutations) {
        var relevant = mutations.some(function(m) {
          return m.addedNodes.length > 0;
        });
        if (relevant) processResults();
      });

      observer.observe(document.body, { childList: true, subtree: true });
    })();
    </script>
    <?php
}, 99);
