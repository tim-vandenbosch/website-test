<?php
/**
 * Template for the About page (slug: about).
 *
 * @package MyBusinessTheme
 */

get_header();
?>

<main id="main-content" class="site-main">

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <h1><?php the_title(); ?></h1>
            <p><?php esc_html_e( 'Meet the team behind your success.', 'my-business-theme' ); ?></p>
        </div>
    </section>

    <!-- Intro Section -->
    <section class="section">
        <div class="container">
            <div class="about-intro">
                <div class="about-intro__text">
                    <h2><?php esc_html_e( 'Who We Are', 'my-business-theme' ); ?></h2>
                    <p>
                        <?php esc_html_e( 'We are a passionate team of digital specialists dedicated to helping businesses of all sizes establish and grow their online presence.', 'my-business-theme' ); ?>
                    </p>
                    <p>
                        <?php esc_html_e( 'From reliable hosting and bespoke website design to powerful intranet solutions, we provide everything you need to succeed in the digital world.', 'my-business-theme' ); ?>
                    </p>
                    <?php
                    $services_page = get_page_by_path( 'services' );
                    if ( $services_page ) :
                    ?>
                    <a href="<?php echo esc_url( get_permalink( $services_page->ID ) ); ?>" class="btn btn--primary" style="margin-top:1.5rem;">
                        <?php esc_html_e( 'Explore Our Services', 'my-business-theme' ); ?>
                    </a>
                    <?php endif; ?>
                </div>
                <div class="about-intro__image">
                    <div style="background:var(--color-bg-alt);border-radius:var(--radius-lg);height:340px;display:flex;align-items:center;justify-content:center;font-size:6rem;">
                        🏢
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Values -->
    <section class="section section--alt">
        <div class="container">
            <div class="section-heading section-heading--center">
                <h2><?php esc_html_e( 'Our Values', 'my-business-theme' ); ?></h2>
                <p><?php esc_html_e( 'The principles that guide everything we do.', 'my-business-theme' ); ?></p>
            </div>
            <div class="values-grid">
                <div class="value-item">
                    <div class="value-item__icon">🎯</div>
                    <h3><?php esc_html_e( 'Results-Driven', 'my-business-theme' ); ?></h3>
                    <p><?php esc_html_e( 'We focus on measurable outcomes that genuinely move your business forward.', 'my-business-theme' ); ?></p>
                </div>
                <div class="value-item">
                    <div class="value-item__icon">🤝</div>
                    <h3><?php esc_html_e( 'Partnership', 'my-business-theme' ); ?></h3>
                    <p><?php esc_html_e( 'We treat every client as a long-term partner, not a one-off transaction.', 'my-business-theme' ); ?></p>
                </div>
                <div class="value-item">
                    <div class="value-item__icon">🔍</div>
                    <h3><?php esc_html_e( 'Transparency', 'my-business-theme' ); ?></h3>
                    <p><?php esc_html_e( 'No hidden fees, no jargon — just clear communication at every step.', 'my-business-theme' ); ?></p>
                </div>
                <div class="value-item">
                    <div class="value-item__icon">🚀</div>
                    <h3><?php esc_html_e( 'Innovation', 'my-business-theme' ); ?></h3>
                    <p><?php esc_html_e( 'We stay ahead of the curve so your business benefits from the latest technology.', 'my-business-theme' ); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Any additional page content from the editor -->
    <?php while ( have_posts() ) : the_post(); ?>
        <?php if ( get_the_content() ) : ?>
        <section class="section">
            <div class="container">
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </div>
        </section>
        <?php endif; ?>
    <?php endwhile; ?>

</main>

<?php get_footer(); ?>
