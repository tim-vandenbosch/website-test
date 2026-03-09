<footer class="site-footer">
    <div class="container">
        <div class="site-footer__grid">

            <!-- Brand column -->
            <div class="site-footer__brand">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home">
                    <?php
                    $site_name = get_bloginfo( 'name' );
                    $parts     = explode( ' ', $site_name, 2 );
                    echo esc_html( $parts[0] );
                    if ( isset( $parts[1] ) ) {
                        echo ' <span>' . esc_html( $parts[1] ) . '</span>';
                    }
                    ?>
                </a>
                <p><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
            </div>

            <!-- Company links -->
            <div class="footer-nav">
                <h4><?php esc_html_e( 'Company', 'my-business-theme' ); ?></h4>
                <ul>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'my-business-theme' ); ?></a></li>
                    <?php
                    $about = get_page_by_path( 'about' );
                    if ( $about ) :
                    ?>
                    <li><a href="<?php echo esc_url( get_permalink( $about->ID ) ); ?>"><?php esc_html_e( 'About', 'my-business-theme' ); ?></a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Services links -->
            <div class="footer-nav">
                <h4><?php esc_html_e( 'Services', 'my-business-theme' ); ?></h4>
                <ul>
                    <?php foreach ( mbt_get_services() as $service ) :
                        $page = get_page_by_path( $service['slug'] );
                        if ( $page ) :
                    ?>
                    <li>
                        <a href="<?php echo esc_url( get_permalink( $page->ID ) ); ?>">
                            <?php echo esc_html( $service['title'] ); ?>
                        </a>
                    </li>
                    <?php
                        endif;
                    endforeach;
                    ?>
                </ul>
            </div>

        </div><!-- .site-footer__grid -->

        <div class="site-footer__bottom">
            <p>
                &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>.
                <?php esc_html_e( 'All rights reserved.', 'my-business-theme' ); ?>
            </p>
            <p>
                <?php
                /* translators: %s: WordPress.org URL */
                printf(
                    esc_html__( 'Powered by %s', 'my-business-theme' ),
                    '<a href="https://wordpress.org" target="_blank" rel="noopener noreferrer">WordPress</a>'
                );
                ?>
            </p>
        </div>
    </div>
</footer><!-- .site-footer -->

<?php wp_footer(); ?>
</body>
</html>
