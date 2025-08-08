<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$cleanup_log = $this->get_cleanup_log();
?>

<div class="wrap">
    <h1><?php _e('Scheduled Comment Cleanup', 'bulk-comment-remove-free'); ?></h1>
    
    <div class="bcr-container">
        <!-- Cron Settings -->
        <div class="bcr-card">
            <h2><?php _e('Cleanup Schedules', 'bulk-comment-remove-free'); ?></h2>
            <p><?php _e('Configure automatic cleanup of comments based on type and age.', 'bulk-comment-remove-free'); ?></p>
            
            <form id="cron-settings-form" method="post">
                <?php wp_nonce_field('bcr_nonce', 'nonce'); ?>
                
                <!-- Spam Cleanup -->
                <div class="bcr-cron-setting">
                    <h3><?php _e('Spam Comments', 'bulk-comment-remove-free'); ?></h3>
                    <label class="bcr-toggle">
                        <input type="checkbox" name="spam_cleanup_enabled" <?php checked($cron_settings['spam_cleanup_enabled'] ?? false, true); ?>>
                        <span class="bcr-toggle-slider"></span>
                        <span class="bcr-toggle-label"><?php _e('Enable automatic spam cleanup', 'bulk-comment-remove-free'); ?></span>
                    </label>
                    
                    <div class="bcr-frequency-setting">
                        <label for="spam_cleanup_frequency"><?php _e('Frequency:', 'bulk-comment-remove-free'); ?></label>
                        <select name="spam_cleanup_frequency" id="spam_cleanup_frequency">
                            <option value="hourly" <?php selected($cron_settings['spam_cleanup_frequency'] ?? 'daily', 'hourly'); ?>><?php _e('Hourly', 'bulk-comment-remove-free'); ?></option>
                            <option value="daily" <?php selected($cron_settings['spam_cleanup_frequency'] ?? 'daily', 'daily'); ?>><?php _e('Daily', 'bulk-comment-remove-free'); ?></option>
                            <option value="weekly" <?php selected($cron_settings['spam_cleanup_frequency'] ?? 'daily', 'weekly'); ?>><?php _e('Weekly', 'bulk-comment-remove-free'); ?></option>
                        </select>
                        <?php if ($next_runs['spam']): ?>
                            <span class="bcr-next-run"><?php printf(__('Next run: %s', 'bulk-comment-remove-free'), date('Y-m-d H:i:s', $next_runs['spam'])); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Trash Cleanup -->
                <div class="bcr-cron-setting">
                    <h3><?php _e('Trash Comments', 'bulk-comment-remove-free'); ?></h3>
                    <label class="bcr-toggle">
                        <input type="checkbox" name="trash_cleanup_enabled" <?php checked($cron_settings['trash_cleanup_enabled'] ?? false, true); ?>>
                        <span class="bcr-toggle-slider"></span>
                        <span class="bcr-toggle-label"><?php _e('Enable automatic trash cleanup', 'bulk-comment-remove-free'); ?></span>
                    </label>
                    
                    <div class="bcr-frequency-setting">
                        <label for="trash_cleanup_frequency"><?php _e('Frequency:', 'bulk-comment-remove-free'); ?></label>
                        <select name="trash_cleanup_frequency" id="trash_cleanup_frequency">
                            <option value="daily" <?php selected($cron_settings['trash_cleanup_frequency'] ?? 'weekly', 'daily'); ?>><?php _e('Daily', 'bulk-comment-remove-free'); ?></option>
                            <option value="weekly" <?php selected($cron_settings['trash_cleanup_frequency'] ?? 'weekly', 'weekly'); ?>><?php _e('Weekly', 'bulk-comment-remove-free'); ?></option>
                            <option value="monthly" <?php selected($cron_settings['trash_cleanup_frequency'] ?? 'weekly', 'monthly'); ?>><?php _e('Monthly', 'bulk-comment-remove-free'); ?></option>
                        </select>
                        <?php if ($next_runs['trash']): ?>
                            <span class="bcr-next-run"><?php printf(__('Next run: %s', 'bulk-comment-remove-free'), date('Y-m-d H:i:s', $next_runs['trash'])); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Old Pending Comments -->
                <div class="bcr-cron-setting">
                    <h3><?php _e('Old Pending Comments', 'bulk-comment-remove-free'); ?></h3>
                    <label class="bcr-toggle">
                        <input type="checkbox" name="pending_cleanup_enabled" <?php checked($cron_settings['pending_cleanup_enabled'] ?? false, true); ?>>
                        <span class="bcr-toggle-slider"></span>
                        <span class="bcr-toggle-label"><?php _e('Enable cleanup of old pending comments', 'bulk-comment-remove-free'); ?></span>
                    </label>
                    
                    <div class="bcr-frequency-setting">
                        <label for="pending_cleanup_frequency"><?php _e('Frequency:', 'bulk-comment-remove-free'); ?></label>
                        <select name="pending_cleanup_frequency" id="pending_cleanup_frequency">
                            <option value="weekly" <?php selected($cron_settings['pending_cleanup_frequency'] ?? 'weekly', 'weekly'); ?>><?php _e('Weekly', 'bulk-comment-remove-free'); ?></option>
                            <option value="monthly" <?php selected($cron_settings['pending_cleanup_frequency'] ?? 'weekly', 'monthly'); ?>><?php _e('Monthly', 'bulk-comment-remove-free'); ?></option>
                        </select>
                        
                        <label for="pending_cleanup_days"><?php _e('Delete pending comments older than:', 'bulk-comment-remove-free'); ?></label>
                        <input type="number" name="pending_cleanup_days" id="pending_cleanup_days" value="<?php echo esc_attr($cron_settings['pending_cleanup_days'] ?? 30); ?>" min="1" max="365"> <?php _e('days', 'bulk-comment-remove-free'); ?>
                        
                        <?php if ($next_runs['pending']): ?>
                            <span class="bcr-next-run"><?php printf(__('Next run: %s', 'bulk-comment-remove-free'), date('Y-m-d H:i:s', $next_runs['pending'])); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Old Approved Comments -->
                <div class="bcr-cron-setting">
                    <h3><?php _e('Old Approved Comments', 'bulk-comment-remove-free'); ?></h3>
                    <label class="bcr-toggle">
                        <input type="checkbox" name="old_comments_cleanup_enabled" <?php checked($cron_settings['old_comments_cleanup_enabled'] ?? false, true); ?>>
                        <span class="bcr-toggle-slider"></span>
                        <span class="bcr-toggle-label"><?php _e('Enable cleanup of very old approved comments', 'bulk-comment-remove-free'); ?></span>
                    </label>
                    
                    <div class="bcr-frequency-setting">
                        <label for="old_comments_cleanup_frequency"><?php _e('Frequency:', 'bulk-comment-remove-free'); ?></label>
                        <select name="old_comments_cleanup_frequency" id="old_comments_cleanup_frequency">
                            <option value="monthly" <?php selected($cron_settings['old_comments_cleanup_frequency'] ?? 'monthly', 'monthly'); ?>><?php _e('Monthly', 'bulk-comment-remove-free'); ?></option>
                            <option value="quarterly" <?php selected($cron_settings['old_comments_cleanup_frequency'] ?? 'monthly', 'quarterly'); ?>><?php _e('Quarterly', 'bulk-comment-remove-free'); ?></option>
                        </select>
                        
                        <label for="old_comments_cleanup_days"><?php _e('Delete approved comments older than:', 'bulk-comment-remove-free'); ?></label>
                        <input type="number" name="old_comments_cleanup_days" id="old_comments_cleanup_days" value="<?php echo esc_attr($cron_settings['old_comments_cleanup_days'] ?? 365); ?>" min="30" max="3650"> <?php _e('days', 'bulk-comment-remove-free'); ?>
                        
                        <?php if ($next_runs['old_comments']): ?>
                            <span class="bcr-next-run"><?php printf(__('Next run: %s', 'bulk-comment-remove-free'), date('Y-m-d H:i:s', $next_runs['old_comments'])); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- General Settings -->
                <div class="bcr-cron-setting">
                    <h3><?php _e('General Settings', 'bulk-comment-remove-free'); ?></h3>
                    
                    <div class="bcr-setting-row">
                        <label for="max_comments_per_run"><?php _e('Maximum comments to process per run:', 'bulk-comment-remove-free'); ?></label>
                        <input type="number" name="max_comments_per_run" id="max_comments_per_run" value="<?php echo esc_attr($cron_settings['max_comments_per_run'] ?? 1000); ?>" min="100" max="10000">
                        <small><?php _e('Lower values reduce server load but may require more runs', 'bulk-comment-remove-free'); ?></small>
                    </div>
                    
                    <label class="bcr-toggle">
                        <input type="checkbox" name="email_notifications" <?php checked($cron_settings['email_notifications'] ?? false, true); ?>>
                        <span class="bcr-toggle-slider"></span>
                        <span class="bcr-toggle-label"><?php _e('Send email notifications after cleanup', 'bulk-comment-remove-free'); ?></span>
                    </label>
                    
                    <div class="bcr-setting-row">
                        <label for="notification_email"><?php _e('Notification email:', 'bulk-comment-remove-free'); ?></label>
                        <input type="email" name="notification_email" id="notification_email" value="<?php echo esc_attr($cron_settings['notification_email'] ?? get_option('admin_email')); ?>">
                    </div>
                </div>
                
                <p class="submit">
                    <button type="submit" class="button-primary"><?php _e('Save Cron Settings', 'bulk-comment-remove-free'); ?></button>
                </p>
            </form>
        </div>
        
        <!-- Cleanup Log -->
        <div class="bcr-card">
            <h2><?php _e('Cleanup History', 'bulk-comment-remove-free'); ?></h2>
            
            <?php if (!empty($cleanup_log)): ?>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th><?php _e('Date', 'bulk-comment-remove-free'); ?></th>
                            <th><?php _e('Task', 'bulk-comment-remove-free'); ?></th>
                            <th><?php _e('Comments Deleted', 'bulk-comment-remove-free'); ?></th>
                            <th><?php _e('Details', 'bulk-comment-remove-free'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($cleanup_log, 0, 20) as $entry): ?>
                            <tr>
                                <td><?php echo esc_html($entry['timestamp']); ?></td>
                                <td><?php echo esc_html($entry['title']); ?></td>
                                <td><?php echo esc_html($entry['deleted_count']); ?></td>
                                <td>
                                    <?php 
                                    echo esc_html($entry['status']);
                                    if (!empty($entry['days'])) {
                                        printf(' (%s)', sprintf(__('older than %d days', 'bulk-comment-remove-free'), $entry['days']));
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p><?php _e('No cleanup activities recorded yet.', 'bulk-comment-remove-free'); ?></p>
            <?php endif; ?>
        </div>
        
        <!-- Manual Test -->
        <div class="bcr-card">
            <h2><?php _e('Manual Testing', 'bulk-comment-remove-free'); ?></h2>
            <p><?php _e('Test your cron jobs manually to ensure they work correctly.', 'bulk-comment-remove-free'); ?></p>
            
            <div class="bcr-test-buttons">
                <button type="button" class="button" onclick="testCronJob('spam')"><?php _e('Test Spam Cleanup', 'bulk-comment-remove-free'); ?></button>
                <button type="button" class="button" onclick="testCronJob('trash')"><?php _e('Test Trash Cleanup', 'bulk-comment-remove-free'); ?></button>
                <button type="button" class="button" onclick="testCronJob('pending')"><?php _e('Test Pending Cleanup', 'bulk-comment-remove-free'); ?></button>
                <button type="button" class="button" onclick="testCronJob('old')"><?php _e('Test Old Comments Cleanup', 'bulk-comment-remove-free'); ?></button>
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    $('#cron-settings-form').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: bcr_ajax.ajax_url,
            type: 'POST',
            data: $(this).serialize() + '&action=bcr_save_cron_settings',
            success: function(response) {
                if (response.success) {
                    alert(bcr_ajax.messages.settings_saved);
                    location.reload();
                } else {
                    alert(bcr_ajax.messages.error);
                }
            },
            error: function() {
                alert(bcr_ajax.messages.error);
            }
        });
    });
});

function testCronJob(type) {
    if (!confirm('Are you sure you want to test this cleanup job?')) {
        return;
    }
    
    var actions = {
        'spam': 'bcr_cleanup_spam_comments',
        'trash': 'bcr_cleanup_trash_comments', 
        'pending': 'bcr_cleanup_pending_comments',
        'old': 'bcr_cleanup_old_comments'
    };
    
    // Trigger the cron action
    jQuery.post(bcr_ajax.ajax_url, {
        action: 'bcr_test_cron',
        cron_action: actions[type],
        nonce: bcr_ajax.nonce
    }, function(response) {
        if (response.success) {
            alert('Cron job executed successfully! Check the cleanup history below.');
            location.reload();
        } else {
            alert('Error executing cron job.');
        }
    });
}
</script>
