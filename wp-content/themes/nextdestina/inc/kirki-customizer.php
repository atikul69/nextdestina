<?php
/**
 * nextdestina customizer
 *
 * @package nextdestina
 */

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Added Panels & Sections
 */
function nextdestina_customizer_panels_sections( $wp_customize ) {

    //Add panel
    $wp_customize->add_panel( 'nextdestina_customizer', [
        'priority' => 10,
        'title'    => esc_html__( 'Nextdestina Customizer', 'nextdestina' ),
    ] );

    /**
     * Customizer Section
     */
    $wp_customize->add_section( 'header_setting', [
        'title'       => esc_html__( 'Header Setting', 'nextdestina' ),
        'description' => '',
        'priority'    => 10,
        'capability'  => 'edit_theme_options',
        'panel'       => 'nextdestina_customizer',
    ] );

    $wp_customize->add_section( 'breadcrumb_setting', [
        'title'       => esc_html__( 'Breadcrumb Setting', 'nextdestina' ),
        'description' => '',
        'priority'    => 14,
        'capability'  => 'edit_theme_options',
        'panel'       => 'nextdestina_customizer',
    ] );

    $wp_customize->add_section( 'blog_setting', [
        'title'       => esc_html__( 'Blog Setting', 'nextdestina' ),
        'description' => '',
        'priority'    => 15,
        'capability'  => 'edit_theme_options',
        'panel'       => 'nextdestina_customizer',
    ] );

    $wp_customize->add_section( 'footer_setting', [
        'title'       => esc_html__( 'Footer Settings', 'nextdestina' ),
        'description' => '',
        'priority'    => 16,
        'capability'  => 'edit_theme_options',
        'panel'       => 'nextdestina_customizer',
    ] );

    $wp_customize->add_section( '404_page', [
        'title'       => esc_html__( '404 Page', 'nextdestina' ),
        'description' => '',
        'priority'    => 17,
        'capability'  => 'edit_theme_options',
        'panel'       => 'nextdestina_customizer',
    ] );

    $wp_customize->add_section( 'color_setting', [
        'title'       => esc_html__( 'Color Setting', 'nextdestina' ),
        'description' => '',
        'priority'    => 18,
        'capability'  => 'edit_theme_options',
        'panel'       => 'nextdestina_customizer',
    ] );

    $wp_customize->add_section( 'global_setting', [
        'title'       => esc_html__( 'Global Setting', 'nextdestina' ),
        'description' => '',
        'priority'    => 18,
        'capability'  => 'edit_theme_options',
        'panel'       => 'nextdestina_customizer',
    ] );
}

add_action( 'customize_register', 'nextdestina_customizer_panels_sections' );


/*
Header Settings
 */
