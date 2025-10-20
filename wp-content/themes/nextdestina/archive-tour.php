<?php
/**
 * Template for displaying Tours archive pages.
 * 
 * @package nextdestina
 */

get_header(); ?>

<section class="tour-archive">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <form id="tour-filter-form">

                    <!-- Search filter -->

                    <div class="search-form">
                        <h5><?php esc_html_e('Search', 'nextdestina'); ?></h5>
                        <input class="form-control" type="text" name="keyword" placeholder="<?php esc_attr_e('Search tours...', 'nextdestina'); ?>" />
                    </div>

                    <!-- Tour type filter -->

                    <div class="pack-widget">
                        <h5><?php esc_html_e('Tour Type', 'nextdestina'); ?></h5>
                        <?php
                        $tours = get_posts([
                            'post_type' => 'tour',
                            'posts_per_page' => -1,
                            'fields' => 'ids',
                        ]);

                        $tour_types = [];

                        foreach ($tours as $post_id) {
                            $type = get_field('tour_type', $post_id);
                            if ($type) {
                                if (!isset($tour_types[$type])) {
                                    $tour_types[$type] = 0;
                                }
                                $tour_types[$type]++;
                            }
                        }

                        ksort($tour_types);
                        foreach ($tour_types as $type => $count) {
                            echo '<label><span class="check-input"><input type="checkbox" name="tour_type[]" value="' . esc_attr($type) . '"> ' . esc_html($type) . ' </span><span>' . esc_html($count) . '</span></label>';
                        }
                        ?>
                    </div>

                    <!-- Duration filter -->

                    <div class="pack-widget">
                        <div class="wrapper">
                            <h5><?php esc_html_e('Duration', 'nextdestina'); ?></h5>
                            <?php
                            $durations = get_posts([
                                'post_type' => 'tour',
                                'posts_per_page' => -1,
                                'fields' => 'ids',
                            ]);

                            $unique_durations = [];

                            foreach ($durations as $post_id) {
                                $duration = get_field('duration', $post_id);
                                if ($duration && !in_array($duration, $unique_durations)) {
                                    $unique_durations[] = $duration;
                                }
                            }

                            sort($unique_durations);
                            foreach ($unique_durations as $duration) {
                                echo '<label><span class="check-input"><input type="checkbox" name="duration[]" value="' . esc_attr($duration) . '"> ' . esc_html($duration) . '</span></label>';
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Destination filter -->

                    <div class="pack-widget">
                        <div class="wrapper">
                            <h5><?php esc_html_e('Destination', 'nextdestina'); ?></h5>
                            <?php
                            $terms = get_terms(['taxonomy' => 'destination', 'hide_empty' => true]);
                            foreach ($terms as $term) {
                                echo '<label><span class="check-input"><input type="checkbox" name="destination[]" value="' . esc_attr($term->slug) . '"> ' . esc_html($term->name) . '</span></label>';
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Price filter -->

                    <div class="pack-widget">
                        <div class="wrapper">
                            <h5><?php esc_html_e('Price', 'nextdestina'); ?></h5>
                            <div id="price-slider" style="margin: 20px 0;"></div>
                            <div>
                                <span id="price-min-label"><?php echo esc_html('$0'); ?></span> <?php echo esc_html('-'); ?> <span id="price-max-label"><?php echo esc_html('$1000'); ?></span>
                            </div>
                            <input type="hidden" name="min_price" id="min_price" value="0">
                            <input type="hidden" name="max_price" id="max_price" value="1000">
                        </div>
                    </div>

                </form>
            </div>
            <div class="col-lg-9">
                <?php if (have_posts()) : ?>
                    <div class="tour-grid" id="tour-results">
                        <?php while (have_posts()) : the_post(); ?>
                            <?php get_template_part('template-parts/content', 'tour'); ?>
                        <?php endwhile; ?>
                    </div>

                    <?php
                    the_posts_pagination( array(
                        'mid_size'  => 2,
                        'prev_text' => __( '«', 'nextdestina' ),
                        'next_text' => __( '»', 'nextdestina' ),
                    ) );
                    ?>

                <?php else : ?>
                    <p class="no-tours"><?php esc_html_e('Sorry, no tours were found. Please try again.', 'nextdestina'); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
