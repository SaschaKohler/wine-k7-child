<?php
/**
 * Wine K7 Child Theme Functions
 * 
 * @package Wine_K7_Child
 * @version 1.0.0
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue Parent and Child Theme Styles
 */
function wine_k7_child_enqueue_styles() {
    // Enqueue parent theme stylesheet
    wp_enqueue_style( 
        'divi-parent-style', 
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme()->parent()->get('Version')
    );

    // Enqueue compiled Tailwind CSS from theme assets
    $tailwind_path = get_stylesheet_directory() . '/assets/css/tailwind.css';
    $tailwind_version = file_exists( $tailwind_path ) ? filemtime( $tailwind_path ) : wp_get_theme()->get('Version');

    wp_enqueue_style(
        'wine-k7-tailwind',
        get_stylesheet_directory_uri() . '/assets/css/tailwind.css',
        array( 'divi-parent-style' ),
        $tailwind_version
    );

    // Enqueue child theme stylesheet
    $child_style_path = get_stylesheet_directory() . '/style.css';
    $child_style_version = file_exists( $child_style_path ) ? filemtime( $child_style_path ) : wp_get_theme()->get('Version');

    wp_enqueue_style( 
        'wine-k7-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array( 'wine-k7-tailwind' ),
        $child_style_version
    );
    
    // Enqueue custom JavaScript for scroll animations
    wp_enqueue_script(
        'wine-k7-animations',
        get_stylesheet_directory_uri() . '/js/animations.js',
        array(),
        wp_get_theme()->get('Version'),
        true
    );
    
    // Enqueue header JavaScript
    wp_enqueue_script(
        'wine-k7-header',
        get_stylesheet_directory_uri() . '/js/header.js',
        array(),
        wp_get_theme()->get('Version'),
        true
    );
    
    // Enqueue Klare Methode interactive component
    wp_enqueue_script(
        'wine-k7-klare-methode',
        get_stylesheet_directory_uri() . '/js/klare-methode.js',
        array(),
        wp_get_theme()->get('Version'),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'wine_k7_child_enqueue_styles' );

/**
 * Add Tailwind Config and Custom CSS Variables
 */
function wine_k7_add_tailwind_config() {
    ?>
    <style id="wine-k7-css-variables">
        :root {
            /* Brand Colors */
            --color-background: #0a0a0a;
            --color-foreground: #ededed;
            --color-primary: #ff6b35;
            --color-primary-light: #ff8c61;
            --color-secondary: #004e89;
            --color-accent: #2a9d8f;
            --color-muted: #1a1a1a;
            --color-purple: #9b59b6;
            --color-orange: #ffa500;
        }
    </style>
    <?php
}
add_action( 'wp_head', 'wine_k7_add_tailwind_config', 1 );


/**
 * Register Navigation Menus
 */
function wine_k7_register_menus() {
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'wine-k7-child' ),
    ) );
}
add_action( 'after_setup_theme', 'wine_k7_register_menus' );

/**
 * Add Custom Body Classes
 */
function wine_k7_custom_body_classes( $classes ) {
    // Add dark theme class
    $classes[] = 'wine-k7-dark-theme';
    
    return $classes;
}
add_filter( 'body_class', 'wine_k7_custom_body_classes' );

/**
 * Customize Divi Builder Settings
 */
function wine_k7_customize_divi_builder() {
    // Enable smooth scrolling
    add_theme_support( 'smooth-scroll' );
    
    // Add custom image sizes for optimized loading
    add_image_size( 'wine-k7-hero', 1920, 1080, true );
    add_image_size( 'wine-k7-card', 600, 400, true );
    add_image_size( 'wine-k7-thumbnail', 300, 300, true );
}
add_action( 'after_setup_theme', 'wine_k7_customize_divi_builder' );

/**
 * Add Preload for Critical Resources
 */
function wine_k7_preload_resources() {
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php
}
add_action( 'wp_head', 'wine_k7_preload_resources', 1 );

/**
 * Optimize Divi Performance
 */