function _nextdestina_header_settings_fields( $fields ) {
    $fields[] = [
        'type'        => 'radio-image',
        'settings'    => 'choose_default_header',
        'label'       => esc_html__( 'Select Header Style', 'nextdestina' ),
        'section'     => 'header_setting',
        'placeholder' => esc_html__( 'Select an option...', 'nextdestina' ),
        'priority'    => 10,
        'multiple'    => 1,
        'choices'     => [
            'header-style-1'   => get_template_directory_uri() . '/inc/img/header/header-1.png',
            'header-style-2' => get_template_directory_uri() . '/inc/img/header/header-2.png',
        ],
        'default'     => 'header-style-1',
    ];

    $fields[] = [
        'type'        => 'image',
        'settings'    => 'favicon_url',
        'label'       => esc_html__( 'Favicon', 'nextdestina' ),
        'description' => esc_html__( 'Upload Your Favicon', 'nextdestina' ),
        'section'     => 'header_setting',
        'default'     => get_template_directory_uri() . '/assets/img/logo/favicon.png',
    ];

    $fields[] = [
        'type'        => 'image',
        'settings'    => 'logo',
        'label'       => esc_html__( 'Header Logo', 'nextdestina' ),
        'description' => esc_html__( 'Upload Your Logo.', 'nextdestina' ),
        'section'     => 'header_setting',
        'default'     => get_template_directory_uri() . '/assets/img/logo/logo.svg',
    ];

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'nextdestina_topbar_switch',
        'label'    => esc_html__( 'Topbar Switcher', 'nextdestina' ),
        'section'  => 'header_setting',
        'default'  => '0',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'nextdestina' ),
            'off' => esc_html__( 'Disable', 'nextdestina' ),
        ],
    ];

    // phone
    $fields[] = [
        'type'     => 'text',
        'settings' => 'nextdestina_phone_num',
        'label'    => esc_html__( 'Phone Number', 'nextdestina' ),
        'section'  => 'header_setting',
        'default'  => esc_html__( '234-567899', 'nextdestina' ),
        'priority' => 10,
        'active_callback' => [
            [
                'setting'  => 'nextdestina_topbar_switch',
                'operator' => '==',
                'value'    => true,
            ],
        ],
    ];

    // email
    $fields[] = [
        'type'     => 'text',
        'settings' => 'nextdestina_mail_id',
        'label'    => esc_html__( 'Mail ID', 'nextdestina' ),
        'section'  => 'header_setting',
        'default'  => esc_html__( 'info@nextdestina.com', 'nextdestina' ),
        'priority' => 10,
        'active_callback' => [
            [
                'setting'  => 'nextdestina_topbar_switch',
                'operator' => '==',
                'value'    => true,
            ],
        ],
    ];    

    // address
    $fields[] = [
        'type'     => 'text',
        'settings' => 'nextdestina_address',
        'label'    => esc_html__( 'Address', 'nextdestina' ),
        'section'  => 'header_setting',
        'default'  => esc_html__( 'Moon ave, New York, 2020 NY US', 'nextdestina' ),
        'priority' => 10,
        'active_callback' => [
            [
                'setting'  => 'nextdestina_topbar_switch',
                'operator' => '==',
                'value'    => true,
            ],
        ],
    ];  
    
    // address url
    $fields[] = [
        'type'     => 'text',
        'settings' => 'nextdestina_address_url',
        'label'    => esc_html__( 'Address URL', 'nextdestina' ),
        'section'  => 'header_setting',
        'default'  => esc_html__( 'https://goo.gl/maps/qzqY2PAcQwUz1BYN9', 'nextdestina' ),
        'priority' => 10,
        'active_callback' => [
            [
                'setting'  => 'nextdestina_topbar_switch',
                'operator' => '==',
                'value'    => true,
            ],
        ],
    ];

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'nextdestina_header_button_switch',
        'label'    => esc_html__( 'Signup Button Switcher', 'nextdestina' ),
        'section'  => 'header_setting',
        'default'  => '0',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'nextdestina' ),
            'off' => esc_html__( 'Disable', 'nextdestina' ),
        ],
    ];
    
    // button
    $fields[] = [
        'type'     => 'text',
        'settings' => 'nextdestina_button_text',
        'label'    => esc_html__( 'Button Text', 'nextdestina' ),
        'section'  => 'header_setting',
        'default'  => esc_html__( 'Sign Up', 'nextdestina' ),
        'priority' => 10,
        'active_callback' => [
            [
                'setting'  => 'nextdestina_header_button_switch',
                'operator' => '==',
                'value'    => true,
            ],
        ],
    ];

    $fields[] = [
        'type'     => 'link',
        'settings' => 'nextdestina_button_link',
        'label'    => esc_html__( 'Button URL', 'nextdestina' ),
        'section'  => 'header_setting',
        'default'  => esc_html__( '#', 'nextdestina' ),
        'priority' => 10,
        'active_callback' => [
            [
                'setting'  => 'nextdestina_header_button_switch',
                'operator' => '==',
                'value'    => true,
            ],
        ],
    ];


    $fields[] = [
        'type'     => 'switch',
        'settings' => 'nextdestina_signin_button_switch',
        'label'    => esc_html__( 'Signin Button Switcher', 'nextdestina' ),
        'section'  => 'header_setting',
        'default'  => '0',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'nextdestina' ),
            'off' => esc_html__( 'Disable', 'nextdestina' ),
        ],
    ];
    
    // button
    $fields[] = [
        'type'     => 'text',
        'settings' => 'nextdestina_signin_button_text',
        'label'    => esc_html__( 'Button Text', 'nextdestina' ),
        'section'  => 'header_setting',
        'default'  => esc_html__( 'Sign In', 'nextdestina' ),
        'priority' => 10,
        'active_callback' => [
            [
                'setting'  => 'nextdestina_signin_button_switch',
                'operator' => '==',
                'value'    => true,
            ],
        ],
    ];

    $fields[] = [
        'type'     => 'link',
        'settings' => 'nextdestina_signin_button_link',
        'label'    => esc_html__( 'Button URL', 'nextdestina' ),
        'section'  => 'header_setting',
        'default'  => esc_html__( '#', 'nextdestina' ),
        'priority' => 10,
        'active_callback' => [
            [
                'setting'  => 'nextdestina_signin_button_switch',
                'operator' => '==',
                'value'    => true,
            ],
        ],
    ];

    return $fields;
}
add_filter( 'kirki/fields', '_nextdestina_header_settings_fields' );


