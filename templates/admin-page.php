<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1><?php _e('Bulk Comment Remove', 'bulk-comment-remove-free'); ?></h1>
    
    <div class="bcr-container">
        <!-- Comment Statistics -->
        <div class="bcr-card">
            <h2><?php _e('Comment Statistics', 'bulk-comment-remove-free'); ?></h2>
            <div class="bcr-stats">
                <div class="bcr-stat-item">
                    <span class="bcr-stat-number"><?php echo number_format($approved); ?></span>
                    <span class="bcr-stat-label"><?php _e('Approved', 'bulk-comment-remove-free'); ?></span>
                </div>
                <div class="bcr-stat-item">
                    <span class="bcr-stat-number"><?php echo number_format($pending); ?></span>
                    <span class="bcr-stat-label"><?php _e('Pending', 'bulk-comment-remove-free'); ?></span>
                </div>
                <div class="bcr-stat-item">
                    <span class="bcr-stat-number"><?php echo number_format($spam); ?></span>
                    <span class="bcr-stat-label"><?php _e('Spam', 'bulk-comment-remove-free'); ?></span>
                </div>
                <div class="bcr-stat-item">
                    <span class="bcr-stat-number"><?php echo number_format($trash); ?></span>
                    <span class="bcr-stat-label"><?php _e('Trash', 'bulk-comment-remove-free'); ?></span>
                </div>
                <div class="bcr-stat-item bcr-stat-total">
                    <span class="bcr-stat-number"><?php echo number_format($total); ?></span>
                    <span class="bcr-stat-label"><?php _e('Total', 'bulk-comment-remove-free'); ?></span>
                </div>
            </div>
        </div>

        <!-- Bulk Delete Comments -->
        <div class="bcr-card">
            <h2><?php _e('Bulk Delete Comments', 'bulk-comment-remove-free'); ?></h2>
            <?php 
            $cron_settings = get_option('bcr_cron_settings', array());
            $batch_size = isset($cron_settings['max_comments_per_run']) ? $cron_settings['max_comments_per_run'] : 1000;
            ?>
            <p><?php printf(__('Select comment type to delete. The system automatically handles batching for large deletions (over %s comments). You can export comments to CSV before deleting them.', 'bulk-comment-remove-free'), number_format($batch_size)); ?></p>
            
            <div class="bcr-actions">
                <div class="bcr-action-group">
                    <label for="comment-type-select"><?php _e('Select Comment Type:', 'bulk-comment-remove-free'); ?></label>
                    <select id="comment-type-select" class="bcr-select">
                        <option value="spam"><?php _e('Spam Comments', 'bulk-comment-remove-free'); ?> (<?php echo number_format($spam); ?>)</option>
                        <option value="trash"><?php _e('Trash Comments', 'bulk-comment-remove-free'); ?> (<?php echo number_format($trash); ?>)</option>
                        <option value="pending"><?php _e('Pending Comments', 'bulk-comment-remove-free'); ?> (<?php echo number_format($pending); ?>)</option>
                        <option value="approved"><?php _e('Approved Comments', 'bulk-comment-remove-free'); ?> (<?php echo number_format($approved); ?>)</option>
                        <option value="all"><?php _e('All Comments', 'bulk-comment-remove-free'); ?> (<?php echo number_format($total); ?>)</option>
                    </select>
                </div>
                
                <div class="bcr-button-group">
                    <button type="button" id="export-comments" class="button button-secondary">
                        <span class="dashicons dashicons-download"></span>
                        <?php _e('Export to CSV', 'bulk-comment-remove-free'); ?>
                    </button>
                    <button type="button" id="delete-comments" class="button button-primary bcr-delete-btn">
                        <span class="dashicons dashicons-trash"></span>
                        <?php _e('Delete Comments', 'bulk-comment-remove-free'); ?>
                    </button>
                </div>
            </div>
            
            <div id="bcr-progress" class="bcr-progress" style="display: none;">
                <div class="bcr-progress-bar">
                    <div class="bcr-progress-fill"></div>
                </div>
                <div class="bcr-progress-text"></div>
            </div>
            
            <div id="bcr-result" class="bcr-result" style="display: none;"></div>
        </div>

        <!-- Disable Comments -->
        <div class="bcr-card">
            <h2><?php _e('Comment Settings', 'bulk-comment-remove-free'); ?></h2>
            <p><?php _e('Disable comments globally or for specific post types.', 'bulk-comment-remove-free'); ?></p>
            
            <div class="bcr-comment-settings">
                <div class="bcr-setting-item">
                    <h3><?php _e('Global Comment Settings', 'bulk-comment-remove-free'); ?></h3>
                    <label class="bcr-toggle">
                        <input type="checkbox" id="disable-comments-global" <?php checked($comments_disabled, true); ?>>
                        <span class="bcr-toggle-slider"></span>
                        <span class="bcr-toggle-label">
                            <?php _e('Disable comments globally on the entire website', 'bulk-comment-remove-free'); ?>
                        </span>
                    </label>
                </div>
                
                <div class="bcr-setting-item">
                    <h3><?php _e('Post Type Settings', 'bulk-comment-remove-free'); ?></h3>
                    <p><?php _e('Disable comments for specific post types:', 'bulk-comment-remove-free'); ?></p>
                    
                    <?php foreach ($post_types as $post_type): ?>
                        <label class="bcr-toggle">
                            <input type="checkbox" 
                                   class="disable-comments-post-type" 
                                   data-post-type="<?php echo esc_attr($post_type->name); ?>"
                                   <?php checked(in_array($post_type->name, $disabled_post_types), true); ?>>
                            <span class="bcr-toggle-slider"></span>
                            <span class="bcr-toggle-label">
                                <?php echo esc_html($post_type->label); ?> (<?php echo esc_html($post_type->name); ?>)
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bcr-card">
            <h2><?php _e('Quick Actions', 'bulk-comment-remove-free'); ?></h2>
            <div class="bcr-quick-actions">
                <button type="button" id="quick-delete-spam" class="button button-secondary" <?php echo $spam == 0 ? 'disabled' : ''; ?>>
                    <span class="dashicons dashicons-trash"></span>
                    <?php printf(__('Delete All Spam (%d)', 'bulk-comment-remove-free'), $spam); ?>
                </button>
                
                <button type="button" id="quick-delete-trash" class="button button-secondary" <?php echo $trash == 0 ? 'disabled' : ''; ?>>
                    <span class="dashicons dashicons-trash"></span>
                    <?php printf(__('Delete All Trash (%d)', 'bulk-comment-remove-free'), $trash); ?>
                </button>
                
                <button type="button" id="quick-export-all" class="button button-secondary" <?php echo $total == 0 ? 'disabled' : ''; ?>>
                    <span class="dashicons dashicons-download"></span>
                    <?php printf(__('Export All Comments (%d)', 'bulk-comment-remove-free'), $total); ?>
                </button>
            </div>
        </div>

        <!-- Help & Information -->
        <div class="bcr-card">
            <h2><?php _e('Help & Information', 'bulk-comment-remove-free'); ?></h2>
            <div class="bcr-help">
                <h4><?php _e('Features:', 'bulk-comment-remove-free'); ?></h4>
                <ul>
                    <li><?php _e('Delete comments by type (Approved, Pending, Spam, Trash, or All)', 'bulk-comment-remove-free'); ?></li>
                    <li><?php _e('Smart batching - automatically handles large deletions with progress tracking', 'bulk-comment-remove-free'); ?></li>
                    <li><?php _e('Export comments to CSV before deletion', 'bulk-comment-remove-free'); ?></li>
                    <li><?php _e('Disable comments globally or by post type', 'bulk-comment-remove-free'); ?></li>
                    <li><?php _e('Quick actions for common tasks', 'bulk-comment-remove-free'); ?></li>
                </ul>
                
                <h4><?php _e('Important Notes:', 'bulk-comment-remove-free'); ?></h4>
                <ul>
                    <li><?php _e('Deleted comments cannot be recovered. Always export first if you need a backup.', 'bulk-comment-remove-free'); ?></li>
                    <li><?php printf(__('Large deletions are processed in batches of %s comments at a time. You can adjust this in Scheduled Cleanup settings.', 'bulk-comment-remove-free'), number_format($batch_size)); ?></li>
                    <li><?php _e('Disabling comments will not delete existing comments, only prevent new ones.', 'bulk-comment-remove-free'); ?></li>
                    <li><?php _e('The system automatically detects large deletions and shows batch progress.', 'bulk-comment-remove-free'); ?></li>
                    <li><?php _e('For scheduled maintenance, use the Scheduled Cleanup feature.', 'bulk-comment-remove-free'); ?></li>
                </ul>
            </div>
        </div>
    </div>
</div>
