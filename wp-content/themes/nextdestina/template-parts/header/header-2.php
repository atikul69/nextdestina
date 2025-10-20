<?php 

   /**
    * Template part for displaying header layout two
    *
    * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
    *
    * @package nextdestina
   */

   // header button
   $nextdestina_header_button_switch = get_theme_mod( 'nextdestina_header_button_switch', false );
   $nextdestina_signin_button_switch = get_theme_mod( 'nextdestina_signin_button_switch', false );

   $nextdestina_button_text = get_theme_mod( 'nextdestina_button_text', __( "Sign Up", "nextdestina" ) );
   $nextdestina_button_link = get_theme_mod( 'nextdestina_button_link', __( "#", "nextdestina" ) );
   $nextdestina_signin_button_text = get_theme_mod( 'nextdestina_signin_button_text', __( "Sign In", "nextdestina" ) );
   $nextdestina_signin_button_link = get_theme_mod( 'nextdestina_signin_button_link', __( "#", "nextdestina" ) );

   if ( empty( $nextdestina_header_button_switch )){
      $sunplus_right_btn_class = "sunplus_right_btn_class";
   } else {
      $sunplus_right_btn_class = "";
   }

?>

<!-- header -->
<header class="main-header header-style-two transparent">

   <!-- Header Lower -->
   <div class="header-lower">
         <div class="custom-container">
            <div class="inner-container d-flex align-items-center justify-content-between">        
               <div class="left-column">
                     <div class="logo-box">
                        <div class="logo">
                           <?php nextdestina_header_logo(); ?>
                        </div>
                     </div>
               </div>
               <div class="nav-outer">
                  <div class="mobile-nav-toggler"><img src="<?php echo esc_url(get_template_directory_uri().'/assets/img/icons/icon-bar-two.png');?>" alt="icon"></div>
                  <nav class="main-menu navbar-expand-md navbar-light">
                     <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                        <?php nextdestina_header_menu();?>
                     </div>
                  </nav>
               </div>
               <div class="header-right-column d-flex align-items-center">
                  <div class="header-right-btn-area <?php echo esc_attr($sunplus_right_btn_class); ?>">
                     <?php if ( class_exists( 'Traveler_Dashboard' ) ) :
                        $signin_button_link = \Nextdestina_User::get_login_url();
                        $signup_button_link = \Nextdestina_User::get_register_url();
                        ?>
                        <?php if ( is_user_logged_in() ) : ?>
                           <?php 
                              $current_user = wp_get_current_user();
                              if ( in_array( 'traveler', (array) $current_user->roles ) ) {
                                 $dashboard_url = home_url('/my-dashboard/');
                              } else {
                                 $dashboard_url = admin_url();
                              }
                           ?>
                           <a class="btn-1" href="<?php echo esc_url( $dashboard_url ); ?>">
                              <?php esc_html_e('Dashboard', 'nextdestina'); ?>
                              <span></span>
                           </a>
                        <?php else : ?>
                           <div class="sign-up">
                              <a href="<?php echo esc_url($signup_button_link); ?>" class="btn-1"><?php esc_html_e('Sign Up', 'nextdestina'); ?><span></span></a>                 
                           </div>
                           <div class="sign-in-btn">
                              <a href="<?php echo esc_url($signin_button_link); ?>" class="btn-1"><?php esc_html_e('Sign In', 'nextdestina'); ?><span></span></a>
                           </div>
                        <?php endif; ?>
                     <?php endif; ?>
                  </div>
               </div>
            </div>
         </div>
   </div>
   <!-- Header Lower -->

   <!-- sticky header -->
   <div class="sticky-header">
         <div class="header-upper">
            <div class="container">
               <div class="inner-container d-flex align-items-center justify-content-between">
                     <div class="left-column d-flex align-items-center">
                        <div class="logo-box">
                           <div class="logo">
                              <?php nextdestina_header_logo(); ?>
                           </div>
                        </div>
                     </div>
                     <div class="nav-outer">
                        <div class="mobile-nav-toggler">
                           <img src="<?php echo esc_url(get_template_directory_uri().'/assets/img/icons/icon-bar-two.png');?>" alt="icon">
                        </div>
                        <nav class="main-menu navbar-expand-md navbar-light"></nav>
                     </div>              
               </div>
            </div>
         </div>
   </div>
   <!-- sticky header -->

   <!-- mobile menu -->
   <div class="mobile-menu">
         <div class="menu-backdrop"></div>
         <div class="close-btn">
            <span class="fal fa-times"></span>
         </div>
         <nav class="menu-box">
            <div class="nav-logo">
               <?php nextdestina_header_logo(); ?>
            </div>
            <div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header--></div>
            <div class="header-right-btn-area <?php echo esc_attr($sunplus_right_btn_class); ?>">
                <?php if ( class_exists( 'Traveler_Dashboard' ) ) :
                    $signin_button_link = \Nextdestina_User::get_login_url();
                    $signup_button_link = \Nextdestina_User::get_register_url();
                ?>
                    <?php if ( is_user_logged_in() ) : ?>
                        <?php 
                            $current_user = wp_get_current_user();
                            if ( in_array( 'traveler', (array) $current_user->roles ) ) {
                                $dashboard_url = home_url('/my-dashboard/');
                            } else {
                                $dashboard_url = admin_url();
                            }
                        ?>
                        <a class="btn-1" href="<?php echo esc_url( $dashboard_url ); ?>">
                            <?php esc_html_e('Dashboard', 'nextdestina'); ?>
                            <span></span>
                        </a>
                    <?php else : ?>
                        <div class="sign-up">
                            <a href="<?php echo esc_url($signup_button_link); ?>" class="btn-1"><?php esc_html_e('Sign Up', 'nextdestina'); ?><span></span></a>
                        </div>
                        <div class="sign-in-btn">
                            <a href="<?php echo esc_url($signin_button_link); ?>" class="btn-1"><?php esc_html_e('Sign In', 'nextdestina'); ?><span></span></a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
         </nav>
   </div>

</header>
<!-- Header eand -->