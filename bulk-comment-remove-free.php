<?php
/**
 * Plugin Name: Bulk Comments Remove and Schedule Cleanup Free
 * Plugin URI: https://github.com/denand-team/bulk-wp-comments-remove
 * Description: A simple WordPress plugin to bulk delete comments, disable comments globally or by post type, export comments to CSV, and schedule automatic cleanup with cron.
 * Version: 1.1.0
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: bulk-comment-remove-free
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('BCR_PLUGIN_URL', plugin_dir_url(__FILE__));
define('BCR_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('BCR_VERSION', '1.1.0');

class BulkCommentRemoveFree {
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
        
        // Cron hooks
        add_action('bcr_cleanup_spam_comments', array($this, 'cron_cleanup_spam'));
        add_action('bcr_cleanup_trash_comments', array($this, 'cron_cleanup_trash'));
        add_action('bcr_cleanup_pending_comments', array($this, 'cron_cleanup_pending'));
        add_action('bcr_cleanup_old_comments', array($this, 'cron_cleanup_old_comments'));
    }
    
    public function init() {
        // Admin hooks
        if (is_admin()) {
            add_action('admin_menu', array($this, 'add_admin_menu'));
            add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
            add_action('wp_ajax_bcr_delete_comments', array($this, 'ajax_delete_comments_smart'));
            add_action('wp_ajax_bcr_get_comment_count', array($this, 'ajax_get_comment_count'));
            add_action('wp_ajax_bcr_export_comments', array($this, 'ajax_export_comments'));
            add_action('wp_ajax_bcr_disable_comments', array($this, 'ajax_disable_comments'));
            add_action('wp_ajax_bcr_save_cron_settings', array($this, 'ajax_save_cron_settings'));
            add_action('wp_ajax_bcr_test_cron', array($this, 'ajax_test_cron'));
        }
    }
    
    public function activate() {
        // Create options on activation
        add_option('bcr_comments_disabled', false);
        add_option('bcr_disabled_post_types', array());
        
        // Cron settings
        add_option('bcr_cron_settings', array(
            'spam_cleanup_enabled' => false,
            'spam_cleanup_frequency' => 'daily',
            'trash_cleanup_enabled' => false,
            'trash_cleanup_frequency' => 'weekly',
            'pending_cleanup_enabled' => false,
            'pending_cleanup_frequency' => 'weekly',
            'pending_cleanup_days' => 30,
            'old_comments_cleanup_enabled' => false,
            'old_comments_cleanup_frequency' => 'monthly',
            'old_comments_cleanup_days' => 365,
            'max_comments_per_run' => 1000,
            'email_notifications' => false,
            'notification_email' => get_option('admin_email')
        ));
        
        // Schedule initial cron events if enabled
        $this->setup_cron_schedules();
    }
    
    public function deactivate() {
        // Clear all scheduled cron events
        wp_clear_scheduled_hook('bcr_cleanup_spam_comments');
        wp_clear_scheduled_hook('bcr_cleanup_trash_comments');
        wp_clear_scheduled_hook('bcr_cleanup_pending_comments');
        wp_clear_scheduled_hook('bcr_cleanup_old_comments');
    }
    
    public function add_admin_menu() {
        add_menu_page(
            __('Bulk Comment Remove', 'bulk-comment-remove-free'), // Page title
            __('Comments Remove', 'bulk-comment-remove-free'), // Menu title
            'manage_options', // Capability
            'bulk-comment-remove', // Menu slug
            array($this, 'admin_page'), // Callback function
            'dashicons-trash', // Icon
            25 // Position (after Comments)
        );
        
        // Add submenu for cron settings
        add_submenu_page(
            'bulk-comment-remove',
            __('Scheduled Cleanup', 'bulk-comment-remove-free'),
            __('Scheduled Cleanup', 'bulk-comment-remove-free'),
            'manage_options',
            'bulk-comment-remove-cron',
            array($this, 'cron_settings_page')
        );
    }
    
    public function enqueue_admin_scripts($hook) {
        if (strpos($hook, 'bulk-comment-remove') === false) {
            return;
        }
        
        wp_enqueue_script('bcr-admin', BCR_PLUGIN_URL . 'assets/admin.js', array('jquery'), BCR_VERSION, true);
        wp_enqueue_style('bcr-admin', BCR_PLUGIN_URL . 'assets/admin.css', array(), BCR_VERSION);
        
        wp_localize_script('bcr-admin', 'bcr_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('bcr_nonce'),
            'messages' => array(
                'confirm_delete' => __('Are you sure you want to delete these comments? This action cannot be undone.', 'bulk-comment-remove-free'),
                'deleting' => __('Deleting comments...', 'bulk-comment-remove-free'),
                'deleted' => __('Comments deleted successfully!', 'bulk-comment-remove-free'),
                'error' => __('An error occurred. Please try again.', 'bulk-comment-remove-free'),
                'exporting' => __('Exporting comments...', 'bulk-comment-remove-free'),
                'exported' => __('Comments exported successfully!', 'bulk-comment-remove-free'),
                'settings_saved' => __('Settings saved successfully!', 'bulk-comment-remove-free')
            )
        ));
    }
    
    public function admin_page() {
        // Get comment counts
        $comment_counts = wp_count_comments();
        $approved = $comment_counts->approved;
        $pending = $comment_counts->moderated;
        $spam = $comment_counts->spam;
        $trash = $comment_counts->trash;
        // Calculate true total including trash comments
        $total = $approved + $pending + $spam + $trash;
        
        // Get current settings
        $comments_disabled = get_option('bcr_comments_disabled', false);
        $disabled_post_types = get_option('bcr_disabled_post_types', array());
        $post_types = get_post_types(array('public' => true), 'objects');
        
        include BCR_PLUGIN_PATH . 'templates/admin-page.php';
    }
    
    public function ajax_delete_comments() {
        check_ajax_referer('bcr_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Unauthorized access', 'bulk-comment-remove-free'));
        }

        $comment_type = isset($_POST['comment_type']) ? sanitize_text_field(wp_unslash($_POST['comment_type'])) : '';
        $deleted_count = 0;
        
        // Get batch size from cron settings or use default
        $cron_settings = get_option('bcr_cron_settings', array());
        $batch_size = isset($cron_settings['max_comments_per_run']) ? $cron_settings['max_comments_per_run'] : 1000;
        
        switch ($comment_type) {
            case 'approved':
                $comments = get_comments(array('status' => 'approve', 'number' => $batch_size));
                break;
            case 'pending':
                $comments = get_comments(array('status' => 'hold', 'number' => $batch_size));
                break;
            case 'spam':
                $comments = get_comments(array('status' => 'spam', 'number' => $batch_size));
                break;
            case 'trash':
                $comments = get_comments(array('status' => 'trash', 'number' => $batch_size));
                break;
            case 'all':
                // For "all" comments, get comments from ALL statuses including trash
                $comments = array();
                $statuses = array('approve', 'hold', 'spam', 'trash');
                $remaining = $batch_size;
                
                foreach ($statuses as $status) {
                    if ($remaining <= 0) break;
                    $status_comments = get_comments(array(
                        'status' => $status, 
                        'number' => $remaining
                    ));
                    $comments = array_merge($comments, $status_comments);
                    $remaining -= count($status_comments);
                }
                break;
            default:
                wp_die(esc_html__('Invalid comment type', 'bulk-comment-remove-free'));
        }
        
        foreach ($comments as $comment) {
            if (wp_delete_comment($comment->comment_ID, true)) {
                $deleted_count++;
            }
        }
        
        wp_send_json_success(array(
            'deleted_count' => $deleted_count,
            /* translators: %d: number of comments deleted */
            'message' => sprintf(esc_html__('%d comments deleted successfully!', 'bulk-comment-remove-free'), $deleted_count)
        ));
    }
    
    public function ajax_get_comment_count() {
        check_ajax_referer('bcr_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Unauthorized access', 'bulk-comment-remove-free'));
        }
        
        $comment_type = isset($_POST['comment_type']) ? sanitize_text_field(wp_unslash($_POST['comment_type'])) : '';
        
        // Get total count for the comment type
        switch ($comment_type) {
            case 'approved':
                $count = wp_count_comments()->approved;
                break;
            case 'pending':
                $count = wp_count_comments()->moderated;
                break;
            case 'spam':
                $count = wp_count_comments()->spam;
                break;
            case 'trash':
                $count = wp_count_comments()->trash;
                break;
            case 'all':
                // For "all", we need to include everything including trash
                $stats = wp_count_comments();
                $count = $stats->approved + $stats->moderated + $stats->spam + $stats->trash;
                break;
            default:
                wp_die(esc_html__('Invalid comment type', 'bulk-comment-remove-free'));
        }
        
        $cron_settings = get_option('bcr_cron_settings', array());
        $batch_size = isset($cron_settings['max_comments_per_run']) ? $cron_settings['max_comments_per_run'] : 1000;
        
        wp_send_json_success(array(
            'total_count' => $count,
            'batch_size' => $batch_size,
            'needs_batching' => $count > $batch_size,
            'estimated_batches' => $count > $batch_size ? ceil($count / $batch_size) : 1
        ));
    }
    
    public function ajax_delete_comments_smart() {
        check_ajax_referer('bcr_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Unauthorized access', 'bulk-comment-remove-free'));
        }
        
        $comment_type = isset($_POST['comment_type']) ? sanitize_text_field(wp_unslash($_POST['comment_type'])) : '';
        $current_batch = isset($_POST['current_batch']) ? (int) $_POST['current_batch'] : 1;
        $total_batches = isset($_POST['total_batches']) ? (int) $_POST['total_batches'] : 1;
        
        // Get batch size from cron settings or use default
        $cron_settings = get_option('bcr_cron_settings', array());
        $batch_size = isset($cron_settings['max_comments_per_run']) ? $cron_settings['max_comments_per_run'] : 1000;
        
        // Get comments for this batch
        switch ($comment_type) {
            case 'approved':
                $comments = get_comments(array('status' => 'approve', 'number' => $batch_size));
                break;
            case 'pending':
                $comments = get_comments(array('status' => 'hold', 'number' => $batch_size));
                break;
            case 'spam':
                $comments = get_comments(array('status' => 'spam', 'number' => $batch_size));
                break;
            case 'trash':
                $comments = get_comments(array('status' => 'trash', 'number' => $batch_size));
                break;
            case 'all':
                // For "all" comments, get comments from ALL statuses including trash
                // We'll get them in order: approved, pending, spam, then trash
                $comments = array();
                $statuses = array('approve', 'hold', 'spam', 'trash');
                $remaining = $batch_size;
                
                foreach ($statuses as $status) {
                    if ($remaining <= 0) break;
                    $status_comments = get_comments(array(
                        'status' => $status, 
                        'number' => $remaining
                    ));
                    $comments = array_merge($comments, $status_comments);
                    $remaining -= count($status_comments);
                }
                break;
            default:
                wp_die(esc_html__('Invalid comment type', 'bulk-comment-remove-free'));
        }
        
        $deleted_count = 0;
        foreach ($comments as $comment) {
            // Always force delete to permanently remove comments (bypass trash)
            if (wp_delete_comment($comment->comment_ID, true)) {
                $deleted_count++;
            }
        }
        
        // Check if there are more comments to process
        $remaining_comments = count($comments) === $batch_size;
        
        wp_send_json_success(array(
            'deleted_count' => $deleted_count,
            'current_batch' => $current_batch,
            'total_batches' => $total_batches,
            'has_more' => $remaining_comments,
            'progress_percent' => $total_batches > 1 ? round(($current_batch / $total_batches) * 100) : 100,
            'message' => $total_batches > 1 ? 
                /* translators: 1: current batch number, 2: total number of batches, 3: number of comments deleted */
                sprintf(esc_html__('Batch %1$d of %2$d: %3$d comments deleted', 'bulk-comment-remove-free'), $current_batch, $total_batches, $deleted_count) :
                /* translators: %d: number of comments deleted */
                sprintf(esc_html__('%d comments deleted successfully!', 'bulk-comment-remove-free'), $deleted_count)
        ));
    }
    
    public function ajax_delete_all_comments() {
        check_ajax_referer('bcr_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Unauthorized access', 'bulk-comment-remove-free'));
        }
        
        $comment_type = isset($_POST['comment_type']) ? sanitize_text_field(wp_unslash($_POST['comment_type'])) : '';
        $total_deleted = 0;
        $batch_count = 0;
        $max_batches = 50; // Prevent infinite loops
        
        // Get batch size from cron settings or use default
        $cron_settings = get_option('bcr_cron_settings', array());
        $batch_size = isset($cron_settings['max_comments_per_run']) ? $cron_settings['max_comments_per_run'] : 1000;
        
        do {
            $batch_count++;
            
            // Get comments for this batch
            switch ($comment_type) {
                case 'approved':
                    $comments = get_comments(array('status' => 'approve', 'number' => $batch_size));
                    break;
                case 'pending':
                    $comments = get_comments(array('status' => 'hold', 'number' => $batch_size));
                    break;
                case 'spam':
                    $comments = get_comments(array('status' => 'spam', 'number' => $batch_size));
                    break;
                case 'trash':
                    $comments = get_comments(array('status' => 'trash', 'number' => $batch_size));
                    break;
                case 'all':
                    $comments = get_comments(array('status' => 'all', 'number' => $batch_size));
                    break;
                default:
                    wp_die(esc_html__('Invalid comment type', 'bulk-comment-remove-free'));
            }
            
            $batch_deleted = 0;
            foreach ($comments as $comment) {
                if (wp_delete_comment($comment->comment_ID, true)) {
                    $batch_deleted++;
                    $total_deleted++;
                }
            }
            
            // Break if no comments were deleted in this batch or we hit max batches
            if ($batch_deleted === 0 || $batch_count >= $max_batches) {
                break;
            }
            
            // Small delay to prevent server overload
            if ($batch_count > 1) {
                usleep(100000); // 0.1 second pause
            }
            
        } while (count($comments) === $batch_size);
        
        wp_send_json_success(array(
            'deleted_count' => $total_deleted,
            'batch_count' => $batch_count,
            /* translators: 1: number of comments deleted, 2: number of batches processed */
            'message' => sprintf(__('%1$d comments deleted successfully in %2$d batches!', 'bulk-comment-remove-free'), $total_deleted, $batch_count)
        ));
    }



    public function ajax_export_comments() {
        check_ajax_referer('bcr_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Unauthorized access', 'bulk-comment-remove-free'));
        }
        
        $comment_type = isset($_POST['comment_type']) ? sanitize_text_field(wp_unslash($_POST['comment_type'])) : '';


        $batch_size = 1000;
        switch ($comment_type) {
            case 'approved':
                $comments = array();
                $offset = 0;
                do {
                    $status_comments = get_comments(array('status' => 'approve', 'number' => $batch_size, 'offset' => $offset));
                    $comments = array_merge($comments, $status_comments);
                    $offset += count($status_comments);
                } while (count($status_comments) === $batch_size);
                break;
            case 'pending':
                $comments = array();
                $offset = 0;
                do {
                    $status_comments = get_comments(array('status' => 'hold', 'number' => $batch_size, 'offset' => $offset));
                    $comments = array_merge($comments, $status_comments);
                    $offset += count($status_comments);
                } while (count($status_comments) === $batch_size);
                break;
            case 'spam':
                $comments = array();
                $offset = 0;
                do {
                    $status_comments = get_comments(array('status' => 'spam', 'number' => $batch_size, 'offset' => $offset));
                    $comments = array_merge($comments, $status_comments);
                    $offset += count($status_comments);
                } while (count($status_comments) === $batch_size);
                break;
            case 'trash':
                $comments = array();
                $offset = 0;
                do {
                    $status_comments = get_comments(array('status' => 'trash', 'number' => $batch_size, 'offset' => $offset));
                    $comments = array_merge($comments, $status_comments);
                    $offset += count($status_comments);
                } while (count($status_comments) === $batch_size);
                break;
            case 'all':
                $comments = array();
                $statuses = array('approve', 'hold', 'spam', 'trash');
                foreach ($statuses as $status) {
                    $offset = 0;
                    do {
                        $status_comments = get_comments(array('status' => $status, 'number' => $batch_size, 'offset' => $offset));
                        $comments = array_merge($comments, $status_comments);
                        $offset += count($status_comments);
                    } while (count($status_comments) === $batch_size);
                }
                break;
            default:
                wp_die(esc_html__('Invalid comment type', 'bulk-comment-remove-free'));
        }

        $filename = 'comments-export-' . gmdate('Y-m-d-H-i-s') . '.csv';
        $upload_dir = wp_upload_dir();
        $file_path = $upload_dir['path'] . '/' . $filename;
        $file_url = $upload_dir['url'] . '/' . $filename;

        // Initialize WP_Filesystem
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        WP_Filesystem();
        global $wp_filesystem;

        if (!$wp_filesystem) {
            wp_send_json_error(array('message' => __('Could not initialize filesystem', 'bulk-comment-remove-free')));
            return;
        }

        // Prepare CSV data
        $csv_data = '';

        // Add CSV headers
        $headers = array(
            'ID',
            'Post ID',
            'Author',
            'Author Email',
            'Author URL',
            'Author IP',
            'Date',
            'Content',
            'Status',
            'User Agent'
        );
        $csv_data .= implode(',', array_map('_bcr_escape_csv', $headers)) . "\n";


        // Add comment data
        foreach ($comments as $comment) {
            $row = array(
                $comment->comment_ID,
                $comment->comment_post_ID,
                $comment->comment_author,
                $comment->comment_author_email,
                $comment->comment_author_url,
                $comment->comment_author_IP,
                $comment->comment_date,
                $comment->comment_content,
                $comment->comment_approved,
                $comment->comment_agent
            );
            $csv_data .= implode(',', array_map('_bcr_escape_csv', $row)) . "\n";
        }




        // Write the file using WP_Filesystem
        if (!$wp_filesystem->put_contents($file_path, $csv_data)) {
            wp_send_json_error(array('message' => __('Could not write export file', 'bulk-comment-remove-free')));
            return;
        }
        
        wp_send_json_success(array(
            'file_url' => $file_url,
            'filename' => $filename,
            'count' => count($comments),
            /* translators: %d: number of comments exported */
            'message' => sprintf(esc_html__('%d comments exported successfully!', 'bulk-comment-remove-free'), count($comments))
        ));
    }
    
    public function ajax_disable_comments() {
        check_ajax_referer('bcr_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Unauthorized access', 'bulk-comment-remove-free'));
        }
        
        $action = isset($_POST['disable_action']) ? sanitize_text_field(wp_unslash($_POST['disable_action'])) : '';
        $post_type = isset($_POST['post_type']) ? sanitize_text_field(wp_unslash($_POST['post_type'])) : '';
        
        if ($action === 'global') {
            $current_setting = get_option('bcr_comments_disabled', false);
            update_option('bcr_comments_disabled', !$current_setting);
            
            if (!$current_setting) {
                // Disable comments globally
                add_filter('comments_open', '__return_false', 20, 2);
                add_filter('pings_open', '__return_false', 20, 2);
            } else {
                // Enable comments globally
                remove_filter('comments_open', '__return_false', 20);
                remove_filter('pings_open', '__return_false', 20);
            }
            
            $message = !$current_setting ? 
                __('Comments disabled globally', 'bulk-comment-remove-free') : 
                __('Comments enabled globally', 'bulk-comment-remove-free');
                
        } else if ($action === 'post_type' && $post_type) {
            $disabled_post_types = get_option('bcr_disabled_post_types', array());
            
            if (in_array($post_type, $disabled_post_types)) {
                $disabled_post_types = array_diff($disabled_post_types, array($post_type));
                /* translators: %s: post type name */
                $message = sprintf(__('Comments enabled for %s', 'bulk-comment-remove-free'), $post_type);
            } else {
                $disabled_post_types[] = $post_type;
                /* translators: %s: post type name */
                $message = sprintf(__('Comments disabled for %s', 'bulk-comment-remove-free'), $post_type);
            }
            
            update_option('bcr_disabled_post_types', $disabled_post_types);
        }
        
        wp_send_json_success(array(
            'message' => $message
        ));
    }
    
    public function cron_settings_page() {
        $cron_settings = get_option('bcr_cron_settings', array());
        $next_runs = $this->get_next_cron_runs();
        
        include BCR_PLUGIN_PATH . 'templates/cron-settings.php';
    }
    
    public function ajax_save_cron_settings() {
        check_ajax_referer('bcr_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Unauthorized access', 'bulk-comment-remove-free'));
        }

        $settings = array(
            'spam_cleanup_enabled' => isset($_POST['spam_cleanup_enabled']),
            'spam_cleanup_frequency' => isset($_POST['spam_cleanup_frequency']) ? sanitize_text_field(wp_unslash($_POST['spam_cleanup_frequency'])) : 'daily',
            'trash_cleanup_enabled' => isset($_POST['trash_cleanup_enabled']),
            'trash_cleanup_frequency' => isset($_POST['trash_cleanup_frequency']) ? sanitize_text_field(wp_unslash($_POST['trash_cleanup_frequency'])) : 'weekly',
            'pending_cleanup_enabled' => isset($_POST['pending_cleanup_enabled']),
            'pending_cleanup_frequency' => isset($_POST['pending_cleanup_frequency']) ? sanitize_text_field(wp_unslash($_POST['pending_cleanup_frequency'])) : 'weekly',
            'pending_cleanup_days' => isset($_POST['pending_cleanup_days']) ? absint(wp_unslash($_POST['pending_cleanup_days'])) : 30,
            'old_comments_cleanup_enabled' => isset($_POST['old_comments_cleanup_enabled']),
            'old_comments_cleanup_frequency' => isset($_POST['old_comments_cleanup_frequency']) ? sanitize_text_field(wp_unslash($_POST['old_comments_cleanup_frequency'])) : 'monthly',
            'old_comments_cleanup_days' => isset($_POST['old_comments_cleanup_days']) ? absint(wp_unslash($_POST['old_comments_cleanup_days'])) : 365,
            'max_comments_per_run' => isset($_POST['max_comments_per_run']) ? absint(wp_unslash($_POST['max_comments_per_run'])) : 1000,
            'email_notifications' => isset($_POST['email_notifications']),
            'notification_email' => isset($_POST['notification_email']) ? sanitize_email(wp_unslash($_POST['notification_email'])) : get_option('admin_email')
        );
        
        update_option('bcr_cron_settings', $settings);
        
        // Clear existing schedules and setup new ones
        wp_clear_scheduled_hook('bcr_cleanup_spam_comments');
        wp_clear_scheduled_hook('bcr_cleanup_trash_comments');
        wp_clear_scheduled_hook('bcr_cleanup_pending_comments');
        wp_clear_scheduled_hook('bcr_cleanup_old_comments');
        
        $this->setup_cron_schedules();
        
        wp_send_json_success(array(
            'message' => esc_html__('Cron settings saved successfully!', 'bulk-comment-remove-free')
        ));
    }
    
    public function ajax_test_cron() {
        check_ajax_referer('bcr_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Unauthorized access', 'bulk-comment-remove-free'));
        }
        
        $cron_action = isset($_POST['cron_action']) ? sanitize_text_field(wp_unslash($_POST['cron_action'])) : '';
        
        switch ($cron_action) {
            case 'bcr_cleanup_spam_comments':
                $this->cron_cleanup_spam();
                break;
            case 'bcr_cleanup_trash_comments':
                $this->cron_cleanup_trash();
                break;
            case 'bcr_cleanup_pending_comments':
                $this->cron_cleanup_pending();
                break;
            case 'bcr_cleanup_old_comments':
                $this->cron_cleanup_old_comments();
                break;
            default:
                wp_send_json_error(esc_html__('Invalid cron action', 'bulk-comment-remove-free'));
        }
        
        wp_send_json_success(array(
            'message' => esc_html__('Cron job executed successfully!', 'bulk-comment-remove-free')
        ));
    }
    
    private function setup_cron_schedules() {
        $settings = get_option('bcr_cron_settings', array());
        
        // Schedule spam cleanup
        if (!empty($settings['spam_cleanup_enabled'])) {
            if (!wp_next_scheduled('bcr_cleanup_spam_comments')) {
                wp_schedule_event(time(), $settings['spam_cleanup_frequency'], 'bcr_cleanup_spam_comments');
            }
        }
        
        // Schedule trash cleanup
        if (!empty($settings['trash_cleanup_enabled'])) {
            if (!wp_next_scheduled('bcr_cleanup_trash_comments')) {
                wp_schedule_event(time(), $settings['trash_cleanup_frequency'], 'bcr_cleanup_trash_comments');
            }
        }
        
        // Schedule pending cleanup
        if (!empty($settings['pending_cleanup_enabled'])) {
            if (!wp_next_scheduled('bcr_cleanup_pending_comments')) {
                wp_schedule_event(time(), $settings['pending_cleanup_frequency'], 'bcr_cleanup_pending_comments');
            }
        }
        
        // Schedule old comments cleanup
        if (!empty($settings['old_comments_cleanup_enabled'])) {
            if (!wp_next_scheduled('bcr_cleanup_old_comments')) {
                wp_schedule_event(time(), $settings['old_comments_cleanup_frequency'], 'bcr_cleanup_old_comments');
            }
        }
    }
    
    public function cron_cleanup_spam() {
        $this->cleanup_comments_by_type('spam', 'Spam Comments Cleanup');
    }
    
    public function cron_cleanup_trash() {
        $this->cleanup_comments_by_type('trash', 'Trash Comments Cleanup');
    }
    
    public function cron_cleanup_pending() {
        $settings = get_option('bcr_cron_settings', array());
        $days = isset($settings['pending_cleanup_days']) ? $settings['pending_cleanup_days'] : 30;
        
        $this->cleanup_old_comments_by_type('hold', $days, 'Old Pending Comments Cleanup');
    }
    
    public function cron_cleanup_old_comments() {
        $settings = get_option('bcr_cron_settings', array());
        $days = isset($settings['old_comments_cleanup_days']) ? $settings['old_comments_cleanup_days'] : 365;
        
        $this->cleanup_old_comments_by_type('approve', $days, 'Old Approved Comments Cleanup');
    }
    
    private function cleanup_comments_by_type($status, $log_title) {
        $settings = get_option('bcr_cron_settings', array());
        $max_comments = isset($settings['max_comments_per_run']) ? $settings['max_comments_per_run'] : 1000;
        
        $comments = get_comments(array(
            'status' => $status,
            'number' => $max_comments
        ));
        
        $deleted_count = 0;
        foreach ($comments as $comment) {
            if (wp_delete_comment($comment->comment_ID, true)) {
                $deleted_count++;
            }
        }
        
        $this->log_cleanup_activity($log_title, $deleted_count, $status);
        
        if (!empty($settings['email_notifications']) && $deleted_count > 0) {
            $this->send_cleanup_notification($log_title, $deleted_count);
        }
        
        return $deleted_count;
    }
    
    private function cleanup_old_comments_by_type($status, $days, $log_title) {
        $settings = get_option('bcr_cron_settings', array());
        $max_comments = isset($settings['max_comments_per_run']) ? $settings['max_comments_per_run'] : 1000;
        
        $date_query = array(
            'before' => gmdate('Y-m-d', strtotime("-{$days} days"))
        );
        
        $comments = get_comments(array(
            'status' => $status,
            'number' => $max_comments,
            'date_query' => $date_query
        ));
        
        $deleted_count = 0;
        foreach ($comments as $comment) {
            if (wp_delete_comment($comment->comment_ID, true)) {
                $deleted_count++;
            }
        }
        
        $this->log_cleanup_activity($log_title, $deleted_count, $status, $days);
        
        if (!empty($settings['email_notifications']) && $deleted_count > 0) {
            $this->send_cleanup_notification($log_title, $deleted_count, $days);
        }
        
        return $deleted_count;
    }
    
    private function log_cleanup_activity($title, $count, $status, $days = null) {
        $log_entry = array(
            'timestamp' => current_time('mysql'),
            'title' => $title,
            'deleted_count' => $count,
            'status' => $status,
            'days' => $days
        );
        
        $cleanup_log = get_option('bcr_cleanup_log', array());
        array_unshift($cleanup_log, $log_entry);
        
        // Keep only last 50 entries
        $cleanup_log = array_slice($cleanup_log, 0, 50);
        
        update_option('bcr_cleanup_log', $cleanup_log);
    }
    
    private function send_cleanup_notification($title, $count, $days = null) {
        $settings = get_option('bcr_cron_settings', array());
        $email = $settings['notification_email'];
        
        if (!$email) {
            return;
        }
        
        /* translators: %s: site name */
        $subject = sprintf(__('[%s] Comment Cleanup Report', 'bulk-comment-remove-free'), get_bloginfo('name'));
        
        $message = sprintf(__("Hello,\n\nThe scheduled comment cleanup has been completed:\n\n", 'bulk-comment-remove-free'));
        /* translators: %s: cleanup task title */
        $message .= sprintf(__("Task: %s\n", 'bulk-comment-remove-free'), $title);
        /* translators: %d: number of comments deleted */
        $message .= sprintf(__("Comments deleted: %d\n", 'bulk-comment-remove-free'), $count);
        
        if ($days) {
            /* translators: %d: number of days */
            $message .= sprintf(__("Comments older than: %d days\n", 'bulk-comment-remove-free'), $days);
        }
        
        /* translators: %s: current date and time */
        $message .= sprintf(__("Date: %s\n", 'bulk-comment-remove-free'), current_time('mysql'));
        /* translators: %s: site URL */
        $message .= sprintf(__("Site: %s\n\n", 'bulk-comment-remove-free'), get_bloginfo('url'));
        $message .= __("Best regards,\nBulk Comment Remove Plugin", 'bulk-comment-remove-free');
        
        wp_mail($email, $subject, $message);
    }
    
    private function get_next_cron_runs() {
        return array(
            'spam' => wp_next_scheduled('bcr_cleanup_spam_comments'),
            'trash' => wp_next_scheduled('bcr_cleanup_trash_comments'),
            'pending' => wp_next_scheduled('bcr_cleanup_pending_comments'),
            'old_comments' => wp_next_scheduled('bcr_cleanup_old_comments')
        );
    }
    
    public function get_cleanup_log() {
        return get_option('bcr_cleanup_log', array());
    }
}

