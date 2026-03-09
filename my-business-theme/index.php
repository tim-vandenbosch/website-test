<?php
/**
 * The main template file — fallback for all content types.
 *
 * @package MyBusinessTheme
 */

get_header();
?>

<main id="main-content" class="site-main">

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <?php if ( is_home() || is_front_page() ) : ?>
                <h1><?php bloginfo( 'name' ); ?></h1>
                <p><?php bloginfo( 'description' ); ?></p>
            <?php elseif ( is_archive() ) : ?>
                <h1><?php the_archive_title(); ?></h1>
                <?php the_archive_description( '<p>', '</p>' ); ?>
            <?php elseif ( is_search() ) : ?>
                <h1>
                    <?php
                    /* translators: %s: search query */
                    printf( esc_html__( 'Search Results: %s', 'my-business-theme' ), '<em>' . get_search_query() . '</em>' );
                    ?>
                </h1>
            <?php else : ?>
                <h1><?php the_title(); ?></h1>
            <?php endif; ?>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <?php
            if ( have_posts() ) :
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <div class="entry-content">
                            <?php the_content(); ?>
                        </div>
                    </article>
                    <?php
                endwhile;

                the_posts_navigation();
            else :
                ?>
                <p><?php esc_html_e( 'No content found.', 'my-business-theme' ); ?></p>
            <?php endif; ?>
        </div>
    </section>

</main>

<?php get_footer(); ?>
