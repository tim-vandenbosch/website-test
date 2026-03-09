<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container site-header__inner">

        <!-- Logo / Site Name -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home">
            <?php
            if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) {
                the_custom_logo();
            } else {
                $site_name = get_bloginfo( 'name' );
                $parts     = explode( ' ', $site_name, 2 );
                echo esc_html( $parts[0] );
                if ( isset( $parts[1] ) ) {
                    echo ' <span>' . esc_html( $parts[1] ) . '</span>';
                }
            }
            ?>
        </a>

        <!-- Mobile toggle -->
        <button class="nav-toggle" aria-controls="primary-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation', 'my-business-theme' ); ?>">
            <span></span><span></span><span></span>
        </button>

        <!-- Primary navigation -->
        <nav id="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'my-business-theme' ); ?>">
            <?php
            wp_nav_menu( [
                'theme_location' => 'primary',
                'menu_id'        => 'primary-menu',
                'menu_class'     => 'primary-nav',
                'container'      => false,
                'fallback_cb'    => 'mbt_fallback_nav',
            ] );
            ?>
        </nav>

    </div>
</header><!-- .site-header -->