/*
Breadcrumb
 */
function _nextdestina_breadcrumb_fields( $fields ) {
    
    $fields[] = [
        'type'        => 'image',
        'settings'    => 'breadcrumb_bg_img',
        'label'       => esc_html__( 'Breadcrumb Background Image', 'nextdestina' ),
        'description' => esc_html__( 'Breadcrumb Background Image', 'nextdestina' ),
        'section'     => 'breadcrumb_setting',
        'default'     => get_template_directory_uri() . '/assets/img/banner/common-banner-bg.jpg',
    ];
    $fields[] = [
        'type'        => 'color',
        'settings'    => 'nextdestina_breadcrumb_bg_color',
        'label'       => __( 'Breadcrumb BG Color', 'nextdestina' ),
        'description' => esc_html__( 'This is a Breadcrumb bg color control.', 'nextdestina' ),
        'section'     => 'breadcrumb_setting',
        'default'     => '#f4f9fc',
        'priority'    => 10,
    ];

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'breadcrumb_info_switch',
        'label'    => esc_html__( 'Breadcrumb Info switch', 'nextdestina' ),
        'section'  => 'breadcrumb_setting',
        'default'  => '1',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'nextdestina' ),
            'off' => esc_html__( 'Disable', 'nextdestina' ),
        ],
    ];

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'breadcrumb_switch',
        'label'    => esc_html__( 'Breadcrumb Hide', 'nextdestina' ),
        'section'  => 'breadcrumb_setting',
        'default'  => '1',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'nextdestina' ),
            'off' => esc_html__( 'Disable', 'nextdestina' ),
        ],
    ];

    return $fields;
}
add_filter( 'kirki/fields', '_nextdestina_breadcrumb_fields' );

/*
Blog
 */
function _nextdestina_blog_fields( $fields ) {

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'nextdestina_blog_btn_switch',
        'label'    => esc_html__( 'Blog BTN On/Off', 'nextdestina' ),
        'section'  => 'blog_setting',
        'default'  => '1',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'nextdestina' ),
            'off' => esc_html__( 'Disable', 'nextdestina' ),
        ],
    ];

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'nextdestina_blog_cat',
        'label'    => esc_html__( 'Blog Category Meta On/Off', 'nextdestina' ),
        'section'  => 'blog_setting',
        'default'  => '1',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'nextdestina' ),
            'off' => esc_html__( 'Disable', 'nextdestina' ),
        ],
    ];

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'nextdestina_blog_author',
        'label'    => esc_html__( 'Blog Author Meta On/Off', 'nextdestina' ),
        'section'  => 'blog_setting',
        'default'  => '1',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'nextdestina' ),
            'off' => esc_html__( 'Disable', 'nextdestina' ),
        ],
    ];
    $fields[] = [
        'type'     => 'switch',
        'settings' => 'nextdestina_blog_date',
        'label'    => esc_html__( 'Blog Date Meta On/Off', 'nextdestina' ),
        'section'  => 'blog_setting',
        'default'  => '1',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'nextdestina' ),
            'off' => esc_html__( 'Disable', 'nextdestina' ),
        ],
    ];
    $fields[] = [
        'type'     => 'switch',
        'settings' => 'nextdestina_blog_comments',
        'label'    => esc_html__( 'Blog Comments Meta On/Off', 'nextdestina' ),
        'section'  => 'blog_setting',
        'default'  => '1',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'nextdestina' ),
            'off' => esc_html__( 'Disable', 'nextdestina' ),
        ],
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'nextdestina_blog_btn',
        'label'    => esc_html__( 'Blog Button text', 'nextdestina' ),
        'section'  => 'blog_setting',
        'default'  => esc_html__( 'Read More', 'nextdestina' ),
        'priority' => 10,
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'breadcrumb_blog_title',
        'label'    => esc_html__( 'Blog Title', 'nextdestina' ),
        'section'  => 'blog_setting',
        'default'  => esc_html__( 'Blog', 'nextdestina' ),
        'priority' => 10,
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'breadcrumb_blog_title_details',
        'label'    => esc_html__( 'Blog Details Title', 'nextdestina' ),
        'section'  => 'blog_setting',
        'default'  => esc_html__( 'Blog Details', 'nextdestina' ),
        'priority' => 10,
    ];
    return $fields;
}
add_filter( 'kirki/fields', '_nextdestina_blog_fields' );

