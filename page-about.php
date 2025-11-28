<?php
/**
 * About Page Template
 * This template will be used when you create a page titled "About"
 */

get_header();
?>

<main id="main-content" class="site-main">
    <div class="container">
        
        <!-- Hero Section -->
        <section class="about-hero" style="padding: 60px 0; text-align: center;">
            <div class="profile-section">
                <!-- Your Profile Photo -->
                <div class="profile-photo" style="width: 200px; height: 200px; border-radius: 50%; background: #f0f0f0; margin: 0 auto 30px; overflow: hidden; border: 5px solid #667eea;">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/suresh.png" alt="Suresh Shrestha" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                
                <h1 style="font-size: 2.5rem; margin-bottom: 10px;">Suresh Shrestha</h1>
                <p style="font-size: 1.3rem; color: #667eea; margin-bottom: 20px;">BCA Final Year Student & Full-Stack Developer</p>
                
                <!-- Contact Info -->
                <div class="contact-info" style="margin-bottom: 30px;">
                    <p style="margin: 5px 0;">📍 Manmaiju, Kathmandu, Nepal</p>
                    <p style="margin: 5px 0;">📞 9848532201 | 📧 ss4246810@gmail.com</p>
                    <div class="social-links" style="margin-top: 15px;">
                        <a href="https://github.com/ss4246810" target="_blank" style="margin: 0 10px; text-decoration: none;">GitHub</a>
                        <a href="https://linkedin.com/in/suresh-shrestha-433413318" target="_blank" style="margin: 0 10px; text-decoration: none;">LinkedIn</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Career Objective -->
        <section class="career-objective" style="padding: 40px 0;">
            <h2 style="margin-bottom: 20px; color: #333;">Career Objective</h2>
            <div class="objective-content" style="background: #f8f9fa; padding: 30px; border-radius: 10px;">
                <p style="font-size: 1.1rem; line-height: 1.6;">
                    Motivated and detail-oriented Bachelor in Computer Applications (BCA) final-year student, 
                    seeking an internship opportunity to apply my programming knowledge and development skills 
                    in a real-world setting. Eager to contribute to software and web-based projects, especially 
                    in Java, PHP, and database-driven applications, while gaining hands-on experience in a 
                    professional environment.
                </p>
            </div>
        </section>

        <!-- Education Section -->
        <section class="education-section" style="padding: 40px 0;">
            <h2 style="margin-bottom: 30px; color: #333;">Education</h2>
            <div class="education-item" style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3 style="color: #667eea; margin-bottom: 10px;">Bachelor in Computer Applications (BCA)</h3>
                <p style="font-weight: bold; margin-bottom: 5px;">Kathmandu Business Campus - Tribhuvan University</p>
                <p style="color: #666; margin-bottom: 10px;">3rd Year, 6th Semester (Running)</p>
                <div class="courses">
                    <strong>Relevant Courses:</strong>
                    <p>Java, Web Technology, Network Programming, Mobile Programming, Database Management Systems, Software Engineering, Applied Economics</p>
                </div>
            </div>
        </section>

        <!-- Technical Skills -->
        <section class="skills-section" style="padding: 40px 0;">
            <h2 style="margin-bottom: 30px; color: #333;">Technical Skills</h2>
            <div class="skills-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                
                <!-- Programming Languages -->
                <div class="skill-category" style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <h3 style="color: #667eea; margin-bottom: 15px;">Programming Languages</h3>
                    <div class="skill-items">
                        <span class="skill-tag" style="display: inline-block; background: #667eea; color: white; padding: 5px 15px; border-radius: 20px; margin: 5px;">Java</span>
                        <span class="skill-tag" style="display: inline-block; background: #667eea; color: white; padding: 5px 15px; border-radius: 20px; margin: 5px;">PHP</span>
                        <span class="skill-tag" style="display: inline-block; background: #667eea; color: white; padding: 5px 15px; border-radius: 20px; margin: 5px;">JavaScript</span>
                        <span class="skill-tag" style="display: inline-block; background: #667eea; color: white; padding: 5px 15px; border-radius: 20px; margin: 5px;">HTML</span>
                        <span class="skill-tag" style="display: inline-block; background: #667eea; color: white; padding: 5px 15px; border-radius: 20px; margin: 5px;">CSS</span>
                    </div>
                </div>

                <!-- Frameworks & Technologies -->
                <div class="skill-category" style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <h3 style="color: #667eea; margin-bottom: 15px;">Frameworks & Technologies</h3>
                    <div class="skill-items">
                        <span class="skill-tag" style="display: inline-block; background: #667eea; color: white; padding: 5px 15px; border-radius: 20px; margin: 5px;">Java Servlet</span>
                        <span class="skill-tag" style="display: inline-block; background: #667eea; color: white; padding: 5px 15px; border-radius: 20px; margin: 5px;">JSP</span>
                        <span class="skill-tag" style="display: inline-block; background: #667eea; color: white; padding: 5px 15px; border-radius: 20px; margin: 5px;">Bootstrap</span>
                        <span class="skill-tag" style="display: inline-block; background: #667eea; color: white; padding: 5px 15px; border-radius: 20px; margin: 5px;">Tailwind</span>
                    </div>
                </div>

                <!-- Database -->
                <div class="skill-category" style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <h3 style="color: #667eea; margin-bottom: 15px;">Database</h3>
                    <div class="skill-items">
                        <span class="skill-tag" style="display: inline-block; background: #667eea; color: white; padding: 5px 15px; border-radius: 20px; margin: 5px;">MySQL</span>
                        <span class="skill-tag" style="display: inline-block; background: #667eea; color: white; padding: 5px 15px; border-radius: 20px; margin: 5px;">phpMyAdmin</span>
                    </div>
                </div>

                <!-- Tools & Concepts -->
                <div class="skill-category" style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <h3 style="color: #667eea; margin-bottom: 15px;">Tools & Concepts</h3>
                    <div class="skill-items">
                        <span class="skill-tag" style="display: inline-block; background: #667eea; color: white; padding: 5px 15px; border-radius: 20px; margin: 5px;">Eclipse</span>
                        <span class="skill-tag" style="display: inline-block; background: #667eea; color: white; padding: 5px 15px; border-radius: 20px; margin: 5px;">XAMPP</span>
                        <span class="skill-tag" style="display: inline-block; background: #667eea; color: white; padding: 5px 15px; border-radius: 20px; margin: 5px;">VS Code</span>
                        <span class="skill-tag" style="display: inline-block; background: #667eea; color: white; padding: 5px 15px; border-radius: 20px; margin: 5px;">Figma</span>
                        <span class="skill-tag" style="display: inline-block; background: #667eea; color: white; padding: 5px 15px; border-radius: 20px; margin: 5px;">OOP</span>
                        <span class="skill-tag" style="display: inline-block; background: #667eea; color: white; padding: 5px 15px; border-radius: 20px; margin: 5px;">MVC</span>
                    </div>
                </div>

            </div>
        </section>

        <!-- Soft Skills & Languages -->
        <section class="additional-skills" style="padding: 40px 0;">
            <div class="skills-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                
                <!-- Soft Skills -->
                <div class="soft-skills">
                    <h3 style="margin-bottom: 20px; color: #333;">Soft Skills</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: 8px 0; border-bottom: 1px solid #eee;">• Problem-solving and analytical thinking</li>
                        <li style="padding: 8px 0; border-bottom: 1px solid #eee;">• Time management and ability to meet deadlines</li>
                        <li style="padding: 8px 0; border-bottom: 1px solid #eee;">• Team collaboration and communication</li>
                        <li style="padding: 8px 0; border-bottom: 1px solid #eee;">• Self-motivated and eager to learn new technologies</li>
                    </ul>
                </div>

                <!-- Languages -->
                <div class="languages">
                    <h3 style="margin-bottom: 20px; color: #333;">Languages</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: 8px 0; border-bottom: 1px solid #eee;">• Nepali (Native)</li>
                        <li style="padding: 8px 0; border-bottom: 1px solid #eee;">• English (Fluent)</li>
                        <li style="padding: 8px 0; border-bottom: 1px solid #eee;">• Hindi (Conversational)</li>
                    </ul>
                </div>

            </div>
        </section>

        <!-- Availability -->
        <section class="availability" style="padding: 40px 0; text-align: center; background: #667eea; color: white; border-radius: 10px;">
            <h2 style="margin-bottom: 15px;">Availability</h2>
            <p style="font-size: 1.1rem;">
                Available for a full-time/part-time internship starting immediately. 
                Flexible with remote or in-office settings.
            </p>
        </section>

    </div>
</main>

<?php get_footer(); ?>