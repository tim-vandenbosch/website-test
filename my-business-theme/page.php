<?php
/**
 * Generic page template.
 *
 * @package MyBusinessTheme
 */

get_header();
?>

<main id="main-content" class="site-main">

    <?php while ( have_posts() ) : the_post(); ?>

        <!-- Page Hero -->
        <section class="page-hero">
            <div class="container">
                <h1><?php the_title(); ?></h1>
                <?php if ( has_excerpt() ) : ?>
                    <p><?php the_excerpt(); ?></p>
                <?php endif; ?>
            </div>
        </section>

        <!-- Page Content -->
        <section class="section">
            <div class="container">
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </div>
        </section>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>
