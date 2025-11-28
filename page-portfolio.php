<?php
/**
 * Portfolio Page Template
 * This template will be used when you create a page titled "Portfolio"
 */

get_header();
?>

<main id="main-content" class="site-main">
    <div class="container">
        
        <!-- Portfolio Header -->
        <section class="section-header fade-in-up">
            <h1 class="section-title">My Projects</h1>
            <p class="section-description">A collection of my academic projects showcasing my skills in web development, Java programming, and database management</p>
        </section>

        <!-- Portfolio Filter (We'll make this functional later) -->
        <div class="portfolio-filters">
            <button class="filter-btn active" data-filter="all">All Projects</button>
            <button class="filter-btn" data-filter="web">Web Development</button>
            <button class="filter-btn" data-filter="java">Java Projects</button>
            <button class="filter-btn" data-filter="php">PHP Projects</button>
        </div>

        <!-- Portfolio Grid -->
        <div class="portfolio-grid">
            
            <!-- Project 1: Online BCA MCQ Exam System -->
            <div class="portfolio-item" data-category="web php">
                <div class="project-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/mcq-exam-system.jpg" alt="Online BCA MCQ Exam System">
                    <div class="project-overlay">
                        <div class="project-links">
                            <a href="#" class="project-link" title="View Details">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </a>
                            <a href="https://github.com/ss4246810" target="_blank" class="project-link" title="View Code">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="project-content">
                    <h3>Online BCA MCQ Exam System</h3>
                    <p class="project-tech">
                        <span class="tech-tag">PHP</span>
                        <span class="tech-tag">MySQL</span>
                        <span class="tech-tag">JavaScript</span>
                        <span class="tech-tag">Bootstrap</span>
                    </p>
                    <p class="project-description">
                        A full-stack examination system featuring FIFO question display with countdown timer, 
                        auto-answer selection, comprehensive admin controls, and algorithm-based smart suggestions.
                    </p>
                    <div class="project-features">
                        <h4>Key Features:</h4>
                        <ul>
                            <li>FIFO question display system</li>
                            <li>Real-time countdown timer</li>
                            <li>Auto-answer selection logic</li>
                            <li>Admin panel for question management</li>
                            <li>Smart suggestion algorithms</li>
                        </ul>
                    </div>
                    <div class="project-role">
                        <strong>Role:</strong> Full-stack Developer
                    </div>
                </div>
            </div>

            <!-- Project 2: StagePass Concert Ticket Booking -->
            <div class="portfolio-item" data-category="web">
                <div class="project-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/stagepass-ticket.jpg" alt="StagePass Concert Ticket Booking">
                    <div class="project-overlay">
                        <div class="project-links">
                            <a href="#" class="project-link" title="View Details">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </a>
                            <a href="https://github.com/ss4246810" target="_blank" class="project-link" title="View Code">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="project-content">
                    <h3>StagePass - Concert Ticket Booking</h3>
                    <p class="project-tech">
                        <span class="tech-tag">HTML5</span>
                        <span class="tech-tag">CSS3</span>
                        <span class="tech-tag">JavaScript</span>
                        <span class="tech-tag">PHP</span>
                        <span class="tech-tag">Figma</span>
                    </p>
                    <p class="project-description">
                        A responsive concert ticket booking platform with modern UI/UX design, 
                        event browsing capabilities, seat selection interface, and secure booking system.
                    </p>
                    <div class="project-features">
                        <h4>Key Features:</h4>
                        <ul>
                            <li>Responsive mobile-first design</li>
                            <li>Interactive event browsing</li>
                            <li>Seat selection interface</li>
                            <li>Secure booking system</li>
                            <li>Modern UI/UX design</li>
                        </ul>
                    </div>
                    <div class="project-role">
                        <strong>Role:</strong> UI/UX Designer & Frontend Developer
                    </div>
                </div>
            </div>

            <!-- Project 3: Futsal Booking System -->
            <div class="portfolio-item" data-category="web php">
                <div class="project-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/futsal-booking.jpg" alt="Futsal Booking System">
                    <div class="project-overlay">
                        <div class="project-links">
                            <a href="#" class="project-link" title="View Details">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </a>
                            <a href="https://github.com/ss4246810" target="_blank" class="project-link" title="View Code">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="project-content">
                    <h3>Futsal Booking System</h3>
                    <p class="project-tech">
                        <span class="tech-tag">PHP</span>
                        <span class="tech-tag">MySQL</span>
                        <span class="tech-tag">JavaScript</span>
                        <span class="tech-tag">AJAX</span>
                    </p>
                    <p class="project-description">
                        A real-time futsal court booking system with live availability updates, 
                        comprehensive admin management panel, and intuitive schedule overview interface.
                    </p>
                    <div class="project-features">
                        <h4>Key Features:</h4>
                        <ul>
                            <li>Real-time booking availability</li>
                            <li>Live schedule updates</li>
                            <li>Admin management panel</li>
                            <li>User authentication system</li>
                            <li>Booking history tracking</li>
                        </ul>
                    </div>
                    <div class="project-role">
                        <strong>Role:</strong> Full-stack Web Developer
                    </div>
                </div>
            </div>

        </div>

        <!-- Call to Action Section -->
        <section class="portfolio-cta">
            <div class="cta-content">
                <h2>Interested in Working Together?</h2>
                <p>I'm currently available for internship opportunities and freelance projects. Let's discuss how we can bring your ideas to life!</p>
                <div class="cta-buttons">
                    <a href="/contact" class="btn btn-primary">Get In Touch</a>
                    <a href="/about" class="btn btn-secondary">Learn More About Me</a>
                </div>
            </div>
        </section>

    </div>
</main>

<?php get_footer(); ?>