<?php 

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function nextdestina_widgets_init() {

    /**
     * blog sidebar
     */
    register_sidebar( [
        'name'          => esc_html__( 'Blog Sidebar', 'nextdestina' ),
        'id'            => 'blog-sidebar',
        'description'   => esc_html__( 'Set Your Blog Widget', 'nextdestina' ),
        'before_widget' => '<div id="%1$s" class="sidebar-content %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h5>',
        'after_title'   => '</h5>',
    ] );

    $footer_widgets = get_theme_mod( 'footer_widget_number', 5 );

    /**
     * default footer
     */
    for ( $num = 1; $num <= $footer_widgets; $num++ ) {
        register_sidebar( [
            'name'          => sprintf( esc_html__( 'Footer %1$s', 'nextdestina' ), $num ),
            'id'            => 'footer-' . $num,
            'description'   => sprintf( esc_html__( 'Footer column %1$s', 'nextdestina' ), $num ),
            'before_widget' => '<div id="%1$s" class="footer-widget footer-col-'.$num.' %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h6>',
            'after_title'   => '</h6>',
        ] );
    }

    /**
     * footer style 2
     */
    for ( $num = 1; $num <= $footer_widgets; $num++ ) {

        register_sidebar( [
            'name'          => sprintf( esc_html__( 'Footer Style 2 : %1$s', 'nextdestina' ), $num ),
            'id'            => 'footer-2-' . $num,
            'description'   => sprintf( esc_html__( 'Footer Style 2 : %1$s', 'nextdestina' ), $num ),
            'before_widget' => '<div id="%1$s" class="footer-widget footer-col-2-'.$num.' %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h6>',
            'after_title'   => '</h6>',
        ] );
    }
}
add_action( 'widgets_init', 'nextdestina_widgets_init' );