/**
 * Helper function to escape CSV fields
 * 
 * @param string $field The field to escape
 * @return string The escaped field
 */
function _bcr_escape_csv($field) {
    // Convert to string and handle null values
    $field = (string) $field;
    
    // If field contains comma, quote, or newline, wrap in quotes and escape internal quotes
    if (strpos($field, ',') !== false || strpos($field, '"') !== false || strpos($field, "\n") !== false || strpos($field, "\r") !== false) {
        $field = '"' . str_replace('"', '""', $field) . '"';
    }
    
    return $field;
}

// Initialize the plugin
new BulkCommentRemoveFree();

// Apply comment disabling filters
add_action('init', function() {
    $comments_disabled = get_option('bcr_comments_disabled', false);
    $disabled_post_types = get_option('bcr_disabled_post_types', array());
    
    if ($comments_disabled) {
        add_filter('comments_open', '__return_false', 20, 2);
        add_filter('pings_open', '__return_false', 20, 2);
    }
    
    if (!empty($disabled_post_types)) {
        add_filter('comments_open', function($open, $post_id) use ($disabled_post_types) {
            $post_type = get_post_type($post_id);
            if (in_array($post_type, $disabled_post_types)) {
                return false;
            }
            return $open;
        }, 20, 2);
    }
});
