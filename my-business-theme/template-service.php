<?php
/**
 * Template Name: Service Page
 * Template Post Type: page
 *
 * Reusable template for individual service pages.
 * Automatically matches service data from the 'mbt_services' filter based on the page slug.
 *
 * @package MyBusinessTheme
 */

get_header();

// Try to find the matching service definition by the current page slug.
$current_slug = get_post_field( 'post_name', get_the_ID() );
$service      = mbt_get_service_by_slug( $current_slug );

// Per-service feature content — filterable so child themes / plugins can override.
$default_features = [
    'hosting' => [
        [
            'title' => __( 'Managed Hosting', 'my-business-theme' ),
            'body'  => __( 'We handle server maintenance, updates and backups so you never have to worry.', 'my-business-theme' ),
        ],
        [
            'title' => __( '99.9% Uptime SLA', 'my-business-theme' ),
            'body'  => __( 'Industry-leading uptime backed by a solid service-level agreement.', 'my-business-theme' ),
        ],
        [
            'title' => __( 'SSL & Security', 'my-business-theme' ),
            'body'  => __( 'Free SSL certificates and automatic malware scanning included with every plan.', 'my-business-theme' ),
        ],
        [
            'title' => __( 'Scalable Resources', 'my-business-theme' ),
            'body'  => __( 'Upgrade your plan in seconds as your traffic grows — no downtime.', 'my-business-theme' ),
        ],
    ],
    'website-building' => [
        [
            'title' => __( 'Custom Design', 'my-business-theme' ),
            'body'  => __( 'Bespoke designs that reflect your brand identity and stand out from the crowd.', 'my-business-theme' ),
        ],
        [
            'title' => __( 'Mobile-First', 'my-business-theme' ),
            'body'  => __( 'Every website we build is fully responsive and optimised for all screen sizes.', 'my-business-theme' ),
        ],
        [
            'title' => __( 'SEO Ready', 'my-business-theme' ),
            'body'  => __( 'Structured, fast and accessible code that search engines love.', 'my-business-theme' ),
        ],
        [
            'title' => __( 'CMS Integration', 'my-business-theme' ),
            'body'  => __( 'Easily manage your own content with WordPress or any CMS you prefer.', 'my-business-theme' ),
        ],
    ],
    'intranets' => [
        [
            'title' => __( 'Employee Directories', 'my-business-theme' ),
            'body'  => __( 'Centralised staff profiles and contact info accessible to your whole team.', 'my-business-theme' ),
        ],
        [
            'title' => __( 'Document Management', 'my-business-theme' ),
            'body'  => __( 'Store, organise and share documents with fine-grained permission controls.', 'my-business-theme' ),
        ],
        [
            'title' => __( 'Team Collaboration', 'my-business-theme' ),
            'body'  => __( 'Integrated tools for announcements, forums and project tracking.', 'my-business-theme' ),
        ],
        [
            'title' => __( 'Single Sign-On', 'my-business-theme' ),
            'body'  => __( 'Connect your intranet with existing identity providers for a seamless login experience.', 'my-business-theme' ),
        ],
    ],
];

/**
 * Filter the feature lists for service pages.
 *
 * @param array  $features     Associative array keyed by service slug.
 * @param string $current_slug The slug of the current service page.
 */
$features = apply_filters( 'mbt_service_features', $default_features, $current_slug );
$service_features = isset( $features[ $current_slug ] ) ? $features[ $current_slug ] : [];

// Breadcrumb helpers.
$services_page = get_page_by_path( 'services' );
?>

<main id="main-content" class="site-main">

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <?php if ( $service ) : ?>
                <p style="font-size:3rem;margin-bottom:.5rem;" aria-hidden="true"><?php echo esc_html( $service['icon'] ); ?></p>
            <?php endif; ?>
            <h1><?php the_title(); ?></h1>
            <?php if ( $service ) : ?>
                <p><?php echo esc_html( $service['description'] ); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Breadcrumb -->
    <?php if ( $services_page ) : ?>
    <div style="background:var(--color-bg-alt);border-bottom:1px solid var(--color-border);padding:.75rem 0;font-size:.9rem;">
        <div class="container">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'my-business-theme' ); ?></a>
            &rsaquo;
            <a href="<?php echo esc_url( get_permalink( $services_page->ID ) ); ?>"><?php esc_html_e( 'Services', 'my-business-theme' ); ?></a>
            &rsaquo;
            <?php the_title(); ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Features Grid -->
    <?php if ( ! empty( $service_features ) ) : ?>
    <section class="section section--alt">
        <div class="container">
            <div class="section-heading section-heading--center">
                <h2>
                    <?php
                    /* translators: %s: service name */
                    printf( esc_html__( 'What\'s Included in Our %s Service', 'my-business-theme' ), esc_html( get_the_title() ) );
                    ?>
                </h2>
            </div>
            <div class="service-features">
                <?php foreach ( $service_features as $feature ) : ?>
                <div class="service-feature">
                    <h4><?php echo esc_html( $feature['title'] ); ?></h4>
                    <p><?php echo esc_html( $feature['body'] ); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Optional page editor content -->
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

    <!-- Other Services -->
    <?php
    $other_services = array_filter(
        mbt_get_services(),
        function( $s ) use ( $current_slug ) {
            return $s['slug'] !== $current_slug;
        }
    );
    if ( ! empty( $other_services ) ) :
    ?>
    <section class="section">
        <div class="container">
            <div class="section-heading section-heading--center">
                <h2><?php esc_html_e( 'Explore Our Other Services', 'my-business-theme' ); ?></h2>
            </div>
            <div class="grid-3">
                <?php foreach ( $other_services as $other ) :
                    $other_page = get_page_by_path( $other['slug'] );
                ?>
                <div class="card text-center">
                    <div class="card__icon"><?php echo esc_html( $other['icon'] ); ?></div>
                    <h3 class="card__title"><?php echo esc_html( $other['title'] ); ?></h3>
                    <p class="card__body"><?php echo esc_html( $other['description'] ); ?></p>
                    <?php if ( $other_page ) : ?>
                        <a href="<?php echo esc_url( get_permalink( $other_page->ID ) ); ?>" class="card__link"
                           aria-label="<?php /* translators: %s: service name */ printf( esc_attr__( 'Learn more about %s', 'my-business-theme' ), esc_attr( $other['title'] ) ); ?>">
                            <?php esc_html_e( 'Learn more', 'my-business-theme' ); ?> <span aria-hidden="true">→</span>
                        </a>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- CTA -->
    <section class="cta-banner">
        <div class="container">
            <h2><?php esc_html_e( 'Interested in This Service?', 'my-business-theme' ); ?></h2>
            <p><?php esc_html_e( 'Get in touch and we\'ll find the right plan for your business.', 'my-business-theme' ); ?></p>
            <?php
            $about = get_page_by_path( 'about' );
            if ( $about ) :
            ?>
            <a href="<?php echo esc_url( get_permalink( $about->ID ) ); ?>" class="btn btn--white">
                <?php esc_html_e( 'Contact Us', 'my-business-theme' ); ?>
            </a>
            <?php endif; ?>
        </div>
    </section>

</main>

<?php get_footer(); ?>