/*
Footer
 */
function _nextdestina_footer_setting_fields( $fields ) {

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'enable_newsletter_section',
        'label'    => esc_html__( 'Enable Newsletter Section', 'nextdestina' ),
        'section'  => 'footer_setting',
        'default'     => true,
        'priority' => 10,
        'choices'  => [
            true  => esc_html__( 'Enable', 'nextdestina' ),
            false => esc_html__( 'Disable', 'nextdestina' ),
        ],
    ];
    $fields[] = [
        'type'     => 'text',
        'settings' => 'newsletter_title',
        'label'    => esc_html__( 'Newsletter Title', 'nextdestina' ),
        'section'  => 'footer_setting',
        'default'  => esc_html__( 'Get Every Tour & Package Updates', 'nextdestina' ),
        'priority' => 10,
    ];
    $fields[] = [
        'type'     => 'text',
        'settings' => 'newsletter_descriptiom',
        'label'    => esc_html__( 'Newsletter Description', 'nextdestina' ),
        'section'  => 'footer_setting',
        'default'  => esc_html__( 'Embark on an unforgettable journey with us. Whether youre dreaming of pristine beaches, cultural experiences.', 'nextdestina' ),
        'priority' => 10,
    ];
    
    $fields[] = [
        'type'        => 'radio-image',
        'settings'    => 'choose_default_footer',
        'label'       => esc_html__( 'Choose Footer Style', 'nextdestina' ),
        'section'     => 'footer_setting',
        'default'     => '5',
        'placeholder' => esc_html__( 'Select an option...', 'nextdestina' ),
        'priority'    => 10,
        'multiple'    => 1,
        'choices'     => [
            'footer-style-1'   => get_template_directory_uri() . '/inc/img/footer/footer-1.png',
            'footer-style-2' => get_template_directory_uri() . '/inc/img/footer/footer-2.png',
        ],
        'default'     => 'footer-style-1',
    ];

    $fields[] = [
        'type'        => 'image',
        'settings'    => 'footer-logo',
        'label'       => esc_html__( 'Footer Logo', 'nextdestina' ),
        'description' => esc_html__( 'Upload Your Logo.', 'nextdestina' ),
        'section'     => 'footer_setting',
        'default'     => get_template_directory_uri() . '/assets/img/logo.png',
    ];

    $fields[] = [
        'type'        => 'image',
        'settings'    => 'nextdestina_footer_bg',
        'label'       => esc_html__( 'Footer Background Image.', 'nextdestina' ),
        'description' => esc_html__( 'Footer Background Image.', 'nextdestina' ),
        'section'     => 'footer_setting',
        'active_callback' => [
            [
                'setting'  => 'choose_default_footer',
                'operator' => '!=',
                'value'    => 'footer-style-1',
            ],
        ],
    ];

    $fields[] = [
        'type'     => 'switch',
        'settings' => 'nextdestina_footer_open_hour_switch',
        'label'    => esc_html__( 'Footer Open Hour Text Switcher', 'nextdestina' ),
        'section'  => 'footer_setting',
        'default'  => '0',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'nextdestina' ),
            'off' => esc_html__( 'Disable', 'nextdestina' ),
        ],
        'active_callback' => [
            [
                'setting'  => 'choose_default_footer',
                'operator' => '==',
                'value'    => 'footer-style-1',
            ],
        ],
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'nextdestina_footer_open_hour',
        'label'    => esc_html__( 'Open Hour', 'nextdestina' ),
        'section'  => 'footer_setting',
        'default'  => esc_html__( '9.00 AM to 10.30 PM (Sat to Thu)', 'nextdestina' ),
        'priority' => 10,
        'active_callback' => [
            [
                'setting'  => 'choose_default_footer',
                'operator' => '==',
                'value'    => 'footer-style-1',
            ],
        ],
    ];
    
    $fields[] = [
        'type'     => 'switch',
        'settings' => 'nextdestina_footer_social_switch',
        'label'    => esc_html__( 'Footer Social Switcher', 'nextdestina' ),
        'section'  => 'footer_setting',
        'default'  => '0',
        'priority' => 10,
        'choices'  => [
            'on'  => esc_html__( 'Enable', 'nextdestina' ),
            'off' => esc_html__( 'Disable', 'nextdestina' ),
        ],
        'active_callback' => [
            [
                'setting'  => 'choose_default_footer',
                'operator' => '==',
                'value'    => 'footer-style-2',
            ],
        ],
    ];
    
    $fields[] = [
        'type'     => 'text',
        'settings' => 'nextdestina_facebook_url',
        'label'    => esc_html__( 'Facebook Url', 'nextdestina' ),
        'section'  => 'footer_setting',
        'default'  => esc_html__( 'https://facebook.com', 'nextdestina' ),
        'priority' => 10,
        'active_callback' => [
            [
                'setting'  => 'nextdestina_footer_social_switch',
                'operator' => '==',
                'value'    => true,
            ],
        ],
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'nextdestina_dribble_url',
        'label'    => esc_html__( 'Dribble Url', 'nextdestina' ),
        'section'  => 'footer_setting',
        'default'  => esc_html__( 'https://dribble.com', 'nextdestina' ),
        'priority' => 10,
        'active_callback' => [
            [
                'setting'  => 'nextdestina_footer_social_switch',
                'operator' => '==',
                'value'    => true,
            ],
        ],
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'nextdestina_instagram_url',
        'label'    => esc_html__( 'Instagram Url', 'nextdestina' ),
        'section'  => 'footer_setting',
        'default'  => esc_html__( 'https://instagram.com', 'nextdestina' ),
        'priority' => 10,
        'active_callback' => [
            [
                'setting'  => 'nextdestina_footer_social_switch',
                'operator' => '==',
                'value'    => true,
            ],
        ],
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'nextdestina_youtube_url',
        'label'    => esc_html__( 'Youtube Url', 'nextdestina' ),
        'section'  => 'footer_setting',
        'default'  => esc_html__( 'https://youtube.com', 'nextdestina' ),
        'priority' => 10,
        'active_callback' => [
            [
                'setting'  => 'nextdestina_footer_social_switch',
                'operator' => '==',
                'value'    => true,
            ],
        ],
    ];

    $fields[] = [
        'type'     => 'text',
        'settings' => 'nextdestina_copyright',
        'label'    => esc_html__( 'Copyright', 'nextdestina' ),
        'section'  => 'footer_setting',
        'default'  => esc_html__( 'Copyright &copy; 2024 nextdestina. All Rights Reserved', 'nextdestina' ),
        'priority' => 10,
    ];

    return $fields;
}
add_filter( 'kirki/fields', '_nextdestina_footer_setting_fields' );