function wine_k7_optimize_divi() {
    // Disable Divi jQuery migrate
    add_filter( 'wp_default_scripts', function( $scripts ) {
        if ( ! is_admin() && isset( $scripts->registered['jquery'] ) ) {
            $script = $scripts->registered['jquery'];
            if ( $script->deps ) {
                $script->deps = array_diff( $script->deps, array( 'jquery-migrate' ) );
            }
        }
    });
    
    // Defer non-critical JavaScript (but NOT animations.js - needs to run immediately)
    add_filter( 'script_loader_tag', function( $tag, $handle ) {
        if ( is_admin() ) {
            return $tag;
        }
        
        $defer_scripts = array(
            // 'wine-k7-animations', // Removed - needs to run immediately for scroll animations
        );
        
        if ( in_array( $handle, $defer_scripts ) ) {
            return str_replace( ' src', ' defer src', $tag );
        }
        
        return $tag;
    }, 10, 2 );
}
add_action( 'init', 'wine_k7_optimize_divi' );

/**
 * Add Custom Divi Color Palette
 */
function wine_k7_custom_color_palette() {
    return array(
        '#ff6b35' => esc_html__( 'Primary', 'wine-k7-child' ),
        '#ff8c61' => esc_html__( 'Primary Light', 'wine-k7-child' ),
        '#004e89' => esc_html__( 'Secondary', 'wine-k7-child' ),
        '#2a9d8f' => esc_html__( 'Accent', 'wine-k7-child' ),
        '#9b59b6' => esc_html__( 'Purple', 'wine-k7-child' ),
        '#ffa500' => esc_html__( 'Orange', 'wine-k7-child' ),
        '#0a0a0a' => esc_html__( 'Background', 'wine-k7-child' ),
        '#ededed' => esc_html__( 'Foreground', 'wine-k7-child' ),
        '#1a1a1a' => esc_html__( 'Muted', 'wine-k7-child' ),
    );
}
add_filter( 'et_builder_color_palette', 'wine_k7_custom_color_palette' );

/**
 * Security: Remove WordPress Version
 */
remove_action( 'wp_head', 'wp_generator' );

/**
 * Enable SVG Upload Support
 */
function wine_k7_enable_svg_upload( $mimes ) {
    $mimes['svg'] = 'image/svg+xml';
    $mimes['svgz'] = 'image/svg+xml';
    return $mimes;
}
add_filter( 'upload_mimes', 'wine_k7_enable_svg_upload' );

/**
 * Fix SVG Display in Media Library
 */
function wine_k7_fix_svg_display( $response, $attachment, $meta ) {
    if ( $response['mime'] === 'image/svg+xml' && empty( $response['sizes'] ) ) {
        $svg_path = get_attached_file( $attachment->ID );
        if ( file_exists( $svg_path ) ) {
            $dimensions = @getimagesize( $svg_path );
            if ( $dimensions ) {
                $response['sizes'] = array(
                    'full' => array(
                        'url' => $response['url'],
                        'width' => $dimensions[0],
                        'height' => $dimensions[1],
                        'orientation' => $dimensions[0] > $dimensions[1] ? 'landscape' : 'portrait',
                    ),
                );
            }
        }
    }
    return $response;
}
add_filter( 'wp_prepare_attachment_for_js', 'wine_k7_fix_svg_display', 10, 3 );

/**
 * Contact Form Webhook Integration - Admin Settings
 */

/**
 * Add Webhook Settings Menu to WordPress Admin
 */
function wine_k7_add_webhook_menu() {
    add_options_page(
        'Wine K7 Webhook Settings',           // Page title
        'Webhook Settings',                    // Menu title
        'manage_options',                      // Capability
        'wine-k7-webhook-settings',           // Menu slug
        'wine_k7_render_webhook_settings_page' // Callback function
    );
}
add_action( 'admin_menu', 'wine_k7_add_webhook_menu' );

/**
 * Register Webhook Settings
 */
