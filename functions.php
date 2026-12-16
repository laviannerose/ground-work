<?php
function add_custom_script() {
    wp_enqueue_script('custom_script');
  }
  add_action( 'wp_enqueue_scripts', 'add_custom_script' );

  function no_more_jquery(){
      wp_deregister_script('jquery');
  }
  add_action('wp_enqueue_scripts', 'no_more_jquery');

  function disable_emojis() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
    add_filter( 'tiny_mce_plugins', 'disable_emojis_tinymce' );
  }
  add_action( 'init', 'disable_emojis' );

  function disable_emojis_tinymce($plugins) {
    if ( is_array( $plugins ) ) {
      return array_diff( $plugins, array( 'wpemoji' ) );
    } else {
      return array();
    }
  }

  add_theme_support( 'post-thumbnails' ); 

  add_filter( "the_excerpt", "add_class_to_excerpt" );
  function add_class_to_excerpt( $excerpt ) {
    $url = 'http://' . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];

    if (strpos($url,'news') !== false) {
      return str_replace('<p', '<p class="news__text"', $excerpt);
    }
  }

  //get archive months
  function wp_custom_archive($args = '') {
    global $wpdb, $wp_locale;
  
    $defaults = array(
      'limit' => '4',
      'format' => 'html', 'before' => '<img class="news__filter-icon" src="http://201908547188.tmp.que.ne.jp/wp-content/themes/ground_work/src/img/date_arrow.png" />',
      'after' => '', 'show_post_count' => false,
      'echo' => 1
    );
  
    $r = wp_parse_args( $args, $defaults );
    extract( $r, EXTR_SKIP );
  
    if ( '' != $limit ) {
      $limit = absint($limit);
      $limit = ' LIMIT '.$limit;
    }
  
    // over-ride general date format ? 0 = no: use the date format set in Options, 1 = yes: over-ride
    $archive_date_format_over_ride = 0;
  
    // options for daily archive (only if you over-ride the general date format)
    $archive_day_date_format = 'Y/m/d';
  
    // options for weekly archive (only if you over-ride the general date format)
    $archive_week_start_date_format = 'Y/m/d';
    $archive_week_end_date_format   = 'Y/m/d';
  
    if ( !$archive_date_format_over_ride ) {
      $archive_day_date_format = get_option('date_format');
      $archive_week_start_date_format = get_option('date_format');
      $archive_week_end_date_format = get_option('date_format');
    }
  
    //filters
    $where = apply_filters('customarchives_where', "WHERE post_type = 'news' AND post_status = 'publish'", $r );
    $join = apply_filters('customarchives_join', "", $r);
  
    $output = '';
  
    $query = "SELECT YEAR(post_date) AS `year`, MONTH(post_date) AS `month`, count(ID) as posts FROM $wpdb->posts $join $where GROUP BY YEAR(post_date), MONTH(post_date) ORDER BY post_date DESC $limit";
    $key = md5($query);
    $cache = wp_cache_get( 'wp_custom_archive' , 'general');
    if ( !isset( $cache[ $key ] ) ) {
        $arcresults = $wpdb->get_results($query);
        $cache[ $key ] = $arcresults;
        wp_cache_set( 'wp_custom_archive', $cache, 'general' );
    } else {
        $arcresults = $cache[ $key ];
    }
    if ( $arcresults ) {
        $afterafter = $after;
        foreach ( (array) $arcresults as $arcresult ) {
            $date_string = (int) filter_var($wp_locale->get_month($arcresult->month), FILTER_SANITIZE_NUMBER_INT);
            $text = $arcresult->year.'年'.$date_string . '月';
            $url = '/news/'.$arcresult->year.'/'.$date_string;
            if ( $show_post_count )
                $after = '&nbsp;('.$arcresult->posts.')' . $afterafter;
            $output .= get_archives_link($url, $text, $format, $before, $after);

            $temp_year = $arcresult->year;
        }
    }
  
    $output .= '';
  
    if ( $echo )
      echo $output;
    else
      return $output;
  }

  function wpc_news_rewrite_rules(){  
    add_rewrite_rule(  
        'news/([0-9]{4})/([0-9]{1,2})/?$',
        'index.php?post_type=news&year=$matches[1]&monthnum=$matches[2]',  
        'top'  
    );
  }  
  add_action( 'init', 'wpc_news_rewrite_rules' );

  function my_cptui_change_posts_per_page( $query ) {
    if ( is_admin() || ! $query->is_main_query() ) {
      return;
    }

    if ( is_post_type_archive( 'news' ) ) {
      $query->set( 'posts_per_page', 4 );
    }
  }
  add_filter( 'pre_get_posts', 'my_cptui_change_posts_per_page' );

  function addDivToImage( $content ) {

    // A regular expression of what to look for.
    $pattern = '/(<img([^>]*)>)/i';
    // What to replace it with. $1 refers to the content in the first 'capture group', in parentheses above
    $replacement = '<div class="news-single__article-img-wrapper">$1</div>';
 
    // run preg_replace() on the $content
    $content = preg_replace( $pattern, $replacement, $content );
 
    // return the processed content
    return $content;
 }
 
 add_filter( 'post_content', 'addDivToImage' );

 function add_image_responsive_class($content) {
  global $post;
  $pattern = "/<img(.*?)class=\"(.*?)\"(.*?)>/i";
  $replacement = '<img$1class="$2 news-single__article-img"$3>';
  $content = preg_replace($pattern, $replacement, $content);
  return $content;
}

add_filter('post_content', 'add_image_responsive_class');
?>