<?php
/**
 * Custom Homepage Template
 * WordPress will use this instead of index.php for the homepage
 */

get_header();
?>

<main id="main-content" class="homepage">
    
    <!-- Hero Section -->
    <!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content fade-in-up">
            <!-- Your Profile Photo -->
            <div class="profile-photo">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/suresh.png" alt="Suresh Shrestha">
            </div>
            
            <h1>Suresh Shrestha</h1>
            <p>BCA Final Year Student & Full-Stack Developer</p>
            
            <div class="hero-buttons">
                <a href="#portfolio" class="btn btn-primary">View My Work</a>
                <a href="#contact" class="btn btn-secondary">Contact Me</a>
            </div>
        </div>
    </div>
</section>
    
    <!-- Quick Introduction -->
    <section class="intro-section" style="padding: 80px 0; background: #f8f9fa;">
        <div class="container">
            <div class="intro-content" style="text-align: center; max-width: 800px; margin: 0 auto;">
                <h2 style="margin-bottom: 30px;">About Me</h2>
                <p style="font-size: 1.2rem; line-height: 1.6;">
                    Motivated and detail-oriented BCA final-year student passionate about web development, 
                    Java programming, and creating user-friendly applications. Currently seeking internship 
                    opportunities to apply my skills in real-world projects.
                </p>
                
                <!-- Quick Stats -->
                <div class="quick-stats" style="display: flex; justify-content: center; gap: 50px; margin-top: 50px;">
                    <div class="stat">
                        <h3 style="font-size: 2.5rem; color: #667eea;">3+</h3>
                        <p>Projects Completed</p>
                    </div>
                    <div class="stat">
                        <h3 style="font-size: 2.5rem; color: #667eea;">2</h3>
                        <p>Programming Languages</p>
                    </div>
                    <div class="stat">
                        <h3 style="font-size: 2.5rem; color: #667eea;">1</h3>
                        <p>Year Experience</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>