function wine_k7_register_webhook_settings() {
    // Register settings
    register_setting(
        'wine_k7_webhook_settings_group',     // Option group
        'wine_k7_webhook_url',                // Option name
        array(
            'type'              => 'string',
            'sanitize_callback' => 'wine_k7_sanitize_webhook_url',
            'default'           => '',
        )
    );
    
    register_setting(
        'wine_k7_webhook_settings_group',
        'wine_k7_webhook_enabled',
        array(
            'type'              => 'boolean',
            'sanitize_callback' => 'rest_sanitize_boolean',
            'default'           => false,
        )
    );
    
    register_setting(
        'wine_k7_webhook_settings_group',
        'wine_k7_webhook_secret',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => '',
        )
    );
    
    // Add settings section
    add_settings_section(
        'wine_k7_webhook_main_section',       // Section ID
        'Webhook Configuration',               // Section title
        'wine_k7_webhook_section_callback',   // Callback
        'wine-k7-webhook-settings'            // Page slug
    );
    
    // Add settings fields
    add_settings_field(
        'wine_k7_webhook_enabled',
        'Enable Webhook',
        'wine_k7_webhook_enabled_callback',
        'wine-k7-webhook-settings',
        'wine_k7_webhook_main_section'
    );
    
    add_settings_field(
        'wine_k7_webhook_url',
        'Webhook URL',
        'wine_k7_webhook_url_callback',
        'wine-k7-webhook-settings',
        'wine_k7_webhook_main_section'
    );
    
    add_settings_field(
        'wine_k7_webhook_secret',
        'Webhook Secret (Optional)',
        'wine_k7_webhook_secret_callback',
        'wine-k7-webhook-settings',
        'wine_k7_webhook_main_section'
    );
}
add_action( 'admin_init', 'wine_k7_register_webhook_settings' );

/**
 * Sanitize Webhook URL
 */
function wine_k7_sanitize_webhook_url( $url ) {
    $url = trim( $url );
    
    if ( empty( $url ) ) {
        return '';
    }
    
    // Validate URL format
    if ( ! filter_var( $url, FILTER_VALIDATE_URL ) ) {
        add_settings_error(
            'wine_k7_webhook_url',
            'invalid_url',
            'Please enter a valid URL (must start with http:// or https://)',
            'error'
        );
        return get_option( 'wine_k7_webhook_url', '' );
    }
    
    // Ensure HTTPS for security (allow HTTP only for localhost/development)
    $parsed_url = parse_url( $url );
    if ( $parsed_url['scheme'] !== 'https' && $parsed_url['host'] !== 'localhost' && $parsed_url['host'] !== '127.0.0.1' ) {
        add_settings_error(
            'wine_k7_webhook_url',
            'insecure_url',
            'Webhook URL should use HTTPS for security (HTTP is only allowed for localhost)',
            'warning'
        );
    }
    
    return esc_url_raw( $url );
}

/**
 * Settings Section Callback
 */
function wine_k7_webhook_section_callback() {
    echo '<p>Configure the webhook that will be triggered when a contact form is submitted. Email sending is handled by Make.com.</p>';
}

/**
 * Webhook Enabled Field Callback
 */
function wine_k7_webhook_enabled_callback() {
    $enabled = get_option( 'wine_k7_webhook_enabled', false );
    ?>
    <label>
        <input type="checkbox" name="wine_k7_webhook_enabled" value="1" <?php checked( $enabled, true ); ?> />
        Enable webhook notifications for contact form submissions
    </label>
    <?php
}

/**
 * Webhook URL Field Callback
 */
