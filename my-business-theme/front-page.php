<?php
/**
 * Front page template — displayed as the static home page.
 *
 * @package MyBusinessTheme
 */

get_header();

$services_page = get_page_by_path( 'services' );
$about_page    = get_page_by_path( 'about' );
?>

<main id="main-content" class="site-main">

    <!-- ================================================
         Hero Section
         ================================================ -->
    <section class="hero">
        <div class="container">
            <h1><?php esc_html_e( 'Professional Digital Services for Your Business', 'my-business-theme' ); ?></h1>
            <p><?php esc_html_e( 'We offer hosting, website building and intranet solutions — everything you need to succeed online.', 'my-business-theme' ); ?></p>
            <div class="hero__cta">
                <?php if ( $services_page ) : ?>
                    <a href="<?php echo esc_url( get_permalink( $services_page->ID ) ); ?>" class="btn btn--primary">
                        <?php esc_html_e( 'View Our Services', 'my-business-theme' ); ?>
                    </a>
                <?php endif; ?>
                <?php if ( $about_page ) : ?>
                    <a href="<?php echo esc_url( get_permalink( $about_page->ID ) ); ?>" class="btn btn--outline" style="color:#fff;border-color:#fff;">
                        <?php esc_html_e( 'About Us', 'my-business-theme' ); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ================================================
         Services Overview
         ================================================ -->
    <section class="section section--alt">
        <div class="container">
            <div class="section-heading section-heading--center">
                <h2><?php esc_html_e( 'What We Do', 'my-business-theme' ); ?></h2>
                <p><?php esc_html_e( 'Tailored digital solutions to help your business grow.', 'my-business-theme' ); ?></p>
            </div>

            <div class="grid-3">
                <?php foreach ( mbt_get_services() as $service ) :
                    $service_page = get_page_by_path( $service['slug'] );
                ?>
                <div class="card">
                    <div class="card__icon"><?php echo esc_html( $service['icon'] ); ?></div>
                    <h3 class="card__title"><?php echo esc_html( $service['title'] ); ?></h3>
                    <p class="card__body"><?php echo esc_html( $service['description'] ); ?></p>
                    <?php if ( $service_page ) : ?>
                        <a href="<?php echo esc_url( get_permalink( $service_page->ID ) ); ?>" class="card__link"
                           aria-label="<?php /* translators: %s: service name */ printf( esc_attr__( 'Learn more about %s', 'my-business-theme' ), esc_attr( $service['title'] ) ); ?>">
                            <?php esc_html_e( 'Learn more', 'my-business-theme' ); ?> <span aria-hidden="true">→</span>
                        </a>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ================================================
         Why Choose Us
         ================================================ -->
    <section class="section">
        <div class="container">
            <div class="section-heading section-heading--center">
                <h2><?php esc_html_e( 'Why Choose Us?', 'my-business-theme' ); ?></h2>
            </div>
            <div class="grid-3">
                <div class="card text-center">
                    <div class="card__icon">⚡</div>
                    <h3 class="card__title"><?php esc_html_e( 'Lightning Fast', 'my-business-theme' ); ?></h3>
                    <p class="card__body"><?php esc_html_e( 'Optimised infrastructure that keeps your site fast and responsive 24/7.', 'my-business-theme' ); ?></p>
                </div>
                <div class="card text-center">
                    <div class="card__icon">🛡️</div>
                    <h3 class="card__title"><?php esc_html_e( 'Secure by Default', 'my-business-theme' ); ?></h3>
                    <p class="card__body"><?php esc_html_e( 'Enterprise-grade security so you can focus on your business, not threats.', 'my-business-theme' ); ?></p>
                </div>
                <div class="card text-center">
                    <div class="card__icon">💬</div>
                    <h3 class="card__title"><?php esc_html_e( 'Expert Support', 'my-business-theme' ); ?></h3>
                    <p class="card__body"><?php esc_html_e( 'Our team is available around the clock to help you every step of the way.', 'my-business-theme' ); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================
         CTA Banner
         ================================================ -->
    <section class="cta-banner">
        <div class="container">
            <h2><?php esc_html_e( 'Ready to Get Started?', 'my-business-theme' ); ?></h2>
            <p><?php esc_html_e( 'Let\'s build something great together. Talk to our team today.', 'my-business-theme' ); ?></p>
            <?php if ( $about_page ) : ?>
                <a href="<?php echo esc_url( get_permalink( $about_page->ID ) ); ?>" class="btn btn--white">
                    <?php esc_html_e( 'Get In Touch', 'my-business-theme' ); ?>
                </a>
            <?php endif; ?>
        </div>
    </section>

</main>

<?php get_footer(); ?>
