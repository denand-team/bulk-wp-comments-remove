<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$cleanup_log = $this->get_cleanup_log();
?>

<div class="wrap">
    <h1><?php esc_html_e('Scheduled Comment Cleanup', 'bulk-comment-remove-free'); ?></h1>
    
    <div class="bcr-container">
        <!-- Cron Settings -->
        <div class="bcr-card">
                    <h2><?php esc_html_e('Cleanup Schedules', 'bulk-comment-remove-free'); ?></h2>
        <p><?php esc_html_e('Configure automatic cleanup of comments based on type and age.', 'bulk-comment-remove-free'); ?></p>
            
            <form id="cron-settings-form" method="post">
                <?php wp_nonce_field('bcr_nonce', 'nonce'); ?>
                
                <!-- Spam Cleanup -->
                <div class="bcr-cron-setting">
                    <h3><?php esc_html_e('Spam Comments', 'bulk-comment-remove-free'); ?></h3>
                    <label class="bcr-toggle">
                        <input type="checkbox" name="spam_cleanup_enabled" <?php checked($cron_settings['spam_cleanup_enabled'] ?? false, true); ?>>
                        <span class="bcr-toggle-slider"></span>
                        <span class="bcr-toggle-label"><?php esc_html_e('Enable automatic spam cleanup', 'bulk-comment-remove-free'); ?></span>
                    </label>
                    
                    <div class="bcr-frequency-setting">
                        <label for="spam_cleanup_frequency"><?php esc_html_e('Frequency:', 'bulk-comment-remove-free'); ?></label>
                        <select name="spam_cleanup_frequency" id="spam_cleanup_frequency">
                            <option value="hourly" <?php selected($cron_settings['spam_cleanup_frequency'] ?? 'daily', 'hourly'); ?>><?php esc_html_e('Hourly', 'bulk-comment-remove-free'); ?></option>
                            <option value="daily" <?php selected($cron_settings['spam_cleanup_frequency'] ?? 'daily', 'daily'); ?>><?php esc_html_e('Daily', 'bulk-comment-remove-free'); ?></option>
                            <option value="weekly" <?php selected($cron_settings['spam_cleanup_frequency'] ?? 'daily', 'weekly'); ?>><?php esc_html_e('Weekly', 'bulk-comment-remove-free'); ?></option>
                        </select>
                        <?php if ($next_runs['spam']): ?>
                            <span class="bcr-next-run"><?php 
                        /* translators: %s: next run date and time */
                        printf(esc_html__('Next run: %s', 'bulk-comment-remove-free'), esc_html(gmdate('Y-m-d H:i:s', $next_runs['spam'])));
                        ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Trash Cleanup -->
                <div class="bcr-cron-setting">
                                    <h3><?php esc_html_e('Trash Comments', 'bulk-comment-remove-free'); ?></h3>
                <label class="bcr-toggle">
                    <input type="checkbox" name="trash_cleanup_enabled" <?php checked($cron_settings['trash_cleanup_enabled'] ?? false, true); ?>>
                    <span class="bcr-toggle-slider"></span>
                    <span class="bcr-toggle-label"><?php esc_html_e('Enable automatic trash cleanup', 'bulk-comment-remove-free'); ?></span>
                </label>
                    
                    <div class="bcr-frequency-setting">
                        <label for="trash_cleanup_frequency"><?php esc_html_e('Frequency:', 'bulk-comment-remove-free'); ?></label>
                        <select name="trash_cleanup_frequency" id="trash_cleanup_frequency">
                            <option value="daily" <?php selected($cron_settings['trash_cleanup_frequency'] ?? 'weekly', 'daily'); ?>><?php esc_html_e('Daily', 'bulk-comment-remove-free'); ?></option>
                            <option value="weekly" <?php selected($cron_settings['trash_cleanup_frequency'] ?? 'weekly', 'weekly'); ?>><?php esc_html_e('Weekly', 'bulk-comment-remove-free'); ?></option>
                            <option value="monthly" <?php selected($cron_settings['trash_cleanup_frequency'] ?? 'weekly', 'monthly'); ?>><?php esc_html_e('Monthly', 'bulk-comment-remove-free'); ?></option>
                        </select>
                        <?php if ($next_runs['trash']): ?>
                            <span class="bcr-next-run"><?php 
                        /* translators: %s: next run date and time */
                        printf(esc_html__('Next run: %s', 'bulk-comment-remove-free'), esc_html(gmdate('Y-m-d H:i:s', $next_runs['trash'])));
                        ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Old Pending Comments -->
                <div class="bcr-cron-setting">
                                    <h3><?php esc_html_e('Old Pending Comments', 'bulk-comment-remove-free'); ?></h3>
                <label class="bcr-toggle">
                    <input type="checkbox" name="pending_cleanup_enabled" <?php checked($cron_settings['pending_cleanup_enabled'] ?? false, true); ?>>
                    <span class="bcr-toggle-slider"></span>
                    <span class="bcr-toggle-label"><?php esc_html_e('Enable cleanup of old pending comments', 'bulk-comment-remove-free'); ?></span>
                </label>
                    
                    <div class="bcr-frequency-setting">
                        <label for="pending_cleanup_frequency"><?php esc_html_e('Frequency:', 'bulk-comment-remove-free'); ?></label>
                        <select name="pending_cleanup_frequency" id="pending_cleanup_frequency">
                            <option value="weekly" <?php selected($cron_settings['pending_cleanup_frequency'] ?? 'weekly', 'weekly'); ?>><?php esc_html_e('Weekly', 'bulk-comment-remove-free'); ?></option>
                            <option value="monthly" <?php selected($cron_settings['pending_cleanup_frequency'] ?? 'weekly', 'monthly'); ?>><?php esc_html_e('Monthly', 'bulk-comment-remove-free'); ?></option>
                        </select>
                        
                        <label for="pending_cleanup_days"><?php esc_html_e('Delete pending comments older than:', 'bulk-comment-remove-free'); ?></label>
                        <input type="number" name="pending_cleanup_days" id="pending_cleanup_days" value="<?php echo esc_attr($cron_settings['pending_cleanup_days'] ?? 30); ?>" min="1" max="365"> <?php esc_html_e('days', 'bulk-comment-remove-free'); ?>
                        
                        <?php if ($next_runs['pending']): ?>
                            <span class="bcr-next-run"><?php 
                        /* translators: %s: next run date and time */
                        printf(esc_html__('Next run: %s', 'bulk-comment-remove-free'), esc_html(gmdate('Y-m-d H:i:s', $next_runs['pending'])));
                        ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Old Approved Comments -->
                <div class="bcr-cron-setting">
                                    <h3><?php esc_html_e('Old Approved Comments', 'bulk-comment-remove-free'); ?></h3>
                <label class="bcr-toggle">
                    <input type="checkbox" name="old_comments_cleanup_enabled" <?php checked($cron_settings['old_comments_cleanup_enabled'] ?? false, true); ?>>
                    <span class="bcr-toggle-slider"></span>
                    <span class="bcr-toggle-label"><?php esc_html_e('Enable cleanup of very old approved comments', 'bulk-comment-remove-free'); ?></span>
                </label>
                    
                    <div class="bcr-frequency-setting">
                        <label for="old_comments_cleanup_frequency"><?php esc_html_e('Frequency:', 'bulk-comment-remove-free'); ?></label>
                        <select name="old_comments_cleanup_frequency" id="old_comments_cleanup_frequency">
                            <option value="monthly" <?php selected($cron_settings['old_comments_cleanup_frequency'] ?? 'monthly', 'monthly'); ?>><?php esc_html_e('Monthly', 'bulk-comment-remove-free'); ?></option>
                            <option value="quarterly" <?php selected($cron_settings['old_comments_cleanup_frequency'] ?? 'monthly', 'quarterly'); ?>><?php esc_html_e('Quarterly', 'bulk-comment-remove-free'); ?></option>
                        </select>
                        
                        <label for="old_comments_cleanup_days"><?php esc_html_e('Delete approved comments older than:', 'bulk-comment-remove-free'); ?></label>
                        <input type="number" name="old_comments_cleanup_days" id="old_comments_cleanup_days" value="<?php echo esc_attr($cron_settings['old_comments_cleanup_days'] ?? 365); ?>" min="30" max="3650"> <?php esc_html_e('days', 'bulk-comment-remove-free'); ?>
                        
                        <?php if ($next_runs['old_comments']): ?>
                            <span class="bcr-next-run"><?php 
                        /* translators: %s: next run date and time */
                        printf(esc_html__('Next run: %s', 'bulk-comment-remove-free'), esc_html(gmdate('Y-m-d H:i:s', $next_runs['old_comments'])));
                        ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- General Settings -->
                <div class="bcr-cron-setting">
                    <h3><?php esc_html_e('General Settings', 'bulk-comment-remove-free'); ?></h3>
                    
                    <div class="bcr-setting-row">
                        <label for="max_comments_per_run"><?php esc_html_e('Maximum comments to process per run:', 'bulk-comment-remove-free'); ?></label>
                        <input type="number" name="max_comments_per_run" id="max_comments_per_run" value="<?php echo esc_attr($cron_settings['max_comments_per_run'] ?? 1000); ?>" min="100" max="10000">
                        <small><?php esc_html_e('Lower values reduce server load but may require more runs', 'bulk-comment-remove-free'); ?></small>
                    </div>
                    
                    <label class="bcr-toggle">
                        <input type="checkbox" name="email_notifications" <?php checked($cron_settings['email_notifications'] ?? false, true); ?>>
                        <span class="bcr-toggle-slider"></span>
                        <span class="bcr-toggle-label"><?php esc_html_e('Send email notifications after cleanup', 'bulk-comment-remove-free'); ?></span>
                    </label>
                    
                    <div class="bcr-setting-row">
                        <label for="notification_email"><?php esc_html_e('Notification email:', 'bulk-comment-remove-free'); ?></label>
                        <input type="email" name="notification_email" id="notification_email" value="<?php echo esc_attr($cron_settings['notification_email'] ?? get_option('admin_email')); ?>">
                    </div>
                </div>
                
                <p class="submit">
                    <button type="submit" class="button-primary"><?php esc_html_e('Save Cron Settings', 'bulk-comment-remove-free'); ?></button>
                </p>
            </form>
        </div>
        
        <!-- Cleanup Log -->
        <div class="bcr-card">
            <h2><?php esc_html_e('Cleanup History', 'bulk-comment-remove-free'); ?></h2>
            
            <?php if (!empty($cleanup_log)): ?>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                                                    <th><?php esc_html_e('Date', 'bulk-comment-remove-free'); ?></th>
                        <th><?php esc_html_e('Task', 'bulk-comment-remove-free'); ?></th>
                        <th><?php esc_html_e('Comments Deleted', 'bulk-comment-remove-free'); ?></th>
                        <th><?php esc_html_e('Details', 'bulk-comment-remove-free'); ?></th>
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
                                        printf(' (%s)', sprintf(
                            /* translators: %d: number of days */
                            esc_html__('older than %d days', 'bulk-comment-remove-free'),
                                            esc_html($entry['days'])
                        ));
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p><?php esc_html_e('No cleanup activities recorded yet.', 'bulk-comment-remove-free'); ?></p>
            <?php endif; ?>
        </div>
        
        <!-- Manual Test -->
        <div class="bcr-card">
                    <h2><?php esc_html_e('Manual Testing', 'bulk-comment-remove-free'); ?></h2>
        <p><?php esc_html_e('Test your cron jobs manually to ensure they work correctly.', 'bulk-comment-remove-free'); ?></p>
            
            <div class="bcr-test-buttons">
                <button type="button" class="button" onclick="testCronJob('spam')"><?php esc_html_e('Test Spam Cleanup', 'bulk-comment-remove-free'); ?></button>
                <button type="button" class="button" onclick="testCronJob('trash')"><?php esc_html_e('Test Trash Cleanup', 'bulk-comment-remove-free'); ?></button>
                <button type="button" class="button" onclick="testCronJob('pending')"><?php esc_html_e('Test Pending Cleanup', 'bulk-comment-remove-free'); ?></button>
                <button type="button" class="button" onclick="testCronJob('old')"><?php esc_html_e('Test Old Comments Cleanup', 'bulk-comment-remove-free'); ?></button>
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