function wine_k7_webhook_url_callback() {
    $url = get_option( 'wine_k7_webhook_url', '' );
    ?>
    <input type="url" 
           name="wine_k7_webhook_url" 
           value="<?php echo esc_attr( $url ); ?>" 
           class="regular-text"
           placeholder="https://your-webhook-url.com/endpoint" />
    <p class="description">
        Enter the full URL where form submissions should be sent (e.g., https://hooks.slack.com/services/YOUR/WEBHOOK/URL)
    </p>
    <?php
}

/**
 * Webhook Secret Field Callback
 */
function wine_k7_webhook_secret_callback() {
    $secret = get_option( 'wine_k7_webhook_secret', '' );
    ?>
    <input type="text" 
           name="wine_k7_webhook_secret" 
           value="<?php echo esc_attr( $secret ); ?>" 
           class="regular-text"
           placeholder="Optional secret key" />
    <p class="description">
        Optional: A secret key that will be sent in the webhook header for verification (x-make-apikey)
    </p>
    <?php
}

/**
 * Render Webhook Settings Page
 */
function wine_k7_render_webhook_settings_page() {
    // Check user capabilities
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    
    // Add error/success messages
    settings_errors( 'wine_k7_webhook_messages' );
    ?>
    <div class="wrap">
        <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
        
        <form action="options.php" method="post">
            <?php
            // Output security fields
            settings_fields( 'wine_k7_webhook_settings_group' );
            
            // Output settings sections
            do_settings_sections( 'wine-k7-webhook-settings' );
            
            // Output save button
            submit_button( 'Save Settings' );
            ?>
        </form>
        
        <hr />
        
        <h2>Test Webhook</h2>
        <p>Send a test payload to your webhook URL to verify the configuration.</p>
        <button type="button" class="button button-secondary" id="wine-k7-test-webhook">
            Send Test Webhook
        </button>
        <div id="wine-k7-webhook-test-result" style="margin-top: 10px;"></div>
        
        <script>
        jQuery(document).ready(function($) {
            $('#wine-k7-test-webhook').on('click', function() {
                var button = $(this);
                var resultDiv = $('#wine-k7-webhook-test-result');
                
                button.prop('disabled', true).text('Sending...');
                resultDiv.html('<p>Sending test webhook...</p>');
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'wine_k7_test_webhook',
                        nonce: '<?php echo wp_create_nonce( 'wine_k7_test_webhook' ); ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            resultDiv.html('<div class="notice notice-success"><p>' + response.data.message + '</p></div>');
                        } else {
                            resultDiv.html('<div class="notice notice-error"><p>' + response.data.message + '</p></div>');
                        }
                    },
                    error: function() {
                        resultDiv.html('<div class="notice notice-error"><p>Failed to send test webhook.</p></div>');
                    },
                    complete: function() {
                        button.prop('disabled', false).text('Send Test Webhook');
                    }
                });
            });
        });
        </script>
        
        <hr />
        
        <h2>Webhook Payload Format</h2>
        <p>Your webhook endpoint will receive a JSON payload with the following structure:</p>
        <pre style="background: #f5f5f5; padding: 15px; border: 1px solid #ddd; overflow-x: auto;">{
  "timestamp": "2024-01-15 14:30:00",
  "form_id": 1,
  "site_url": "https://your-site.com",
  "fields": {
    "Name": "John Doe",
    "Email": "john@example.com",
    "Telefon": "+49 123 456789",
    "Nachricht": "Your message here",
    "Interessiertes Paket": "Premium Package"
  },
  "metadata": {
    "user_agent": "Mozilla/5.0...",
    "ip_address": "192.168.1.1",
    "referrer": "https://google.com"
  }
}</pre>
        
        <h3>Headers</h3>
        <ul>
            <li><code>Content-Type: application/json</code></li>
            <li><code>X-Webhook-Secret: your-secret-key</code> (if configured)</li>
        </ul>
    </div>
    <?php
}

/**
 * AJAX Handler for Test Webhook
 */
