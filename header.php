<?php
/**
 * The header for our theme
 *
 * @package Momi Pro
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e('Skip to content', 'momi-pro'); ?></a>

<header id="masthead" class="site-header">
    <div class="container header-container">
        <div class="site-branding">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">Momi <span>Pro</span></a>
        </div>
        
        <nav id="site-navigation" class="main-navigation">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'menu-1',
                'menu_id'        => 'primary-menu',
                'container'      => false,
            ));
            ?>
        </nav>
        
        <div class="header-actions">
            <div class="search-cart">
                <div class="search-icon">
                    <i class="fas fa-search"></i>
                </div>
                <div class="cart-icon">
                    <a href="<?php echo wc_get_cart_url(); ?>">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
