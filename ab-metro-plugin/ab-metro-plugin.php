<?php

/**
 * Plugin Name: Metro Report Enhancements
 * Description: Adds reading time indicators, breaking news labels, and custom editorial The Metro Report news site.
 * Version: 1.0
 * Author: Apollo B
 */

// Security: Prevent direct access to this file
if (! defined('ABSPATH')) {
  exit;
}


// -------------------------------------------------------
// FILTER HOOK: Add Reading Time Indicator to Posts
//
// Filters the_content to prepend a reading time bar
// above every single blog post. Like post-info-bar,
// but with custom styling for Metro Report.
// -------------------------------------------------------
function ab_add_reading_time_indicator($content)
{

  // Only apply to single posts, not pages or archives
  if (! is_single() || ! in_the_loop()) {
    return $content;
  }

  // Calculate reading time based on 200 words per minute
  $word_count = str_word_count(strip_tags($content));
  $reading_time = ceil($word_count / 200);

  // Build the reading time bar HTML
  $reading_bar = '
        <div style="
            background: linear-gradient(135deg, #1a3a52 0%, #2E75B6 100%);
            color: white;
            padding: 16px 20px;
            margin-bottom: 25px;
            border-radius: 6px;
            font-family: \'Segoe UI\', Arial, sans-serif;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        ">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24"><path fill="currentColor" d="M22 9V7h-1V5h-1V4h-1V3h-2V2h-2V1H9v1H7v1H5v1H4v1H3v2H2v2H1v6h1v2h1v2h1v1h1v1h2v1h2v1h6v-1h2v-1h2v-1h1v-1h1v-2h1v-2h1V9zm-9 7v-1h-1v-1h-1V5h2v8h1v1h1v1h1v1h-1v1h-1v-1z"/></svg>
            <span><strong>' . esc_html($reading_time) . ' min read</strong> • ' . esc_html(number_format($word_count)) . ' words</span>
        </div>
    ';

  // Return the bar prepended to the content
  return $reading_bar . $content;
}

add_filter('the_content', 'ab_add_reading_time_indicator');


// -------------------------------------------------------
// ACTION HOOK: Add Metro Report Credit in Footer
//
// Hooks to wp_footer to add a customized credit
// message in the site footer on every page.
// -------------------------------------------------------
function ab_add_metro_footer_credit()
{

  $footer_html = '
        <footer style="
            text-align: center;
            padding: 16px 0;
            border-top: 1px solid #ddd;
            margin-top: 0px;
            font-size: 12px;
            color: #666;
            font-family: Arial, sans-serif;
        ">
            <p>Powered by <strong>Metro Report Enhancements</strong> | Delivering news with precision and insight</p>
        </footer>
    ';

  echo $footer_html;
}

add_action('wp_footer', 'ab_add_metro_footer_credit');


// -------------------------------------------------------
// SHORTCODE: [breaking_news] Label
//
// Creates a styled breaking news badge that editors
// can drop into any post or page to highlight urgent news.
//
// Usage:
//   [breaking_news category="Politics"]
//   [breaking_news]  (uses default "Breaking News")
// -------------------------------------------------------
function ab_breaking_news_shortcode($atts)
{

  // Define default attribute
  $atts = shortcode_atts(
    array(
      'category' => 'Breaking News'
    ),
    $atts,
    'breaking_news'
  );

  // Build the breaking news badge
  $badge_html = '
        <div style="
            display: flex;
            width: fit-content;
            justify-content: center;
            align-items: center;
            gap: 6px;
            background: #DC143C;
            color: white;
            padding: 8px 14px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-family: Arial, sans-serif;
            box-shadow: 0 2px 6px rgba(220, 20, 60, 0.3);
            margin-bottom: 16px;
        ">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 32 32"><path fill="currentColor" d="M30.48 9.14h-1.53V6.09h-1.52V4.57H25.9V3.05h-3.04V1.52h-3.05V0h-7.62v1.52H9.14v1.53H6.09v1.52H4.57v1.52H3.05v3.05H1.52v3.05H0v7.62h1.52v3.05h1.53v3.04h1.52v1.53h1.52v1.52h3.05v1.53h3.05V32h7.62v-1.52h3.05v-1.53h3.04v-1.52h1.53V25.9h1.52v-3.04h1.53v-3.05H32v-7.62h-1.52ZM19.81 25.9h-1.52v1.53h-4.58V25.9h-1.52v-4.57h1.52v-1.52h4.58v1.52h1.52Zm1.52-12.19h-1.52v3.05h-1.52v1.53h-4.58v-1.53h-1.52v-3.05h-1.52V6.09h1.52V4.57h7.62v1.52h1.52Z"/><path fill="currentColor" d="M18.29 7.62h1.52v4.57h-1.52Zm-1.53-1.53h1.53v1.53h-1.53Z"/></svg> ' . esc_html($atts['category']) . '
        </div>
    ';

  return $badge_html;
}

add_shortcode('breaking_news', 'ab_breaking_news_shortcode');
