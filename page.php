<?php
/**
 * Template for displaying all regular pages
 * This template is used when viewing individual pages
 */

get_header(); 
?>

<main id="main-content" class="site-main">
    <div class="container">
        
        <!-- WordPress Loop - CRITICAL for content display -->
        <?php while (have_posts()) : the_post(); ?>
            
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                
                <!-- Page Title -->
                <header class="page-header">
                    <h1 class="page-title"><?php the_title(); ?></h1>
                </header>
                
                <!-- Page Content -->
                <div class="page-content">
                    <?php the_content(); ?>
                </div>
                
            </article>
            
        <?php endwhile; ?>
        
    </div>
</main>

<?php get_footer(); ?>