// 404
function nextdestina_404_fields( $fields ) {
    // 404 settings
    $fields[] = [
        'type'        => 'image',
        'settings'    => 'nextdestina_404_bg',
        'label'       => esc_html__( '404 Image.', 'nextdestina' ),
        'description' => esc_html__( '404 Image.', 'nextdestina' ),
        'section'     => '404_page',
    ];
    $fields[] = [
        'type'     => 'text',
        'settings' => 'nextdestina_error_title',
        'label'    => esc_html__( 'Not Found Title', 'nextdestina' ),
        'section'  => '404_page',
        'default'  => esc_html__( 'Page not found', 'nextdestina' ),
        'priority' => 10,
    ];
    $fields[] = [
        'type'     => 'textarea',
        'settings' => 'nextdestina_error_desc',
        'label'    => esc_html__( '404 Description Text', 'nextdestina' ),
        'section'  => '404_page',
        'default'  => esc_html__( 'Oops! The page you are looking for does not exist. It might have been moved or deleted', 'nextdestina' ),
        'priority' => 10,
    ];
    $fields[] = [
        'type'     => 'text',
        'settings' => 'nextdestina_error_link_text',
        'label'    => esc_html__( '404 Link Text', 'nextdestina' ),
        'section'  => '404_page',
        'default'  => esc_html__( 'Back To Home', 'nextdestina' ),
        'priority' => 10,
    ];
    return $fields;
}
add_filter( 'kirki/fields', 'nextdestina_404_fields' );


