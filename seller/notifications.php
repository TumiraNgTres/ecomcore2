<?php require_once('header.php'); ?>

<section class="content-header">
    <h1>All Notifications</h1>
    <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Notifications</li>
    </ol>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title">Recent Notifications</h3>
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-default btn-sm" id="pageMarkAllReadBtn">
                            <i class="fa fa-check"></i> Mark all as read
                        </button>
                    </div>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                        <table class="table no-margin table-hover" id="notificationsTable">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">Icon</th>
                                    <th>Notification</th>
                                    <th style="width: 150px;">Date</th>
                                    <th style="width: 100px;">Status</th>
                                </tr>
                            </thead>
                            <tbody id="notificationsPageList">
                                <tr>
                                    <td colspan="5" class="text-center">Loading notifications...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="box-footer clearfix">
                    <ul class="pagination pagination-sm no-margin pull-right" id="notificationsPagination">
                        <!-- Pagination will be loaded via JS -->
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
#notificationsTable tr.unread {
    background-color: #f4faf6;
    font-weight: 500;
}
#notificationsTable .notif-icon-circle {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: center;
}
#notificationsTable .notif-title {
    display: block;
    font-weight: 600;
    color: #333;
}
#notificationsTable .notif-message {
    font-size: 13px;
    color: #666;
}
</style>

<?php require_once('footer.php'); ?>

<script>
$(document).ready(function() {
    let currentPage = 1;
    const limit = 20;

    function loadNotifications(page = 1) {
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
                    renderNotifications(response.notifications);
                } else {
                    document.getElementById('notificationsPageList').innerHTML = '<tr><td colspan="5" class="text-center text-danger">Error: ' + (response.message || 'Unknown error') + '</td></tr>';
                }
            },
            error: function(xhr, status, error) {
                document.getElementById('notificationsPageList').innerHTML = '<tr><td colspan="5" class="text-center text-danger">Failed to load notifications. Please try again later.</td></tr>';
                console.error('AJAX Error:', status, error);
            }
        });
    }

    function renderNotifications(notifications) {
        const tbody = document.getElementById('notificationsPageList');
        tbody.innerHTML = '';

        if (notifications.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center">No notifications found</td></tr>';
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
                    <a href="${notif.link || '#'}" class="notif-link" data-id="${notif.id}">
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
                <td>
                    ${!notif.is_read ? '<button class="btn btn-xs btn-default mark-read-btn" data-id="' + notif.id + '">Mark Read</button>' : ''}
                </td>
            `;
            tbody.appendChild(tr);
        });
    }

    $(document).on('click', '.mark-read-btn, .notif-link', function(e) {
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
                        $tr.find('.mark-read-btn').remove();
                        
                        const currentBadge = $('#notificationBadge');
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

    $('#pageMarkAllReadBtn').on('click', function() {
        $.ajax({
            url: 'notification-mark-read.php',
            type: 'POST',
            data: { action: 'mark_all_read' },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    loadNotifications(currentPage);
                    $('#notificationBadge').hide();
                }
            }
        });
    });

    loadNotifications();
});
</script>
