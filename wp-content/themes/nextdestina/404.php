<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package nextdestina
 */

get_header();
?>

<section class="error pt_120 pb_120">
   <div class="container">
      <div class="error-container w-100 d-flex justify-content-center text-center">
			<div class="error-container-inner">
            <?php 
               $nextdestina_404_bg = get_theme_mod('nextdestina_404_bg',get_template_directory_uri() . '/assets/img/resource/error.png');
               $nextdestina_error_title = get_theme_mod('nextdestina_error_title', __('Opps! Something Went Wrong.', 'nextdestina'));
               $nextdestina_error_link_text = get_theme_mod('nextdestina_error_link_text', __('Back To Home', 'nextdestina'));
               $nextdestina_error_desc = get_theme_mod('nextdestina_error_desc', __('The link you’re trying to access is probably broken, or the page has been removed.', 'nextdestina'));
            ?>
            <div class="error-image">
               <img src="<?php echo esc_url($nextdestina_404_bg); ?>" alt="<?php print esc_attr__('Error 404','nextdestina'); ?>">
            </div>
            <div class="error-content mt_80">
               <h3><?php print esc_html($nextdestina_error_title);?></h3>
               <p class="mt-2"><?php print esc_html($nextdestina_error_desc);?></p>
            </div>
            <div class="error-button mt-5">
               <a href="<?php print esc_url(home_url('/'));?>" class="btn-1" style="border-radius: 5px; font-weight: 300; font-size: 16px; padding: 10px 25px 10px 15px;"><i class="fa-light fa-house mr_5 fs_18"></i> <?php print esc_html($nextdestina_error_link_text);?><span></span></a>
            </div>
         </div>
      </div>
   </div>
</section>

<?php
get_footer();
