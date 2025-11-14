<?php
/**
 * The header template file
 * 
 * @package Singel404
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class('singel-wrapper'); ?>>
<?php wp_body_open(); ?>

<div class="top-header mb-20">
    <div class="container">
        <div class="text-center position-relative">
            <?php
            // Logo - ACF field from Theme Settings (Options Page) or WordPress custom logo
            $logo = singel404_get_image('site_logo', 'full', 'option');
            if (empty($logo) && has_custom_logo()) {
                $logo_id = get_theme_mod('custom_logo');
                $logo = wp_get_attachment_image_src($logo_id, 'full');
                $logo = $logo ? $logo[0] : '';
            }
            
            if (!empty($logo)) :
            ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                    <img src="<?php echo esc_url($logo); ?>" alt="<?php bloginfo('name'); ?>" class="mx-auto" />
                </a>
            <?php else : ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo.svg'); ?>" alt="<?php bloginfo('name'); ?>" class="mx-auto" />
                </a>
            <?php endif; ?>
            
            <?php
            // Language Switcher - ACF field from Theme Settings (Options Page)
            $languages = singel404_get_repeater('language_switcher', 'option');
            if (!empty($languages)) :
            ?>
                <div class="top-header-language">
                    <?php foreach ($languages as $lang) : ?>
                        <a href="<?php echo esc_url($lang['language_url'] ?? '#'); ?>">
                            <?php echo esc_html($lang['language_code'] ?? ''); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <!-- Default language switcher -->
                <div class="top-header-language">
                    <a href="<?php echo esc_url(home_url('/')); ?>">EN</a>
                    <a href="<?php echo esc_url(home_url('/')); ?>">NL</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
// Menu Button - ACF field from Theme Settings (Options Page) or default
$menu_button_text = singel404_get_field('menu_button_text', 'Menu', 'option');
$menu_button_url = singel404_get_field('menu_button_url', '#', 'option');
?>
<div class="clearfix text-center">
    <a href="<?php echo esc_url($menu_button_url); ?>" class="btn-singel btn-singel-outline">
        <?php echo esc_html($menu_button_text); ?>
    </a>
</div>

