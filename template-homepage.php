<?php
/**
 * Template Name: Custom Homepage
 * Template Post Type: page
 * 
 * Simple custom homepage template with ACF integration
 * 
 * @package Singel404
 */

get_header();
?>

<?php
while (have_posts()) :
    the_post();
    $post_id = get_the_ID();
    
    // Hero Banner Section
    $hero_image = singel404_get_image('hero_banner_image', 'full', $post_id);
    if (empty($hero_image)) {
        $hero_image = singel404_get_image('hero_banner_image', 'full', 'option');
    }
    if (empty($hero_image)) {
        $hero_image = get_template_directory_uri() . '/assets/images/hero-banner.svg';
    }
    ?>
    <div class="hero-banner section-padding">
        <div class="container">
            <div class="hero-banner-thumb mx-auto">
                <img src="<?php echo esc_url($hero_image); ?>" alt="<?php bloginfo('name'); ?>" />
            </div>
        </div>
    </div>

    <?php
    // Welcome Section
    $welcome_title = singel404_get_field('welcome_title', '', $post_id);
    if (empty($welcome_title)) {
        $welcome_title = singel404_get_field('welcome_title', 'Welcome to Singel 404', 'option');
    }
    
    $welcome_content = singel404_get_field('welcome_content', '', $post_id);
    if (empty($welcome_content)) {
        $welcome_content = singel404_get_field('welcome_content', '', 'option');
    }
    ?>
    <div class="welcome-area section-padding">
        <div class="container text-center">
            <?php if (!empty($welcome_title)) : ?>
                <h4 class="title text-primary mb-20"><?php echo esc_html($welcome_title); ?></h4>
            <?php endif; ?>
            
            <?php if (!empty($welcome_content)) : ?>
                <div class="text-content">
                    <p class="mb-20"><?php echo wp_kses_post($welcome_content); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php
    // Contact Section
    $contact_title = singel404_get_field('contact_section_title', '', $post_id);
    if (empty($contact_title)) {
        $contact_title = singel404_get_field('contact_section_title', 'Breakfast, Lunch & Sweets', 'option');
    }
    
    $contact_info = singel404_get_repeater('contact_information', $post_id);
    if (empty($contact_info) && function_exists('have_rows') && have_rows('contact_information', 'option')) {
        while (have_rows('contact_information', 'option')) {
            the_row();
            $contact_info[] = array('contact_line' => get_sub_field('contact_line'));
        }
    }
    
    // Fallback to individual fields
    if (empty($contact_info)) {
        $restaurant_name = singel404_get_field('restaurant_name', 'Singel 404', $post_id);
        if (empty($restaurant_name)) {
            $restaurant_name = singel404_get_field('restaurant_name', 'Singel 404', 'option');
        }
        
        $restaurant_address = singel404_get_field('restaurant_address', '1016 AK Amsterdam', $post_id);
        if (empty($restaurant_address)) {
            $restaurant_address = singel404_get_field('restaurant_address', '1016 AK Amsterdam', 'option');
        }
        
        $restaurant_phone = singel404_get_field('restaurant_phone', '+31(0)20 428 01 54', $post_id);
        if (empty($restaurant_phone)) {
            $restaurant_phone = singel404_get_field('restaurant_phone', '+31(0)20 428 01 54', 'option');
        }
        
        if (!empty($restaurant_name) || !empty($restaurant_address) || !empty($restaurant_phone)) {
            $contact_info = array(
                array('contact_line' => $restaurant_name),
                array('contact_line' => $restaurant_address),
                array('contact_line' => $restaurant_phone),
            );
        }
    }
    ?>
    <div class="food-area section-padding pt-0">
        <div class="container text-center">
            <?php if (!empty($contact_title)) : ?>
                <h4 class="title text-primary mb-20"><?php echo esc_html($contact_title); ?></h4>
            <?php endif; ?>
            
            <?php if (!empty($contact_info)) : ?>
                <div class="text-content">
                    <?php foreach ($contact_info as $info) : ?>
                        <?php if (!empty($info['contact_line'])) : ?>
                            <div><?php echo esc_html($info['contact_line']); ?></div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php
    // Opening Times Section
    $opening_title = singel404_get_field('opening_times_title', '', $post_id);
    if (empty($opening_title)) {
        $opening_title = singel404_get_field('opening_times_title', 'Opening Times', 'option');
    }
    
    $opening_times = singel404_get_repeater('opening_times', $post_id);
    if (empty($opening_times) && function_exists('have_rows') && have_rows('opening_times', 'option')) {
        while (have_rows('opening_times', 'option')) {
            the_row();
            $opening_times[] = array('time_line' => get_sub_field('time_line'));
        }
    }
    
    // Fallback to individual fields
    if (empty($opening_times)) {
        $opening_hours = singel404_get_field('opening_hours', '', $post_id);
        if (empty($opening_hours)) {
            $opening_hours = singel404_get_field('opening_hours', 'Mon - Sun from 8.00 - 18.00', 'option');
        }
        
        $opening_note = singel404_get_field('opening_note', '', $post_id);
        if (empty($opening_note)) {
            $opening_note = singel404_get_field('opening_note', 'Breakfast and lunch walk-ins only', 'option');
        }
        
        if (!empty($opening_hours) || !empty($opening_note)) {
            $opening_times = array();
            if (!empty($opening_hours)) {
                $opening_times[] = array('time_line' => $opening_hours);
            }
            if (!empty($opening_note)) {
                $opening_times[] = array('time_line' => $opening_note);
            }
        }
    }
    ?>
    <div class="food-area section-padding pt-0">
        <div class="container text-center">
            <?php if (!empty($opening_title)) : ?>
                <h4 class="title text-primary mb-20"><?php echo esc_html($opening_title); ?></h4>
            <?php endif; ?>
            
            <?php if (!empty($opening_times)) : ?>
                <div class="text-content">
                    <?php foreach ($opening_times as $time) : ?>
                        <?php if (!empty($time['time_line'])) : ?>
                            <div><?php echo esc_html($time['time_line']); ?></div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

<?php
endwhile;
?>

<?php
get_footer();
