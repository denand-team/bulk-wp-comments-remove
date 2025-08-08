jQuery(document).ready(function($) {
    'use strict';

    // Smart delete comments functionality
    $('#delete-comments').on('click', function() {
        const commentType = $('#comment-type-select').val();
        const button = $(this);
        
        if (!confirm(bcr_ajax.messages.confirm_delete)) {
            return;
        }
        
        // First, get the comment count to determine if batching is needed
        showProgress('Checking comment count...');
        button.prop('disabled', true);
        $('#export-comments').prop('disabled', true);
        
        $.ajax({
            url: bcr_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'bcr_get_comment_count',
                comment_type: commentType,
                nonce: bcr_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    const data = response.data;
                    
                    if (data.needs_batching) {
                        // Process in batches with progress bar
                        processBatchDeletion(commentType, data.total_count, data.estimated_batches, button);
                    } else {
                        // Single batch deletion
                        processSingleDeletion(commentType, button);
                    }
                } else {
                    hideProgress();
                    button.prop('disabled', false);
                    $('#export-comments').prop('disabled', false);
                    showResult(bcr_ajax.messages.error, 'error');
                }
            },
            error: function() {
                hideProgress();
                button.prop('disabled', false);
                $('#export-comments').prop('disabled', false);
                showResult(bcr_ajax.messages.error, 'error');
            }
        });
    });
    
    function processSingleDeletion(commentType, button) {
        showProgress(bcr_ajax.messages.deleting);
        
        $.ajax({
            url: bcr_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'bcr_delete_comments',
                comment_type: commentType,
                nonce: bcr_ajax.nonce,
                current_batch: 1,
                total_batches: 1
            },
            success: function(response) {
                hideProgress();
                button.prop('disabled', false);
                $('#export-comments').prop('disabled', false);
                
                if (response.success) {
                    showResult(response.data.message, 'success');
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                } else {
                    showResult(bcr_ajax.messages.error, 'error');
                }
            },
            error: function() {
                hideProgress();
                button.prop('disabled', false);
                $('#export-comments').prop('disabled', false);
                showResult(bcr_ajax.messages.error, 'error');
            }
        });
    }
    
    function processBatchDeletion(commentType, totalCount, estimatedBatches, button) {
        let currentBatch = 1;
        let totalDeleted = 0;
        
        function processBatch() {
            const progressPercent = Math.round((currentBatch - 1) / estimatedBatches * 100);
            updateProgressBar(progressPercent);
            
            $('.bcr-progress-text').html(
                'Processing batch ' + currentBatch + ' of ' + estimatedBatches + '...<br>' +
                '<small>' + totalDeleted + ' comments deleted so far</small>'
            );
            
            $.ajax({
                url: bcr_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'bcr_delete_comments',
                    comment_type: commentType,
                    nonce: bcr_ajax.nonce,
                    current_batch: currentBatch,
                    total_batches: estimatedBatches
                },
                success: function(response) {
                    if (response.success) {
                        totalDeleted += response.data.deleted_count;
                        
                        if (response.data.has_more && currentBatch < 50) { // Safety limit
                            currentBatch++;
                            // Small delay between batches
                            setTimeout(processBatch, 500);
                        } else {
                            // All batches completed
                            updateProgressBar(100);
                            hideProgress();
                            button.prop('disabled', false);
                            $('#export-comments').prop('disabled', false);
                            
                            const finalMessage = totalDeleted + ' comments deleted successfully in ' + currentBatch + ' batches!';
                            showResult(finalMessage, 'success');
                            
                            setTimeout(function() {
                                location.reload();
                            }, 3000);
                        }
                    } else {
                        hideProgress();
                        button.prop('disabled', false);
                        $('#export-comments').prop('disabled', false);
                        showResult(bcr_ajax.messages.error, 'error');
                    }
                },
                error: function() {
                    hideProgress();
                    button.prop('disabled', false);
                    $('#export-comments').prop('disabled', false);
                    showResult('Error in batch ' + currentBatch + '. ' + totalDeleted + ' comments were deleted before the error.', 'error');
                }
            });
        }
        
        // Start the batch processing
        showProgress('Starting batch deletion...');
        processBatch();
    }
    
    function updateProgressBar(percent) {
        $('.bcr-progress-fill').css('width', percent + '%');
    }

    // Export comments functionality
    $('#export-comments').on('click', function() {
        const commentType = $('#comment-type-select').val();
        const button = $(this);
        
        showProgress(bcr_ajax.messages.exporting);
        button.prop('disabled', true);
        
        $.ajax({
            url: bcr_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'bcr_export_comments',
                comment_type: commentType,
                nonce: bcr_ajax.nonce
            },
            success: function(response) {
                hideProgress();
                button.prop('disabled', false);
                
                if (response.success) {
                    showResult(response.data.message, 'success');
                    
                    // Create download link
                    const downloadLink = $('<a>')
                        .attr('href', response.data.file_url)
                        .attr('download', response.data.filename)
                        .addClass('button button-secondary')
                        .html('<span class="dashicons dashicons-download"></span> Download CSV')
                        .css('margin-left', '10px');
                    
                    $('#bcr-result').append(downloadLink);
                } else {
                    showResult(bcr_ajax.messages.error, 'error');
                }
            },
            error: function() {
                hideProgress();
                button.prop('disabled', false);
                showResult(bcr_ajax.messages.error, 'error');
            }
        });
    });

    // Global comment disable toggle
    $('#disable-comments-global').on('change', function() {
        const isChecked = $(this).is(':checked');
        
        $.ajax({
            url: bcr_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'bcr_disable_comments',
                disable_action: 'global',
                nonce: bcr_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    showNotification(response.data.message, 'success');
                } else {
                    showNotification(bcr_ajax.messages.error, 'error');
                }
            },
            error: function() {
                showNotification(bcr_ajax.messages.error, 'error');
            }
        });
    });

    // Post type comment disable toggles
    $('.disable-comments-post-type').on('change', function() {
        const postType = $(this).data('post-type');
        
        $.ajax({
            url: bcr_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'bcr_disable_comments',
                disable_action: 'post_type',
                post_type: postType,
                nonce: bcr_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    showNotification(response.data.message, 'success');
                } else {
                    showNotification(bcr_ajax.messages.error, 'error');
                }
            },
            error: function() {
                showNotification(bcr_ajax.messages.error, 'error');
            }
        });
    });

    // Quick action buttons
    $('#quick-delete-spam').on('click', function() {
        if (!confirm(bcr_ajax.messages.confirm_delete)) {
            return;
        }
        
        performQuickAction('spam', 'delete');
    });

    $('#quick-delete-trash').on('click', function() {
        if (!confirm(bcr_ajax.messages.confirm_delete)) {
            return;
        }
        
        performQuickAction('trash', 'delete');
    });

    $('#quick-export-all').on('click', function() {
        performQuickAction('all', 'export');
    });

    // Helper functions
    function showProgress(message) {
        $('#bcr-result').hide();
        $('#bcr-progress').show();
        $('.bcr-progress-text').text(message);
        animateProgress();
    }

    function hideProgress() {
        $('#bcr-progress').hide();
        $('.bcr-progress-fill').css('width', '0%');
    }

    function showResult(message, type) {
        const resultDiv = $('#bcr-result');
        resultDiv.removeClass('notice-success notice-error notice-warning')
                 .addClass('notice notice-' + type)
                 .html('<p>' + message + '</p>')
                 .show();
    }

    function showNotification(message, type) {
        // Create a temporary notification
        const notification = $('<div>')
            .addClass('notice notice-' + type + ' is-dismissible bcr-notification')
            .html('<p>' + message + '</p>')
            .prependTo('.bcr-container');
        
        // Auto-dismiss after 3 seconds
        setTimeout(function() {
            notification.fadeOut(function() {
                $(this).remove();
            });
        }, 3000);
    }

    function animateProgress() {
        let width = 0;
        const interval = setInterval(function() {
            width += 2;
            $('.bcr-progress-fill').css('width', width + '%');
            if (width >= 100) {
                clearInterval(interval);
                width = 0;
                setTimeout(animateProgress, 100);
            }
        }, 50);
    }

    function performQuickAction(type, action) {
        const button = $('#quick-' + action + '-' + type);
        const originalText = button.html();
        
        button.prop('disabled', true).html('<span class="dashicons dashicons-update spin"></span> Processing...');
        
        const ajaxAction = action === 'delete' ? 'bcr_delete_comments' : 'bcr_export_comments';
        
        $.ajax({
            url: bcr_ajax.ajax_url,
            type: 'POST',
            data: {
                action: ajaxAction,
                comment_type: type,
                nonce: bcr_ajax.nonce
            },
            success: function(response) {
                button.prop('disabled', false).html(originalText);
                
                if (response.success) {
                    showNotification(response.data.message, 'success');
                    
                    if (action === 'export') {
                        // Create download link for export
                        const downloadLink = $('<a>')
                            .attr('href', response.data.file_url)
                            .attr('download', response.data.filename)
                            .text('Download CSV')[0];
                        downloadLink.click();
                    } else {
                        // Refresh page after delete
                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    }
                } else {
                    showNotification(bcr_ajax.messages.error, 'error');
                }
            },
            error: function() {
                button.prop('disabled', false).html(originalText);
                showNotification(bcr_ajax.messages.error, 'error');
            }
        });
    }

    // Add spinning animation class
    $('<style>')
        .prop('type', 'text/css')
        .html(`
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            .spin {
                animation: spin 1s linear infinite;
            }
        `)
        .appendTo('head');
});