/**
 * Color
 */
function nextdestina_color_fields( $fields ) {
    // primary color
    $fields[] = [
        'type'        => 'color',
        'settings'    => 'nextdestina_primary_color_option',
        'label'       => __( 'Primary Color', 'nextdestina' ),
        'description' => esc_html__( 'This is a primary color control.', 'nextdestina' ),
        'section'     => 'color_setting',
        'default'     => '#ff8e3f',
        'priority'    => 10,
    ];

    // text color
    $fields[] = [
        'type'        => 'color',
        'settings'    => 'nextdestina_text_color_option',
        'label'       => __( 'Text Color', 'nextdestina' ),
        'description' => esc_html__( 'This is a text color control.', 'nextdestina' ),
        'section'     => 'color_setting',
        'default'     => '#0d2416',
        'priority'    => 10,
    ];

    // black color
    $fields[] = [
        'type'        => 'color',
        'settings'    => 'nextdestina_black_color_option',
        'label'       => __( 'Black Color', 'nextdestina' ),
        'description' => esc_html__( 'This is a black color control.', 'nextdestina' ),
        'section'     => 'color_setting',
        'default'     => '#1A1A1A',
        'priority'    => 10,
    ];

    // white color
    $fields[] = [
        'type'        => 'color',
        'settings'    => 'nextdestina_white_color_option',
        'label'       => __( 'White Color', 'nextdestina' ),
        'description' => esc_html__( 'This is a white color control.', 'nextdestina' ),
        'section'     => 'color_setting',
        'default'     => '#ffffff',
        'priority'    => 10,
    ];
        
    return $fields;
}
add_filter( 'kirki/fields', 'nextdestina_color_fields' );

/**
 * Global
 */
function nextdestina_global_fields( $fields ) {
    // global settings
        $fields[] = [
            'type'     => 'switch',
            'settings' => 'nextdestina_preloader',
            'label'    => esc_html__( 'Preloader On/Off', 'nextdestina' ),
            'section'  => 'global_setting',
            'default'  => '0',
            'priority' => 10,
            'choices'  => [
                'on'  => esc_html__( 'Enable', 'nextdestina' ),
                'off' => esc_html__( 'Disable', 'nextdestina' ),
            ],
        ];

        $fields[] = [
            'type'        => 'code',
            'settings'    => 'nextdestina_preloader_html',
            'label'       => esc_html__( 'Preloader Code', 'nextdestina' ),
            'description' => esc_html__( 'Please write your preloader html code', 'nextdestina' ),
            'section'     => 'global_setting',
            'default'     => '<span data-text-preloader="b" class="letters-loading">b</span><span data-text-preloader="w" class="letters-loading">w</span><span data-text-preloader="a" class="letters-loading">a</span><span data-text-preloader="l" class="letters-loading">l</span><span data-text-preloader="l" class="letters-loading">l</span>',
            'priority'    => 10,
            'choices'     => [
                'language' => 'html',
            ],
        ];
    
    return $fields;
}

add_filter( 'kirki/fields', 'nextdestina_global_fields' );


/**
 * This is a short hand function for getting setting value from customizer
 *
 * @param string $name
 *
 * @return bool|string
 */
function NEXTDESTINA_THEME_option( $name ) {
    $value = '';
    if ( class_exists( 'nextdestina' ) ) {
        $value = Kirki::get_option( nextdestina_get_theme(), $name );
    }

    return apply_filters( 'NEXTDESTINA_THEME_option', $value, $name );
}

/**
 * Get config ID
 *
 * @return string
 */
function nextdestina_get_theme() {
    return 'nextdestina';
}