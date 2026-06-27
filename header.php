<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Fonts are enqueued in functions.php -->
    <?php wp_head(); ?>
</head>
<body <?php body_class('dark-theme'); ?>>
    <?php wp_body_open(); ?>

    <!-- Header -->
    <header class="site-header" id="header">
        <div class="container header-container">
            <div class="logo">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L2 22H22L12 2Z" fill="var(--accent-color)"/>
                    </svg>
                    <span><?php bloginfo( 'name' ); ?></span>
                </a>
            </div>
            
            <div class="header-actions">
                <a href="#" class="btn btn-outline">Login</a>
                <a href="#" class="btn btn-primary">Contact sales</a>
            </div>
        </div>
    </header>
