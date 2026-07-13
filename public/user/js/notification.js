// Notification System - notifications.js

(function($) {
    'use strict';

    const NotificationManager = {
        
        // Initialize notification system
        init: function() {
            this.loadNotifications();
            this.bindEvents();
            this.startPolling(); // Auto refresh every 30 seconds
        },

        // Load notifications from server
        loadNotifications: function() {
            $.ajax({
                url: '/notifications',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        NotificationManager.renderNotifications(response.notifications);
                        NotificationManager.updateBadge(response.unread_count);
                    }
                },
                error: function() {
                    NotificationManager.showError();
                }
            });
        },

        // Render notifications in dropdown
        renderNotifications: function(notifications) {
            const container = $('#notifications-list');
            container.empty();

            if (notifications.length === 0) {
                const emptyTemplate = $('#no-notifications-template').html();
                container.append(emptyTemplate);
                return;
            }

            notifications.forEach(function(notification) {
                const item = NotificationManager.createNotificationItem(notification);
                container.append(item);
            });
        },

        // Create single notification item
        createNotificationItem: function(notification) {
            const template = $('#notification-template').html();
            const $item = $(template);

            $item.attr('data-id', notification.id);
            $item.find('.notification-icon').attr('class', 'notification-icon me-2 mt-1 ' + notification.icon);
            $item.find('.notification-title').text(notification.title);
            $item.find('.notification-message').text(notification.message);
            $item.find('.notification-time').text(NotificationManager.formatTime(notification.created_at));

            // Add unread class
            if (!notification.is_read) {
                $item.addClass('unread');
            }

            // Set link
            if (notification.link) {
                $item.find('.notification-link').attr('href', notification.link);
            } else {
                $item.find('.notification-link').attr('href', '#');
            }

            return $item;
        },

        // Update notification badge
        updateBadge: function(count) {
            const badge = $('#notification-badge');
            
            if (count > 0) {
                badge.text(count > 99 ? '99+' : count).show();
            } else {
                badge.hide();
            }
        },

        // Format timestamp
        formatTime: function(timestamp) {
            const date = new Date(timestamp);
            const now = new Date();
            const diff = Math.floor((now - date) / 1000); // seconds

            if (diff < 60) return 'Just now';
            if (diff < 3600) return Math.floor(diff / 60) + ' min ago';
            if (diff < 86400) return Math.floor(diff / 3600) + ' hours ago';
            if (diff < 604800) return Math.floor(diff / 86400) + ' days ago';
            
            return date.toLocaleDateString();
        },

        // Show error message
        showError: function() {
            const container = $('#notifications-list');
            container.html(`
                <li class="text-center text-danger py-4">
                    <i class="bi bi-exclamation-triangle fs-3"></i>
                    <p class="mb-0 mt-2">Failed to load notifications</p>
                </li>
            `);
        },

        // Bind all events
        bindEvents: function() {
            
            // Mark single notification as read
            $(document).on('click', '.notification-link', function(e) {
                const $item = $(this).closest('.notification-item');
                const notificationId = $item.data('id');
                const link = $(this).attr('href');

                if ($item.hasClass('unread')) {
                    NotificationManager.markAsRead(notificationId);
                }

                // If link is #, prevent default
                if (link === '#' || !link) {
                    e.preventDefault();
                }
            });

            // Delete single notification
            $(document).on('click', '.delete-notification', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const $item = $(this).closest('.notification-item');
                const notificationId = $item.data('id');
                
                NotificationManager.deleteNotification(notificationId, $item);
            });

            // Mark all as read
            $('#mark-all-read').on('click', function(e) {
                e.preventDefault();
                NotificationManager.markAllAsRead();
            });

            // Clear all notifications
            $('#clear-all-notifications').on('click', function(e) {
                e.preventDefault();
                
                if (confirm('Are you sure you want to clear all notifications?')) {
                    NotificationManager.clearAll();
                }
            });

            // Reload on dropdown open
            $('#notificationDropdown').on('click', function() {
                NotificationManager.loadNotifications();
            });
        },

        // Mark single notification as read
        markAsRead: function(id) {
            $.ajax({
                url: '/notifications/' + id + '/mark-as-read',
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function() {
                    $('[data-id="' + id + '"]').removeClass('unread');
                    NotificationManager.updateUnreadCount();
                }
            });
        },

        // Mark all as read
        markAllAsRead: function() {
            $.ajax({
                url: '/notifications/mark-all-read',
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function() {
                    $('.notification-item').removeClass('unread');
                    NotificationManager.updateBadge(0);
                    toastr.success('All notifications marked as read');
                }
            });
        },

        // Delete single notification
        deleteNotification: function(id, $item) {
            $.ajax({
                url: '/notifications/' + id,
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function() {
                    $item.fadeOut(300, function() {
                        $(this).remove();
                        
                        // Check if empty
                        if ($('#notifications-list .notification-item').length === 0) {
                            const emptyTemplate = $('#no-notifications-template').html();
                            $('#notifications-list').html(emptyTemplate);
                        }
                        
                        NotificationManager.updateUnreadCount();
                    });
                }
            });
        },

        // Clear all notifications
        clearAll: function() {
            $.ajax({
                url: '/notifications/clear-all',
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function() {
                    const emptyTemplate = $('#no-notifications-template').html();
                    $('#notifications-list').html(emptyTemplate);
                    NotificationManager.updateBadge(0);
                    toastr.success('All notifications cleared');
                }
            });
        },

        // Update unread count only
        updateUnreadCount: function() {
            $.ajax({
                url: '/notifications/unread-count',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        NotificationManager.updateBadge(response.count);
                    }
                }
            });
        },

        // Auto refresh notifications every 30 seconds
        startPolling: function() {
            setInterval(function() {
                NotificationManager.updateUnreadCount();
            }, 30000); // 30 seconds
        }

    };

    // Initialize on document ready
    $(document).ready(function() {
        NotificationManager.init();
    });

})(jQuery);