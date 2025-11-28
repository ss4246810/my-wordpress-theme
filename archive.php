<?php
/**
 * Archive Template
 * Used for blog archive, category pages, tag pages, author pages
 */

get_header();
?>

<main id="main-content" class="site-main">
    <div class="container">
        
        <!-- Archive Header -->
        <header class="archive-header">
            <h1 class="archive-title">
                <?php
                if (is_category()) {
                    printf(__('Category: %s', 'suresh-portfolio'), single_cat_title('', false));
                } elseif (is_tag()) {
                    printf(__('Tag: %s', 'suresh-portfolio'), single_tag_title('', false));
                } elseif (is_author()) {
                    printf(__('Author: %s', 'suresh-portfolio'), get_the_author());
                } elseif (is_date()) {
                    printf(__('Date: %s', 'suresh-portfolio'), get_the_date('F Y'));
                } else {
                    echo __('Blog Archive', 'suresh-portfolio');
                }
                ?>
            </h1>
            
            <!-- Archive Description -->
            <?php
            if (is_category()) {
                $category_description = category_description();
                if (!empty($category_description)) {
                    echo '<div class="archive-description">' . $category_description . '</div>';
                }
            }
            ?>
        </header>
        
        <!-- Blog Posts Loop -->
        <div class="blog-posts">
            <?php if (have_posts()) : ?>
                
                <?php while (have_posts()) : the_post(); ?>
                    
                    <article id="post-<?php the_ID(); ?>" <?php post_class('blog-post-excerpt'); ?>>
                        
                        <!-- Featured Image -->
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium'); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="post-content">
                            <!-- Post Title -->
                            <h2 class="post-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            
                            <!-- Post Meta -->
                            <div class="post-meta">
                                <span class="post-date"><?php echo get_the_date(); ?></span>
                                <span class="post-categories"><?php the_category(', '); ?></span>
                            </div>
                            
                            <!-- Post Excerpt -->
                            <div class="post-excerpt">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <!-- Read More Link -->
                            <a href="<?php the_permalink(); ?>" class="read-more">
                                Read More &rarr;
                            </a>
                        </div>
                        
                    </article>
                    
                <?php endwhile; ?>
                
                <!-- Pagination -->
                <div class="pagination">
                    <?php
                    echo paginate_links(array(
                        'prev_text' => '&larr; Previous',
                        'next_text' => 'Next &rarr;',
                        'mid_size' => 2
                    ));
                    ?>
                </div>
                
            <?php else : ?>
                
                <!-- No Posts Found -->
                <div class="no-posts">
                    <h2><?php _e('No posts found.', 'suresh-portfolio'); ?></h2>
                    <p><?php _e('Try searching for something else.', 'suresh-portfolio'); ?></p>
                </div>
                
            <?php endif; ?>
        </div>
        
    </div>
</main>

<?php get_footer(); ?>