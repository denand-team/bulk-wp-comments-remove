# 🗑️ Bulk Comment Remove Free

[![WordPress Plugin Version](https://img.shields.io/badge/WordPress-1.1.0-blue.svg)](https://wordpress.org/)
[![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-purple.svg)](https://php.net/)
[![License](https://img.shields.io/badge/License-GPL%20v2%2B-green.svg)](https://www.gnu.org/licenses/gpl-2.0.html)
[![WordPress Tested](https://img.shields.io/badge/WordPress%20Tested-6.8-blue.svg)](https://wordpress.org/)

A comprehensive WordPress plugin for bulk comment management with manual deletion, CSV export, comment disabling, and automated scheduled cleanup using cron jobs.

## ✨ Features

### 🚀 Manual Comment Management
- **Bulk Delete Comments** - Delete all types: Approved, Pending, Spam, Trash, or All
- **Comment Export** - Export comments to CSV before deleting for backup purposes  
- **Disable Comments** - Disable comments globally across your entire website
- **Post Type Control** - Disable comments for specific post types (posts, pages, custom post types)
- **Quick Actions** - One-click spam and trash removal
- **Safe Operation** - Built-in confirmation dialogs and progress indicators
- **User-Friendly Interface** - Clean, modern admin interface with statistics

### ⏰ Automated Scheduled Cleanup
- **Spam Comment Cleanup** - Automatically delete spam comments (hourly/daily/weekly)
- **Trash Comment Cleanup** - Automatically empty trash comments (daily/weekly/monthly)
- **Old Pending Comments** - Remove pending comments older than X days (weekly/monthly)
- **Old Approved Comments** - Clean very old approved comments (monthly/quarterly)
- **Flexible Scheduling** - Customizable frequencies and age thresholds
- **Batch Processing** - Configurable limits to prevent server overload
- **Email Notifications** - Get notified after each cleanup with detailed reports
- **Cleanup History** - Full log of all automated deletions with timestamps

### 🛠️ Advanced Features
- **Manual Testing** - Test cron jobs manually before scheduling
- **Next Run Display** - See when your next cleanup is scheduled
- **WP-CLI Integration** - Manage schedules via command line
- **Professional Interface** - Modern, responsive admin design
- **Performance Optimized** - No frontend impact, admin-only operation

## 📦 Installation

### From WordPress Admin (Recommended)
1. Go to **Plugins** → **Add New** in your WordPress admin
2. Search for "Bulk Comment Remove Free"
3. Click **Install Now** and then **Activate**
4. Navigate to **Comment Remove** in your admin sidebar

### Manual Installation
1. Download the plugin files
2. Upload to `/wp-content/plugins/bulk-comment-remove-free/` directory
3. Activate the plugin through the **Plugins** screen in WordPress
4. Go to **Comment Remove** in your WordPress admin sidebar

### Via WP-CLI
```bash
wp plugin install bulk-comment-remove-free --activate
```

## 🎯 Usage

### Manual Operations
1. **Navigate** to **Comment Remove** in your WordPress admin sidebar (trash icon)
2. **View Statistics** - See comment counts at a glance
3. **Select & Delete** - Choose comment type and bulk delete
4. **Export First** - Download CSV backup before deleting
5. **Quick Actions** - Use one-click buttons for common tasks
6. **Disable Comments** - Toggle comment settings globally or by post type

### Automated Cleanup Setup
1. **Go to** **Comment Remove** → **Scheduled Cleanup**
2. **Enable** desired cleanup types with toggle switches
3. **Configure** frequencies (hourly, daily, weekly, monthly, quarterly)
4. **Set Thresholds** - Age limits for old comment cleanup
5. **Email Setup** - Configure notifications and batch limits
6. **Test First** - Use manual test buttons to verify functionality

## 🖥️ Screenshots

| Main Interface | Scheduled Cleanup | Cleanup History |
|---|---|---|
| ![Main Interface](screenshot-1.png) | ![Scheduled Cleanup](screenshot-5.png) | ![Cleanup History](screenshot-6.png) |

*Clean, modern interface with comprehensive statistics and easy-to-use controls*

## ⚙️ Configuration Options

### Cleanup Types
- **Spam Comments**: Remove all spam comments
- **Trash Comments**: Empty trash comments  
- **Old Pending**: Remove pending comments older than X days
- **Old Approved**: Remove approved comments older than X days

### Scheduling Frequencies
- **Hourly** - For high-traffic sites with constant spam
- **Daily** - Balanced approach for most websites
- **Weekly** - Light maintenance for smaller sites
- **Monthly** - Archive cleanup for established sites
- **Quarterly** - Deep cleaning for legacy content

### Batch Processing
- **Default**: 1000 comments per run
- **Configurable**: 100-10000 comments per batch
- **Server-Friendly**: Prevents timeouts and overload

## 🔧 WP-CLI Commands

### List Scheduled Events
```bash
wp cron event list --hook=bcr_cleanup_spam_comments
wp cron event list --hook=bcr_cleanup_trash_comments
wp cron event list --hook=bcr_cleanup_pending_comments
wp cron event list --hook=bcr_cleanup_old_comments
```

### Run Manual Cleanup
```bash
wp cron event run bcr_cleanup_spam_comments
wp cron event run bcr_cleanup_trash_comments
wp cron event run bcr_cleanup_pending_comments
wp cron event run bcr_cleanup_old_comments
```

### View Cron Schedules
```bash
wp cron schedule list
```

## 📊 Perfect For

- ✅ **High-traffic sites** with constant spam
- ✅ **Website migrations** requiring comment cleanup
- ✅ **Content sites** needing selective comment disabling
- ✅ **Maintenance teams** wanting automated cleanup
- ✅ **Legacy websites** with old comments to archive
- ✅ **Performance optimization** through comment management
- ✅ **Compliance requirements** for data retention

## ❓ Frequently Asked Questions

### Can I recover deleted comments?
No, deleted comments cannot be recovered. Always export your comments to CSV before deleting if you need a backup.

### Does disabling comments delete existing comments?
No, disabling comments only prevents new comments from being posted. Existing comments remain in your database.

### Will scheduled cleanup affect server performance?
No, the plugin processes comments in configurable batches and uses WordPress's built-in cron system. You can adjust batch sizes to match your server capabilities.

### Can I test cron jobs before enabling them?
Yes! The Scheduled Cleanup page includes manual test buttons for each cleanup type.

### Do I get notified about automatic cleanups?
Yes, you can enable email notifications to receive detailed reports after each cleanup.

### How do I see cleanup history?
The plugin maintains a detailed cleanup log showing dates, tasks performed, and number of comments deleted.

## 🔒 Security & Privacy

- **No Data Collection** - Plugin doesn't collect, store, or transmit personal data
- **Local Operations** - All processing happens on your WordPress installation
- **Secure AJAX** - All requests use WordPress nonces for security
- **Capability Checks** - Only administrators can manage comments
- **Safe Deletion** - Built-in confirmations prevent accidental deletions

## 🚀 Performance

- **Frontend Impact**: Zero - Plugin only runs in admin area
- **Memory Usage**: Optimized batch processing prevents memory issues
- **Server Load**: Configurable limits prevent server overload
- **Database**: Efficient queries with proper indexing
- **Cron System**: Uses WordPress built-in cron for reliability

## 🛠️ Technical Requirements

- **WordPress**: 5.0 or higher
- **PHP**: 7.4 or higher
- **MySQL**: 5.6 or higher
- **Memory**: 128MB minimum (256MB recommended)
- **Permissions**: Administrator role required

## 📝 Changelog

### Version 1.1.0
- **NEW**: Scheduled Cleanup System with WordPress cron integration
- **NEW**: Spam Comment Automation (hourly/daily/weekly)
- **NEW**: Trash Comment Automation (daily/weekly/monthly) 
- **NEW**: Old Comment Cleanup with age thresholds
- **NEW**: Email Notifications with detailed reports
- **NEW**: Cleanup History Log with timestamps
- **NEW**: Manual Testing interface for cron jobs
- **NEW**: Flexible Scheduling with multiple frequency options
- **NEW**: Batch Processing with configurable limits
- **NEW**: Next Run Display showing scheduled times
- **NEW**: WP-CLI Integration for command line management
- **IMPROVED**: Admin Interface with dedicated submenu
- **IMPROVED**: Performance optimization for background processing

### Version 1.0.0
- Initial release with manual comment management
- Bulk delete functionality for all comment types
- CSV export feature with comprehensive data
- Global and post type comment disabling
- Quick action buttons for common tasks
- Modern admin interface with statistics
- Progress indicators and confirmations

## 🤝 Contributing

We welcome contributions! Please feel free to submit a Pull Request. For major changes, please open an issue first to discuss what you would like to change.

### Development Setup
```bash
git clone https://github.com/denand-team/bulk-comment-remove-free.git
cd bulk-comment-remove-free
# Install in your WordPress plugins directory
```

## 📄 License

This project is licensed under the GPL v2 or later - see the [LICENSE](LICENSE) file for details.

## 🔗 Links

- [WordPress Plugin Repository](https://wordpress.org/plugins/bulk-comment-remove-free/)
- [Support Forum](https://wordpress.org/support/plugin/bulk-comment-remove-free/)
- [GitHub Repository](https://github.com/denand-team/bulk-comment-remove-free)

## 📞 Support

- **WordPress Support Forum**: [Plugin Support](https://wordpress.org/support/plugin/bulk-comment-remove-free/)
- **GitHub Issues**: [Report Bugs](https://github.com/denand-team/bulk-comment-remove-free/issues)
- **Documentation**: Check this README and plugin help text

---

**Made with ❤️ for the WordPress community**

*If this plugin helps you manage your comments better, please consider leaving a ⭐ review!*
