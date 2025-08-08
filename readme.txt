=== Bulk Comment Remove Free ===
Contributors: denandteam
Donate link: https://github.com/denand-team
Tags: comments, bulk delete, spam, moderation, csv export, cron, scheduled cleanup, automation
Requires at least: 5.0
Tested up to: 6.8
Stable tag: 1.0.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A comprehensive WordPress plugin for bulk comment management with manual deletion, CSV export, comment disabling, and automated scheduled cleanup using cron jobs.

== Description ==

Bulk Comment Remove Free is a comprehensive WordPress plugin that provides both manual and automated comment management solutions. Whether you're dealing with spam comments, want to disable comments entirely, or need automated cleanup schedules, this plugin provides all the tools you need.

**🚀 Manual Comment Management:**

* **Bulk Delete Comments** - Delete all types of comments: Approved, Pending, Spam, Trash, or All
* **Comment Export** - Export comments to CSV before deleting for backup purposes
* **Disable Comments** - Disable comments globally across your entire website
* **Post Type Control** - Disable comments for specific post types (posts, pages, custom post types)
* **Quick Actions** - One-click spam and trash removal
* **Safe Operation** - Built-in confirmation dialogs and progress indicators
* **User-Friendly Interface** - Clean, modern admin interface with statistics

**⏰ Automated Scheduled Cleanup:**

* **Spam Comment Cleanup** - Automatically delete spam comments (hourly/daily/weekly)
* **Trash Comment Cleanup** - Automatically empty trash comments (daily/weekly/monthly)
* **Old Pending Comments** - Remove pending comments older than X days (weekly/monthly)
* **Old Approved Comments** - Clean very old approved comments (monthly/quarterly)
* **Flexible Scheduling** - Customizable frequencies and age thresholds
* **Batch Processing** - Configurable limits to prevent server overload
* **Email Notifications** - Get notified after each cleanup with detailed reports
* **Cleanup History** - Full log of all automated deletions with timestamps

**🛠️ Advanced Features:**

* **Manual Testing** - Test cron jobs manually before scheduling
* **Next Run Display** - See when your next cleanup is scheduled
* **WP-CLI Integration** - Manage schedules via command line
* **Professional Interface** - Modern, responsive admin design
* **Performance Optimized** - No frontend impact, admin-only operation

**Perfect for:**
* Cleaning up spam comments automatically
* Migrating websites and removing old comments
* Disabling comments on specific content types
* Backing up comments before major changes
* Site maintenance and optimization
* High-traffic sites with constant spam
* Websites with legacy comments that need regular cleanup
* Automated maintenance without manual intervention

**How it works:**

**Manual Operations:**
1. Go to Comment Remove in your WordPress admin sidebar (with trash icon)
2. View your comment statistics at a glance
3. Select comment type to delete or export
4. Use toggle switches to disable comments globally or by post type
5. Use quick action buttons for common tasks

**Automated Cleanup:**
1. Go to Comment Remove → Scheduled Cleanup
2. Enable desired cleanup types with toggle switches
3. Set frequencies (hourly, daily, weekly, monthly, quarterly)
4. Configure age thresholds for old comment cleanup
5. Set up email notifications and batch limits
6. Test manually, then let it run automatically

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/bulk-comment-remove-free` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Go to Comment Remove in your WordPress admin sidebar to start using the plugin
4. For automated cleanup, visit Comment Remove → Scheduled Cleanup to configure cron jobs

== Frequently Asked Questions ==

= Can I recover deleted comments? =

No, deleted comments cannot be recovered. Always export your comments to CSV before deleting if you need a backup.

= Does disabling comments delete existing comments? =

No, disabling comments only prevents new comments from being posted. Existing comments remain in your database.

= How many comments can I delete at once? =

The plugin processes deletions in batches of 1000 comments at a time to prevent server timeouts.

= Will this plugin slow down my website? =

No, the plugin only runs in the admin area and has no impact on your website's frontend performance.

= Can I disable comments for custom post types? =

Yes, you can disable comments for any public post type, including custom post types.

= How does the scheduled cleanup work? =

The plugin uses WordPress cron jobs to automatically run cleanup tasks at specified intervals. You can configure different frequencies for different comment types and set age thresholds for old comments.

= Will scheduled cleanup affect my server performance? =

No, the plugin processes comments in configurable batches (default 1000) and uses WordPress's built-in cron system, which runs during regular page visits. You can adjust batch sizes to match your server capabilities.

= Can I test the cron jobs before enabling them? =

Yes! The Scheduled Cleanup page includes manual test buttons for each cleanup type, so you can verify they work correctly before scheduling them.

= What happens if I disable the plugin? =

All scheduled cron jobs are automatically cleared when you deactivate the plugin. Your existing comments remain untouched.

= Do I get notified about automatic cleanups? =

Yes, you can enable email notifications to receive detailed reports after each cleanup, including the number of comments deleted and when the cleanup occurred.

= Can I see a history of automated cleanups? =

Yes, the plugin maintains a detailed cleanup log showing dates, tasks performed, and number of comments deleted for each automated run.

= How do I manage cron jobs via WP-CLI? =

You can use standard WP-CLI cron commands:
- `wp cron event list --hook=bcr_cleanup_spam_comments`
- `wp cron event run bcr_cleanup_spam_comments`
- `wp cron schedule list`

== Screenshots ==

1. Main plugin interface showing comment statistics and bulk actions
2. Comment settings for global and post type-specific comment disabling
3. CSV export functionality with download link
4. Quick action buttons for common tasks
5. Scheduled cleanup configuration page with cron settings
6. Cleanup history log showing automated deletion records
7. Manual testing interface for cron jobs
8. Email notification settings and next run times

== Changelog ==

= 1.1.0 =
* **NEW: Scheduled Cleanup System** - Automated comment cleanup using WordPress cron
* **NEW: Spam Comment Automation** - Hourly/daily/weekly automatic spam removal
* **NEW: Trash Comment Automation** - Daily/weekly/monthly automatic trash cleanup
* **NEW: Old Comment Cleanup** - Remove old pending/approved comments by age
* **NEW: Email Notifications** - Get notified after each automated cleanup
* **NEW: Cleanup History Log** - Track all automated deletions with timestamps
* **NEW: Manual Testing** - Test cron jobs before scheduling them
* **NEW: Flexible Scheduling** - Multiple frequency options for each cleanup type
* **NEW: Batch Processing** - Configurable limits to prevent server overload
* **NEW: Next Run Display** - See when your next cleanup is scheduled
* **NEW: WP-CLI Integration** - Manage cron jobs via command line
* **IMPROVED: Admin Interface** - Added submenu for scheduled cleanup settings
* **IMPROVED: Performance** - Optimized for automated background processing
* **IMPROVED: Documentation** - Comprehensive help text and tooltips

= 1.0.0 =
* Initial release
* Bulk delete functionality for all comment types
* CSV export feature
* Global and post type comment disabling
* Quick action buttons
* Modern admin interface
* Progress indicators and confirmations

== Upgrade Notice ==

= 1.1.0 =
Major update! Added comprehensive scheduled cleanup system with automated cron jobs, email notifications, and cleanup history. Perfect for hands-off comment management.

= 1.0.0 =
Initial release of Bulk Comment Remove Free plugin.

== Support ==

For support, please visit the plugin's support forum or contact the developer.

== Privacy ==

This plugin does not collect, store, or transmit any personal data. All operations are performed locally on your WordPress installation.
