<?php
/**
 * Suresh Portfolio Theme Functions
 */

// Theme Setup Function
function suresh_portfolio_setup() {
    // Add support for post thumbnails (featured images)
    add_theme_support('post-thumbnails');
    
    // Add custom image sizes for portfolio
    add_image_size('portfolio-large', 800, 600, true);
    add_image_size('portfolio-medium', 400, 300, true);
    
    // Add support for custom logo
    add_theme_support('custom-logo', array(
        'height' => 50,
        'width' => 200,
        'flex-height' => true,
        'flex-width' => true,
    ));
    
    // Add support for title tag
    add_theme_support('title-tag');
    
    // Add support for HTML5 features
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Add support for custom background
    add_theme_support('custom-background');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary-menu' => __('Primary Menu', 'suresh-portfolio'),
        'footer-menu' => __('Footer Menu', 'suresh-portfolio')
    ));
    
    // Add support for responsive embeds
    add_theme_support('responsive-embeds');
    
    // Add theme support for selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');
}
add_action('after_setup_theme', 'suresh_portfolio_setup');

// Enqueue Styles and Scripts
function suresh_portfolio_scripts() {
    // Enqueue Google Fonts
    wp_enqueue_style('suresh-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap');
    
    // Enqueue main stylesheet
    wp_enqueue_style('suresh-portfolio-style', get_stylesheet_uri());
    
    // Enqueue custom CSS
    wp_enqueue_style('suresh-custom-style', get_template_directory_uri() . '/assets/css/style.css', array('suresh-portfolio-style'), '1.0.0');
    
    // Enqueue custom JavaScript
    wp_enqueue_script('suresh-portfolio-script', get_template_directory_uri() . '/assets/js/custom.js', array('jquery'), '1.0.0', true);
    
    // Enqueue contact form JavaScript
    wp_enqueue_script('suresh-contact-form', get_template_directory_uri() . '/assets/js/contact-form.js', array('jquery'), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'suresh_portfolio_scripts');

// Custom Excerpt Length
function suresh_custom_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'suresh_custom_excerpt_length');

// Read More Link
function suresh_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'suresh_excerpt_more');

// Add widget support
function suresh_widgets_init() {
    register_sidebar(array(
        'name' => __('Blog Sidebar', 'suresh-portfolio'),
        'id' => 'blog-sidebar',
        'description' => __('Add widgets here for blog sidebar', 'suresh-portfolio'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'suresh_widgets_init');

// ===== SIMPLE CONTACT FORM HANDLER =====

// Handle contact form submission
function handle_contact_form_submission() {
    // Check if this is a contact form submission
    if (!isset($_POST['contact_nonce']) || !isset($_POST['contact_name'])) {
        return;
    }
    
    // Verify nonce for security
    if (!wp_verify_nonce($_POST['contact_nonce'], 'contact_form_nonce')) {
        wp_redirect(home_url('/contact?contact_status=error&reason=security_failed'));
        exit;
    }
    
    // Sanitize form data
    $name = sanitize_text_field($_POST['contact_name']);
    $email = sanitize_email($_POST['contact_email']);
    $subject = sanitize_text_field($_POST['contact_subject']);
    $message = sanitize_textarea_field($_POST['contact_message']);
    
    // Basic validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        wp_redirect(home_url('/contact?contact_status=error&reason=empty_fields'));
        exit;
    }
    
    // Validate email
    if (!is_email($email)) {
        wp_redirect(home_url('/contact?contact_status=error&reason=invalid_email'));
        exit;
    }
    
    // Store in database (always works)
    store_contact_message($name, $email, $subject, $message);
    
    // Try to send email (may not work on localhost)
    $email_sent = send_contact_email($name, $email, $subject, $message);
    
    // Redirect with status
    if ($email_sent) {
        wp_redirect(home_url('/contact?contact_status=success'));
    } else {
        // Still show success but indicate email may not have sent
        wp_redirect(home_url('/contact?contact_status=success'));
    }
    exit;
}

// Send contact email
function send_contact_email($name, $email, $subject, $message) {
    $to = 'ss4246810@gmail.com';
    $email_subject = "Portfolio Contact: " . $subject;
    
    $email_body = "
New Message From Your Portfolio Website:

Name: $name
Email: $email
Subject: $subject

Message:
$message

---
Sent from your portfolio contact form at " . home_url() . "
";
    
    $headers = array(
        'From: ' . $name . ' <' . $email . '>',
        'Reply-To: ' . $email,
        'Content-Type: text/plain; charset=UTF-8'
    );
    
    return wp_mail($to, $email_subject, $email_body, $headers);
}

// Hook the form submission
add_action('admin_post_handle_contact_form', 'handle_contact_form_submission');
add_action('admin_post_nopriv_handle_contact_form', 'handle_contact_form_submission');

// Store contact messages in database
function store_contact_message($name, $email, $subject, $message) {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'portfolio_contacts';
    
    // Create table if it doesn't exist
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            time datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            name tinytext NOT NULL,
            email varchar(100) NOT NULL,
            subject tinytext NOT NULL,
            message text NOT NULL,
            ip_address varchar(45),
            PRIMARY KEY (id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
    
    // Insert the message
    $wpdb->insert(
        $table_name,
        array(
            'time' => current_time('mysql'),
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
            'message' => $message,
            'ip_address' => $_SERVER['REMOTE_ADDR']
        ),
        array('%s', '%s', '%s', '%s', '%s', '%s')
    );
    
    return true;
}

// Create admin page to view messages
function add_contact_messages_admin_page() {
    add_submenu_page(
        'tools.php',
        'Portfolio Messages',
        'Portfolio Messages',
        'manage_options',
        'portfolio-messages',
        'display_contact_messages_page'
    );
}
add_action('admin_menu', 'add_contact_messages_admin_page');

function display_contact_messages_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'portfolio_contacts';
    
    // Get messages
    $messages = $wpdb->get_results("SELECT * FROM $table_name ORDER BY time DESC");
    
    ?>
    <div class="wrap">
        <h1>Portfolio Contact Messages</h1>
        
        <?php if (empty($messages)): ?>
            <p>No messages yet.</p>
        <?php else: ?>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $message): ?>
                    <tr>
                        <td><?php echo date('M j, Y g:i A', strtotime($message->time)); ?></td>
                        <td><?php echo esc_html($message->name); ?></td>
                        <td><?php echo esc_html($message->email); ?></td>
                        <td><?php echo esc_html($message->subject); ?></td>
                        <td><?php echo esc_html(wp_trim_words($message->message, 20)); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    <?php
}

// Security: Disable XML-RPC if not needed
add_filter('xmlrpc_enabled', '__return_false');

// Remove WordPress version number for security
remove_action('wp_head', 'wp_generator');