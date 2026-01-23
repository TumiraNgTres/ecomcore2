<?php require_once('header.php'); ?>

<?php
if(!isset($_SESSION['customer'])) {
    header('location: login.php');
    exit;
}
?>

<div class="page-banner" style="background-image: url(assets/uploads/<?php echo $before_head; ?>);">
    <div class="inner">
        <h1>Notifications</h1>
    </div>
</div>

<div class="page">
    <div class="container">
        <div class="row">            
            <div class="col-md-12">
                <?php require_once('customer-sidebar.php'); ?>
            </div>
            <div class="col-md-12">
                <div class="user-content">
                    <div class="row">
                        <div class="col-md-12">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                                <h3 style="margin-top: 0;">Recent Notifications</h3>
                                <button type="button" class="btn btn-danger btn-sm" id="customerPageMarkAllReadBtn">
                                    <i class="fa fa-check"></i> Mark all as read
                                </button>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="customerNotificationsTable">
                                    <thead>
                                        <tr>
                                            <th style="width: 50px;">Icon</th>
                                            <th>Notification</th>
                                            <th style="width: 150px;">Date</th>
                                            <th style="width: 100px;">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="customerNotificationsPageList">
                                        <tr>
                                            <td colspan="4" class="text-center">Loading notifications...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="pagination-container" style="text-align: right; margin-top: 20px;">
                                <ul class="pagination pagination-sm" id="customerNotificationsPagination">
                                    <!-- Pagination logic -->
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
#customerNotificationsTable tr.unread {
    background-color: #fff8f8;
    font-weight: 500;
}
#customerNotificationsTable .notif-icon-circle {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: center;
}
#customerNotificationsTable .notif-title {
    display: block;
    font-weight: 600;
    color: #e74c3c;
}
#customerNotificationsTable .notif-message {
    font-size: 13px;
    color: #666;
}
#customerNotificationsTable .notif-link-item {
    text-decoration: none;
}
#customerNotificationsTable .notif-link-item:hover .notif-title {
    text-decoration: underline;
}
</style>

<?php require_once('footer.php'); ?>

<script>
$(document).ready(function() {
    let currentPage = 1;
    const limit = 20;

    function loadCustomerNotifications(page = 1) {
        currentPage = page;
        const offset = (page - 1) * limit;
        
        $.ajax({
            url: 'notification-fetch.php',
            type: 'GET',
            data: { 
                action: 'fetch',
                limit: limit,
                offset: offset
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    renderCustomerNotifications(response.notifications);
                } else {
                    document.getElementById('customerNotificationsPageList').innerHTML = '<tr><td colspan="4" class="text-center text-danger">Error: ' + (response.message || 'Unknown error') + '</td></tr>';
                }
            },
            error: function(xhr, status, error) {
                document.getElementById('customerNotificationsPageList').innerHTML = '<tr><td colspan="4" class="text-center text-danger">Failed to load notifications. Please try again later.</td></tr>';
                console.error('AJAX Error:', status, error);
            }
        });
    }

    function renderCustomerNotifications(notifications) {
        const tbody = document.getElementById('customerNotificationsPageList');
        tbody.innerHTML = '';

        if (notifications.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center">No notifications found</td></tr>';
            return;
        }

        notifications.forEach(notif => {
            const tr = document.createElement('tr');
            if (!notif.is_read) tr.className = 'unread';
            tr.setAttribute('data-id', notif.id);

            tr.innerHTML = `
                <td>
                    <div class="notif-icon-circle">
                        <i class="fa ${notif.icon}"></i>
                    </div>
                </td>
                <td>
                    <a href="${notif.link || '#'}" class="notif-link-item" data-id="${notif.id}">
                        <span class="notif-title">${notif.title}</span>
                        <span class="notif-message">${notif.message}</span>
                    </a>
                </td>
                <td><span class="text-muted">${notif.time_ago}</span></td>
                <td>
                    <span class="label ${notif.is_read ? 'label-default' : 'label-danger'}">
                        ${notif.is_read ? 'Read' : 'Unread'}
                    </span>
                </td>
            `;
            tbody.appendChild(tr);
        });
    }

    $(document).on('click', '.notif-link-item', function(e) {
        const id = $(this).data('id');
        const $tr = $(this).closest('tr');
        
        if ($tr.hasClass('unread')) {
            $.ajax({
                url: 'notification-mark-read.php',
                type: 'POST',
                data: { notification_id: id, action: 'mark_read' },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $tr.removeClass('unread');
                        $tr.find('.label').removeClass('label-danger').addClass('label-default').text('Read');
                        
                        const currentBadge = $('#customerNotificationBadge');
                        const count = parseInt(currentBadge.text()) || 0;
                        if (count > 1) {
                            currentBadge.text(count - 1);
                        } else {
                            currentBadge.hide();
                        }
                    }
                }
            });
        }
    });

    $('#customerPageMarkAllReadBtn').on('click', function() {
        $.ajax({
            url: 'notification-mark-read.php',
            type: 'POST',
            data: { action: 'mark_all_read' },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    loadCustomerNotifications(currentPage);
                    $('#customerNotificationBadge').hide();
                }
            }
        });
    });

    loadCustomerNotifications();
});
</script>
