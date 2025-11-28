<?php
/**
 * The main template file
 * This is the fallback template that WordPress uses when no other template matches
 */

get_header(); // This function includes header.php
?>

<main id="main-content" class="site-main">
    <section class="hero-section">
        <div class="container">
            <h1>Welcome to My Portfolio</h1>
            <p>This is the main content area that will display blog posts by default</p>
        </div>
    </section>
</main>

<?php 
get_footer(); // This function includes footer.php
?>