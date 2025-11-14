<?php
/**
 * The footer template file
 * 
 * @package Singel404
 */
?>

<div class="footer section-padding pt-0">
    <div class="container">
        <div class="text-center mb-40">
            <div class="clearfix">
                <?php
                // Menu Button - ACF field from Theme Settings (Options Page) or default
                $footer_menu_button_text = singel404_get_field('footer_menu_button_text', 'Menu', 'option');
                $footer_menu_button_url = singel404_get_field('footer_menu_button_url', '#', 'option');
                ?>
                <a href="<?php echo esc_url($footer_menu_button_url); ?>" class="btn-singel btn-singel-solid">
                    <?php echo esc_html($footer_menu_button_text); ?>
                </a>
            </div>
        </div>
        
        <div class="text-center mb-20">
            <div class="clearfix">
                <?php
                // Footer Logo - ACF field from Theme Settings (Options Page) or default
                $footer_logo = singel404_get_image('footer_logo', 'full', 'option');
                if (empty($footer_logo)) {
                    $footer_logo = get_template_directory_uri() . '/assets/images/footer-logo.svg';
                }
                ?>
                <img src="<?php echo esc_url($footer_logo); ?>" class="mx-auto" alt="<?php bloginfo('name'); ?>" />
            </div>
        </div>
        
        <div class="social-media text-center">
            <?php
            // Social Media Links - ACF Repeater from Theme Settings (Options Page)
            $social_links = singel404_get_repeater('social_media_links', 'option');
            
            if (!empty($social_links)) :
                foreach ($social_links as $social) :
                    // Get icon from repeater sub field
                    $icon = '';
                    if (isset($social['social_icon']) && !empty($social['social_icon'])) {
                        if (is_array($social['social_icon'])) {
                            $icon = isset($social['social_icon']['url']) ? $social['social_icon']['url'] : (isset($social['social_icon']['sizes']['full']) ? $social['social_icon']['sizes']['full'] : '');
                        } elseif (is_numeric($social['social_icon'])) {
                            $icon_url = wp_get_attachment_image_src($social['social_icon'], 'full');
                            $icon = $icon_url ? $icon_url[0] : '';
                        } elseif (is_string($social['social_icon'])) {
                            $icon = $social['social_icon'];
                        }
                    }
                    
                    $url = $social['social_url'] ?? '#';
                    $alt = $social['social_name'] ?? 'Social Media';
                    
                    if (empty($icon)) {
                        // Default icons based on social name
                        $social_name = strtolower($social['social_name'] ?? '');
                        if (strpos($social_name, 'facebook') !== false) {
                            $icon = get_template_directory_uri() . '/assets/images/facebook.svg';
                        } elseif (strpos($social_name, 'instagram') !== false) {
                            $icon = get_template_directory_uri() . '/assets/images/Insta.svg';
                        } elseif (strpos($social_name, 'tiktok') !== false) {
                            $icon = get_template_directory_uri() . '/assets/images/tiiktok.svg';
                        }
                    }
                    ?>
                    <a href="<?php echo esc_url($url); ?>" class="single-social-icon" target="_blank" rel="noopener noreferrer">
                        <img src="<?php echo esc_url($icon); ?>" alt="<?php echo esc_attr($alt); ?>" />
                    </a>
                <?php endforeach;
            else :
                // Default social media links
                ?>
                <a href="#" class="single-social-icon">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/facebook.svg'); ?>" alt="Facebook" />
                </a>
                <a href="#" class="single-social-icon">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/Insta.svg'); ?>" alt="Instagram" />
                </a>
                <a href="#" class="single-social-icon">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/tiiktok.svg'); ?>" alt="TikTok" />
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>

