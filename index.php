<?php
/**
 * The main template file
 * 
 * @package Singel404
 */

get_header();
?>

<div class="hero-banner section-padding">
    <div class="container">
        <div class="hero-banner-thumb mx-auto">
            <?php
            // Hero Banner Image - ACF field
            $hero_image = singel404_get_image('hero_banner_image', 'full');
            if (empty($hero_image)) {
                $hero_image = get_template_directory_uri() . '/assets/images/hero-banner.svg';
            }
            ?>
            <img src="<?php echo esc_url($hero_image); ?>" alt="<?php bloginfo('name'); ?>" />
        </div>
    </div>
</div>

<div class="welcome-area section-padding">
    <div class="container text-center">
        <?php
        // Welcome Title - ACF field or default
        $welcome_title = singel404_get_field('welcome_title', 'Welcome to Singel 404');
        ?>
        <h4 class="title text-primary mb-20"><?php echo esc_html($welcome_title); ?></h4>
        
        <?php
        // Welcome Content - ACF field or post content
        $welcome_content = singel404_get_field('welcome_content', '');
        if (empty($welcome_content) && have_posts()) {
            while (have_posts()) {
                the_post();
                the_content();
            }
        } else {
            echo '<p class="text-content mb-20">' . wp_kses_post($welcome_content) . '</p>';
        }
        ?>
    </div>
</div>

<div class="food-area section-padding pt-0">
    <div class="container text-center">
        <?php
        // Section Title - ACF field
        $section_title = singel404_get_field('contact_section_title', 'Breakfast, Lunch & Sweets');
        ?>
        <h4 class="title text-primary mb-20"><?php echo esc_html($section_title); ?></h4>
        
        <div class="text-content">
            <?php
            // Contact Information - ACF Repeater or default
            $contact_info = singel404_get_repeater('contact_information');
            
            if (!empty($contact_info)) {
                foreach ($contact_info as $info) {
                    echo '<div>' . esc_html($info['contact_line'] ?? '') . '</div>';
                }
            } else {
                // Default contact information
                $restaurant_name = singel404_get_field('restaurant_name', 'Singel 404');
                $restaurant_address = singel404_get_field('restaurant_address', '1016 AK Amsterdam');
                $restaurant_phone = singel404_get_field('restaurant_phone', '+31(0)20 428 01 54');
                ?>
                <div><?php echo esc_html($restaurant_name); ?></div>
                <div><?php echo esc_html($restaurant_address); ?></div>
                <div><?php echo esc_html($restaurant_phone); ?></div>
            <?php } ?>
        </div>
    </div>
</div>

<div class="food-area section-padding pt-0">
    <div class="container text-center">
        <?php
        // Opening Times Title - ACF field
        $opening_times_title = singel404_get_field('opening_times_title', 'Opening Times');
        ?>
        <h4 class="title text-primary mb-20"><?php echo esc_html($opening_times_title); ?></h4>
        
        <div class="text-content">
            <?php
            // Opening Times - ACF Repeater or default
            $opening_times = singel404_get_repeater('opening_times');
            
            if (!empty($opening_times)) {
                foreach ($opening_times as $time) {
                    echo '<div>' . esc_html($time['time_line'] ?? '') . '</div>';
                }
            } else {
                // Default opening times
                $opening_hours = singel404_get_field('opening_hours', 'Mon - Sun from 8.00 - 18.00');
                $opening_note = singel404_get_field('opening_note', 'Breakfast and lunch walk-ins only');
                ?>
                <div><?php echo esc_html($opening_hours); ?></div>
                <div><?php echo esc_html($opening_note); ?></div>
            <?php } ?>
        </div>
    </div>
</div>

<?php
get_footer();