function wine_k7_ajax_test_webhook() {
    // Verify nonce
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'wine_k7_test_webhook' ) ) {
        wp_send_json_error( array( 'message' => 'Security check failed.' ) );
    }
    
    // Check user capabilities
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( array( 'message' => 'Insufficient permissions.' ) );
    }
    
    // Check if webhook is enabled
    $enabled = get_option( 'wine_k7_webhook_enabled', false );
    if ( ! $enabled ) {
        wp_send_json_error( array( 'message' => 'Webhook is not enabled. Please enable it and save settings first.' ) );
    }
    
    // Get webhook URL
    $webhook_url = get_option( 'wine_k7_webhook_url', '' );
    if ( empty( $webhook_url ) ) {
        wp_send_json_error( array( 'message' => 'Webhook URL is not configured.' ) );
    }
    
    // Prepare test payload
    $payload = array(
        'timestamp' => current_time( 'mysql' ),
        'form_id' => 'test',
        'site_url' => get_site_url(),
        'test' => true,
        'fields' => array(
            'Name' => 'Test User',
            'Email' => 'test@example.com',
            'Telefon' => '+49 123 456789',
            'Nachricht' => 'This is a test message from Wine K7 webhook configuration.',
        ),
        'metadata' => array(
            'user_agent' => 'Wine K7 Webhook Test',
            'ip_address' => isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '',
        ),
    );
    
    // Prepare headers
    $headers = array(
        'Content-Type' => 'application/json',
    );
    
    // Add secret header if configured
    $secret = get_option( 'wine_k7_webhook_secret', '' );
    if ( ! empty( $secret ) ) {
        $headers['X-Webhook-Secret'] = $secret;
    }
    
    // Send webhook request
    $response = wp_remote_post( $webhook_url, array(
        'method'      => 'POST',
        'timeout'     => 15,
        'headers'     => $headers,
        'body'        => json_encode( $payload ),
        'data_format' => 'body',
    ) );
    
    // Check response
    if ( is_wp_error( $response ) ) {
        wp_send_json_error( array( 
            'message' => 'Webhook request failed: ' . $response->get_error_message() 
        ) );
    }
    
    $response_code = wp_remote_retrieve_response_code( $response );
    $response_body = wp_remote_retrieve_body( $response );
    
    if ( $response_code >= 200 && $response_code < 300 ) {
        wp_send_json_success( array( 
            'message' => 'Test webhook sent successfully! Response code: ' . $response_code 
        ) );
    } else {
        wp_send_json_error( array( 
            'message' => 'Webhook returned error code ' . $response_code . ': ' . $response_body 
        ) );
    }
}
add_action( 'wp_ajax_wine_k7_test_webhook', 'wine_k7_ajax_test_webhook' );

/**
 * Trigger Webhook after Divi Contact Form Submission
 * 
 * @param array $processed_fields_values Form field values
 * @param string $et_contact_error Contact form errors
 * @param int $contact_form_number Form number
 */
