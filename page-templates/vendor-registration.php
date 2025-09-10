<?php
/**
 * Template Name: Vendor Registration
 *
 * @package Momi Pro
 */

get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        <div class="container">
            <div class="entry-content">
                <?php
                // Display Dokan's vendor registration form
                echo do_shortcode('[dokan-vendor-registration]');
                ?>
            </div>
        </div>
    </main>
</div>

<?php get_footer(); ?>
