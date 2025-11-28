<?php
/**
 * Single Post Template
 * Used when viewing individual blog posts
 */

get_header();
?>

<main id="main-content" class="site-main">
    <div class="container">
        
        <!-- WordPress Loop for Single Post -->
        <?php while (have_posts()) : the_post(); ?>
            
            <article id="post-<?php the_ID(); ?>" <?php post_class('blog-post'); ?>>
                
                <!-- Post Header -->
                <header class="post-header">
                    <h1 class="post-title"><?php the_title(); ?></h1>
                    
                    <!-- Post Meta Information -->
                    <div class="post-meta">
                        <!-- Display author name -->
                        <span class="post-author">
                            By <?php the_author(); ?>
                        </span>
                        
                        <!-- Display publication date -->
                        <span class="post-date">
                            on <?php the_date(); ?>
                        </span>
                        
                        <!-- Display categories -->
                        <span class="post-categories">
                            in <?php the_category(', '); ?>
                        </span>
                    </div>
                </header>
                
                <!-- Featured Image -->
                <?php if (has_post_thumbnail()) : ?>
                    <div class="post-featured-image">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Post Content -->
                <div class="post-content">
                    <?php the_content(); ?>
                </div>
                
                <!-- Post Tags -->
                <footer class="post-footer">
                    <?php the_tags('<div class="post-tags">Tags: ', ', ', '</div>'); ?>
                </footer>
                
            </article>
            
            <!-- Post Navigation - Previous/Next Posts -->
            <nav class="post-navigation">
                <div class="nav-previous">
                    <?php previous_post_link('%link', '&larr; Previous Post'); ?>
                </div>
                <div class="nav-next">
                    <?php next_post_link('%link', 'Next Post &rarr;'); ?>
                </div>
            </nav>
            
        <?php endwhile; ?>
        
    </div>
</main>

<?php get_footer(); ?>