<?php 

/* 
FUNZIONI PER WORDPRESS DEV 
le chiamate alle funzioni sono in fondo
*/

// Carica la versione di jQuery inclusa con il tema
function caricajQuery_PW(){
	wp_deregister_script('jquery');
	wp_register_script('jquery', get_template_directory_uri() . '/js/jquery-2.0.3.min.js', false, '2.0.3', true );
	wp_enqueue_script('jquery');
}

function widgetBarraLaterale(){
	register_sidebar(array(
		'name' => 'Barra laterale',
		'description' => 'I widget nella barra di destra, se presente',
		'before_widget' => '<div class="widget">',
		'after_widget' => '</div>',
		'before_title' => '<h4>',
		'after_title' => '</h4>'
	)); 
}


// DA' LA POSSIBILITA' DI FAR COMPARIRE 'IMMAGINE IN EVIDENZA'..
//Support should be added on the 'after_setup_theme' or 'init' action,
//but no later than that. It does not accept any further arguments.
function custom_theme_setup() {
	add_theme_support( $feature, $arguments );
}

// Azioni

//Allows a theme or plugin to register support of a certain theme feature. If called from a theme,
//it should be done in the theme's functions.php file to work.
//It can also be called from a plugin if attached to an action hook.
add_action( 'after_setup_theme', 'custom_theme_setup' );
add_theme_support( 'post-thumbnails' );
add_theme_support( 'post-thumbnails', array( 'post' ) );          // Posts only
add_theme_support( 'post-thumbnails', array( 'page' ) );          // Pages only
add_theme_support( 'post-thumbnails', array( 'post', 'movie' ) ); // Posts and Movies

function my_theme_enqueue_styles() {
    wp_enqueue_style('bootstrap-css', 'https://example.com/bootstrap.css', array(), '4.1.0');
    wp_enqueue_style('my-theme-style', get_stylesheet_uri(), array('bootstrap-css'), '1.0.0');
}
add_action('wp_enqueue_scripts', 'my_theme_enqueue_styles');

//carica CSS
add_action('wp_enqueue_scripts','caricacss_PW');
//Carica JS
add_action('wp_enqueue_scripts','caricajs_PW');
add_action('wp_enqueue_scripts','caricajQuery_PW');
//Carica Barra Laterale e Widgets
add_action('widgets_init','widgetBarraLaterale');
// Nascondo dalla bacheca il menu degli UPdate di Wordpress che compariva anche nella Admin cliente
add_action('admin_menu','wphidenag');
function wphidenag() {
remove_action( 'admin_notices', 'update_nag', 3 );
}

/// Customizzazione bacheca

function edit_admin_menus() {
    global $menu;
    global $submenu;
     
    $menu[5][0] = 'Recipes'; // Change Posts to Recipes
    $submenu['edit.php'][5][0] = 'All Recipes';
    $submenu['edit.php'][10][0] = 'Add a Recipe';
    $submenu['edit.php'][15][0] = 'Meal Types'; // Rename categories to meal types
    $submenu['edit.php'][16][0] = 'Ingredients'; // Rename tags to ingredients
     
    remove_menu_page('tools.php'); // Remove the Tools menu
    remove_submenu_page('themes.php','theme-editor.php'); // Remove the Theme Editor submenu
}

/// L'azione
add_action( 'admin_menu', 'edit_admin_menus' );


/// nascondo il logo di Wordpress dallo barra di amministrazione

add_action( 'add_admin_bar_menus', 'tkb_remove_wp_admin_bar_links');
function tkb_remove_wp_admin_bar_links(){
	remove_action( 'admin_bar_menu', 'wp_admin_bar_wp_menu' );
}

?>