function wine_k7_trigger_contact_webhook( $processed_fields_values, $et_contact_error, $contact_form_number ) {
    // Only proceed if no errors
    if ( ! empty( $et_contact_error ) ) {
        return;
    }
    
    // Debug: Log die eingehenden Daten
    error_log( 'Wine K7 Webhook Debug - Processed Fields: ' . print_r( $processed_fields_values, true ) );
    error_log( 'Wine K7 Webhook Debug - Form Number: ' . print_r( $contact_form_number, true ) );
    
    // Check if webhook is enabled
    $webhook_enabled = get_option( 'wine_k7_webhook_enabled', false );
    if ( ! $webhook_enabled ) {
        error_log( 'Wine K7: Webhook is not enabled' );
        return;
    }
    
    // Get webhook URL from settings
    $webhook_url = get_option( 'wine_k7_webhook_url', '' );
    
    // Fallback to constant if settings not configured (backward compatibility)
    if ( empty( $webhook_url ) && defined( 'WK7_CONTACT_WEBHOOK_URL' ) ) {
        $webhook_url = WK7_CONTACT_WEBHOOK_URL;
    }
    
    // Check if webhook URL is configured
    if ( empty( $webhook_url ) ) {
        error_log( 'Wine K7: Webhook URL not configured' );
        return;
    }
    
    // Prepare webhook payload
    $payload = array(
        'timestamp' => current_time( 'mysql' ),
        'form_id' => $contact_form_number,
        'site_url' => get_site_url(),
        'fields' => array(),
        'raw_fields' => array() // Für Debugging / Fehlersuche
    );

    // Extract form fields - Divi 5 nutzt unterschiedliche Datenstrukturen
    if ( is_array( $processed_fields_values ) || $processed_fields_values instanceof Traversable ) {
        foreach ( $processed_fields_values as $field_key => $field ) {
            // Objekte in Arrays umwandeln
            if ( is_object( $field ) ) {
                $field = (array) $field;
            }

            // Wenn der Wert direkt eine Zeichenkette ist (z.B. ['name' => 'John'])
            if ( ! is_array( $field ) ) {
                $field = array(
                    'field_id'   => is_string( $field_key ) && ! empty( $field_key ) ? $field_key : 'field_' . $field_key,
                    'value'      => $field,
                    'field_label'=> is_string( $field_key ) ? $field_key : '',
                );
            }

            // Originale Daten sichern
            $payload['raw_fields'][] = $field;

            // Field ID ermitteln (reihenfolge wichtig)
            $field_id = '';
            $field_id_candidates = array(
                $field_key,
                isset( $field['field_id'] ) ? $field['field_id'] : null,
                isset( $field['original_id'] ) ? $field['original_id'] : null,
                isset( $field['id'] ) ? $field['id'] : null,
                isset( $field['input_id'] ) ? $field['input_id'] : null,
            );

            foreach ( $field_id_candidates as $candidate ) {
                if ( is_string( $candidate ) && $candidate !== '' ) {
                    $field_id = $candidate;
                    break;
                }
            }

            if ( $field_id === '' ) {
                $field_id = 'field_' . $field_key;
            }

            // Feldwert extrahieren
            $field_value = '';
            $value_candidates = array(
                isset( $field['value'] ) ? $field['value'] : null,
                isset( $field['field_value'] ) ? $field['field_value'] : null,
                isset( $field['original_value'] ) ? $field['original_value'] : null,
                isset( $field['current'] ) ? $field['current'] : null,
            );

            foreach ( $value_candidates as $candidate ) {
                if ( $candidate !== null && $candidate !== '' ) {
                    $field_value = $candidate;
                    break;
                }
            }

            // Checkboxen / Mehrfachfelder in String umwandeln
            if ( is_array( $field_value ) ) {
                $field_value = implode( ', ', array_map( 'sanitize_text_field', $field_value ) );
            }

            // Sanitizing nach Feldtyp
            $sanitized_value = $field_value;
            $field_id_lower = strtolower( $field_id );
            if ( strpos( $field_id_lower, 'message' ) !== false || strpos( $field_id_lower, 'nachricht' ) !== false ) {
                $sanitized_value = sanitize_textarea_field( $field_value );
            } elseif ( strpos( $field_id_lower, 'email' ) !== false ) {
                $sanitized_value = sanitize_email( $field_value );
            } elseif ( strpos( $field_id_lower, 'phone' ) !== false || strpos( $field_id_lower, 'telefon' ) !== false || strpos( $field_id_lower, 'tel' ) !== false ) {
                $sanitized_value = sanitize_text_field( $field_value );
            } else {
                $sanitized_value = sanitize_text_field( $field_value );
            }

            // Feldlabel bestimmen
            $field_label_candidates = array(
                isset( $field['field_label'] ) ? $field['field_label'] : null,
                isset( $field['field_title'] ) ? $field['field_title'] : null,
                isset( $field['label'] ) ? $field['label'] : null,
                isset( $field['title'] ) ? $field['title'] : null,
                $field_id,
            );

            $field_name = '';
            foreach ( $field_label_candidates as $candidate ) {
                if ( is_string( $candidate ) && $candidate !== '' ) {
                    $field_name = $candidate;
                    break;
                }
            }

            // Bekannte Felder übersetzen
            $field_name_lower = strtolower( $field_name );
            if ( strpos( $field_name_lower, 'name' ) !== false ) {
                $field_name = 'Name';
            } elseif ( strpos( $field_name_lower, 'email' ) !== false ) {
                $field_name = 'Email';
            } elseif ( strpos( $field_name_lower, 'phone' ) !== false || strpos( $field_name_lower, 'telefon' ) !== false || strpos( $field_name_lower, 'tel' ) !== false ) {
                $field_name = 'Telefon';
            } elseif ( strpos( $field_name_lower, 'message' ) !== false || strpos( $field_name_lower, 'nachricht' ) !== false ) {
                $field_name = 'Nachricht';
            } elseif ( strpos( $field_name_lower, 'package' ) !== false || strpos( $field_name_lower, 'paket' ) !== false ) {
                $field_name = 'Interessiertes Paket';
            } elseif ( strpos( $field_name_lower, 'subject' ) !== false || strpos( $field_name_lower, 'betreff' ) !== false ) {
                $field_name = 'Betreff';
            } else {
                $field_name = ucfirst( str_replace( array( '_', '-' ), ' ', $field_name ) );
            }

            // Nur befüllte Felder übernehmen
            if ( $sanitized_value !== '' ) {
                $payload['fields'][ $field_name ] = $sanitized_value;
            }
        }
    }
    
    // Add metadata
    $payload['metadata'] = array(
        'user_agent' => isset( $_SERVER['HTTP_USER_AGENT'] ) ? $_SERVER['HTTP_USER_AGENT'] : '',
        'ip_address' => isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '',
        'referrer' => isset( $_SERVER['HTTP_REFERER'] ) ? $_SERVER['HTTP_REFERER'] : '',
    );
    
    // Prepare headers
    $headers = array(
        'Content-Type' => 'application/json',
    );
    
    // Add secret header if configured
    $webhook_secret = get_option( 'wine_k7_webhook_secret', '' );
    if ( ! empty( $webhook_secret ) ) {
        $headers['x-make-apikey'] = $webhook_secret;
    }
    
    // Send webhook request
    $response = wp_remote_post( $webhook_url, array(
        'method'      => 'POST',
        'timeout'     => 15,
        'headers'     => $headers,
        'body'        => json_encode( $payload ),
        'data_format' => 'body',
    ) );
    
    $webhook_success = false;

    // Log response
    if ( is_wp_error( $response ) ) {
        error_log( 'Wine K7 Webhook Error: ' . $response->get_error_message() );
    } else {
        $response_code = wp_remote_retrieve_response_code( $response );
        $response_body = wp_remote_retrieve_body( $response );
        
        if ( $response_code >= 200 && $response_code < 300 ) {
            error_log( 'Wine K7 Webhook Success: ' . $response_code );
            $webhook_success = true;
            // Email-Versand wird von Make.com gesteuert
        } else {
            error_log( 'Wine K7 Webhook Failed: ' . $response_code . ' - ' . $response_body );
        }
    }

    if ( $webhook_success ) {
        global $wine_k7_force_mail_success;

        $wine_k7_force_mail_success = true;

        if ( ! has_filter( 'pre_wp_mail', 'wine_k7_force_divi_contact_form_success' ) ) {
            add_filter( 'pre_wp_mail', 'wine_k7_force_divi_contact_form_success', 10, 2 );
        }
    }
}
add_action( 'et_pb_contact_form_submit', 'wine_k7_trigger_contact_webhook', 10, 3 );

/**
 * Short-circuits wp_mail for Divi contact form submissions once the webhook succeeded.
 *
 * @param mixed $pre_wp_mail The short-circuit value for wp_mail, defaults to null.
 * @param array $atts        Mail arguments.
 *
 * @return mixed
 */
function wine_k7_force_divi_contact_form_success( $pre_wp_mail, $atts ) {
    global $wine_k7_force_mail_success;

    if ( empty( $wine_k7_force_mail_success ) ) {
        return $pre_wp_mail;
    }

    $wine_k7_force_mail_success = false;

    remove_filter( 'pre_wp_mail', __FUNCTION__, 10 );

    return true;
}
