<?php
/**
 * smart functions and definitions.
 *
 * @package WordPress
 * @subpackage smart
 * @since smart
 */


/*=====================cpn =================== */
function custom_login_logo() { ?>
    <style type="text/css">
        #login h1 a {
            background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/img/logo.png') !important;
            background-size: contain !important;
            width: 250px !important; /* Adjust width as needed */
            height: 80px !important;
            display: block;
        }
    </style>
<?php }
add_action('login_head', 'custom_login_logo');
function custom_breadcrumb() {
    echo '<div class="breadcrumb-wrap">
            <div class="container-fluid">
                <ul class="breadcrumb">';

    // Home Link
    echo '<li class="breadcrumb-item"><a href="' . home_url() . '">Home</a></li>';

    // Page Breadcrumb
    if (is_page() && !is_front_page()) {
        global $post;
        if ($post->post_parent) {
            $parent_id = $post->post_parent;
            $breadcrumbs = [];
            while ($parent_id) {
                $page = get_post($parent_id);
                $breadcrumbs[] = '<li class="breadcrumb-item"><a href="' . get_permalink($page->ID) . '">' . get_the_title($page->ID) . '</a></li>';
                $parent_id = $page->post_parent;
            }
            $breadcrumbs = array_reverse($breadcrumbs);
            echo implode('', $breadcrumbs);
        }
        echo '<li class="breadcrumb-item active">' . get_the_title() . '</li>';
    }

    echo '</ul></div></div>';
}



add_theme_support('post-thumbnails');

add_image_size('backend_384_276', 384, 228, true); 
// true = hard crop

function smartthings_register_menus() {
    register_nav_menus(array(
        'primary_menu' => __('Primary Menu', 'smartthings'),
    ));
}
add_action('after_setup_theme', 'smartthings_register_menus');

require_once get_template_directory() . '/inc/class-wp-bootstrap-navwalker.php';

function jwa_register_menus() {

    register_nav_menus(array(

        'primary_menu' => __('Primary Menu', 'jiwa'),

        'footer_menu' => __('Footer Menu', 'jiwa'),

        'footer_menu_bottom' => __('Bottom Footer Menu', 'jiwa'),

    ));

}
add_action('after_setup_theme', 'jwa_register_menus');


// Custom walker to output only <a> tags
class Footer_Menu_Walker extends Walker_Nav_Menu {
    // Start level — we don't need <ul>
    function start_lvl(&$output, $depth = 0, $args = []) { }

    // End level — we don't need </ul>
    function end_lvl(&$output, $depth = 0, $args = []) { }

    // Start element — output only <a>
    function start_el(&$output, $item, $depth = 0, $args = [], $id = 0) {
        $title = $item->title;
        $url = $item->url;
        $output .= '<a href="' . esc_url($url) . '">' . esc_html($title) . '</a>';
    }

    // End element — nothing needed
    function end_el(&$output, $item, $depth = 0, $args = []) { }
}




