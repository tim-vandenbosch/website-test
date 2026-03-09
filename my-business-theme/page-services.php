<?php
/**
 * Template for the Services overview page (slug: services).
 *
 * @package MyBusinessTheme
 */

get_header();

$services = mbt_get_services();
?>

<main id="main-content" class="site-main">

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <h1><?php the_title(); ?></h1>
            <p><?php esc_html_e( 'Everything your business needs to thrive online — under one roof.', 'my-business-theme' ); ?></p>
        </div>
    </section>

    <!-- Services List -->
    <section class="section">
        <div class="container">
            <div class="section-heading section-heading--center">
                <h2><?php esc_html_e( 'Our Services', 'my-business-theme' ); ?></h2>
                <p><?php esc_html_e( 'Click a service to learn more about what we offer.', 'my-business-theme' ); ?></p>
            </div>

            <div style="display:grid;gap:1.5rem;">
                <?php foreach ( $services as $service ) :
                    $service_page = get_page_by_path( $service['slug'] );
                ?>
                <div class="service-item">
                    <div class="service-item__icon" aria-hidden="true"><?php echo esc_html( $service['icon'] ); ?></div>
                    <div class="service-item__content">
                        <h3>
                            <?php if ( $service_page ) : ?>
                                <a href="<?php echo esc_url( get_permalink( $service_page->ID ) ); ?>">
                                    <?php echo esc_html( $service['title'] ); ?>
                                </a>
                            <?php else : ?>
                                <?php echo esc_html( $service['title'] ); ?>
                            <?php endif; ?>
                        </h3>
                        <p><?php echo esc_html( $service['description'] ); ?></p>
                        <?php if ( $service_page ) : ?>
                            <a href="<?php echo esc_url( get_permalink( $service_page->ID ) ); ?>" class="btn btn--outline" style="margin-top:.75rem;"
                               aria-label="<?php /* translators: %s: service name */ printf( esc_attr__( 'Learn more about %s', 'my-business-theme' ), esc_attr( $service['title'] ) ); ?>">
                                <?php esc_html_e( 'Learn more', 'my-business-theme' ); ?> <span aria-hidden="true">→</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        </div>
    </section>

    <!-- CTA -->
    <section class="cta-banner">
        <div class="container">
            <h2><?php esc_html_e( 'Not sure which service you need?', 'my-business-theme' ); ?></h2>
            <p><?php esc_html_e( 'Our team will help you find the perfect solution for your business.', 'my-business-theme' ); ?></p>
            <?php
            $about = get_page_by_path( 'about' );
            if ( $about ) :
            ?>
            <a href="<?php echo esc_url( get_permalink( $about->ID ) ); ?>" class="btn btn--white">
                <?php esc_html_e( 'Talk to Us', 'my-business-theme' ); ?>
            </a>
            <?php endif; ?>
        </div>
    </section>

</main>

<?php get_footer(); ?>
