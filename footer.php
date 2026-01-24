<?php
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row)
{
	$footer_about = $row['footer_about'];
	$contact_email = $row['contact_email'];
	$contact_phone = $row['contact_phone'];
	$contact_address = $row['contact_address'];
	$footer_copyright = $row['footer_copyright'];
	$total_recent_post_footer = $row['total_recent_post_footer'];
    $total_popular_post_footer = $row['total_popular_post_footer'];
    $newsletter_on_off = $row['newsletter_on_off'];
    $before_body = $row['before_body'];
}
?>


<?php if($newsletter_on_off == 1): ?>
<section class="home-newsletter">
	<div class="container">
		<div class="row">
			<div class="col-md-6 col-md-offset-3">
				<div class="single">
					<?php
			if(isset($_POST['form_subscribe']))
			{
				$csrf->verifyRequest();

				if(empty($_POST['email_subscribe'])) 
			    {
			        $valid = 0;
			        $error_message1 .= LANG_VALUE_131;
			    }
			    else
			    {
			    	if (filter_var($_POST['email_subscribe'], FILTER_VALIDATE_EMAIL) === false)
				    {
				        $valid = 0;
				        $error_message1 .= LANG_VALUE_134;
				    }
				    else
				    {
				    	$statement = $pdo->prepare("SELECT * FROM tbl_subscriber WHERE subs_email=?");
				    	$statement->execute(array($_POST['email_subscribe']));
				    	$total = $statement->rowCount();							
				    	if($total)
				    	{
				    		$valid = 0;
				        	$error_message1 .= LANG_VALUE_147;
				    	}
				    	else
				    	{
				    		// Sending email to the requested subscriber for email confirmation
				    		// Getting activation key to send via email. also it will be saved to database until user click on the activation link.
				    		$key = md5(uniqid(rand(), true));

				    		// Getting current date
				    		$current_date = date('Y-m-d');

				    		// Getting current date and time
				    		$current_date_time = date('Y-m-d H:i:s');

				    		// Inserting data into the database
				    		$statement = $pdo->prepare("INSERT INTO tbl_subscriber (subs_email,subs_date,subs_date_time,subs_hash,subs_active) VALUES (?,?,?,?,?)");
				    		$statement->execute(array($_POST['email_subscribe'],$current_date,$current_date_time,$key,0));

				    		// Sending Confirmation Email
				    		$to = $_POST['email_subscribe'];
							$subject = 'Subscriber Email Confirmation';
							
							// Getting the url of the verification link
							$verification_url = BASE_URL.'verify.php?email='.$to.'&key='.$key;

							$message = '
Thanks for your interest to subscribe our newsletter!<br><br>
Please click this link to confirm your subscription:
					'.$verification_url.'<br><br>
This link will be active only for 24 hours.
					';

							$headers = 'From: ' . $contact_email . "\r\n" .
								   'Reply-To: ' . $contact_email . "\r\n" .
								   'X-Mailer: PHP/' . phpversion() . "\r\n" . 
								   "MIME-Version: 1.0\r\n" . 
								   "Content-Type: text/html; charset=ISO-8859-1\r\n";

							// Sending the email
							mail($to, $subject, $message, $headers);

							$success_message1 = LANG_VALUE_136;
				    	}
				    }
			    }
			}
			if($error_message1 != '') {
				echo "<script>alert('".$error_message1."')</script>";
			}
			if($success_message1 != '') {
				echo "<script>alert('".$success_message1."')</script>";
			}
			?>
				<form action="" method="post">
					<?php $csrf->echoInputField(); ?>
					<h2><?php echo LANG_VALUE_93; ?></h2>
					<div class="input-group">
			        	<input type="email" class="form-control" placeholder="<?php echo LANG_VALUE_95; ?>" name="email_subscribe">
			         	<span class="input-group-btn">
			         	<button class="btn btn-theme" type="submit" name="form_subscribe"><?php echo LANG_VALUE_92; ?></button>
			         	</span>
			        </div>
				</div>
				</form>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>




<div class="footer-bottom">
	<div class="container">
		<div class="row">
			<div class="col-md-12 copyright">
				<?php echo $footer_copyright; ?>
			</div>
		</div>
	</div>
</div>


<a href="#" class="scrollup">
	<i class="fa fa-angle-up"></i>
</a>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);                            
foreach ($result as $row) {
    $stripe_public_key = $row['stripe_public_key'];
    $stripe_secret_key = $row['stripe_secret_key'];
}
?>

<script src="assets/js/jquery-2.2.4.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="https://js.stripe.com/v2/"></script>
<script src="assets/js/megamenu.js"></script>
<script src="assets/js/owl.carousel.min.js"></script>
<script src="assets/js/owl.animate.js"></script>
<script src="assets/js/jquery.bxslider.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/rating.js"></script>
<script src="assets/js/jquery.touchSwipe.min.js"></script>
<script src="assets/js/bootstrap-touch-slider.js"></script>
<script src="assets/js/select2.full.min.js"></script>
<script src="assets/js/custom.js"></script>
<script>
	function confirmDelete()
	{
	    return confirm("Sure you want to delete this data?");
	}
	$(document).ready(function () {
		advFieldsStatus = $('#advFieldsStatus').val();

		$('#paypal_form').hide();
		$('#stripe_form').hide();
		$('#bank_form').hide();
		$('#paymongo_form').hide();
		$('#cod_form').hide();

        $('#advFieldsStatus').on('change',function() {
            advFieldsStatus = $('#advFieldsStatus').val();
            if ( advFieldsStatus == '' ) {
            	$('#paypal_form').hide();
				$('#stripe_form').hide();
				$('#bank_form').hide();
            } else if ( advFieldsStatus == 'PayPal' ) {
                	$('#paypal_form').show();
                	$('#stripe_form').hide();
                	$('#bank_form').hide();
                	$('#paymongo_form').hide();
                	$('#cod_form').hide();
            } else if ( advFieldsStatus == 'Stripe' ) {
                	$('#paypal_form').hide();
                	$('#stripe_form').show();
                	$('#bank_form').hide();
                	$('#paymongo_form').hide();
                	$('#cod_form').hide();
            } else if ( advFieldsStatus == 'Bank Deposit' ) {
                	$('#paypal_form').hide();
                	$('#stripe_form').hide();
                	$('#bank_form').show();
                	$('#paymongo_form').hide();
                	$('#cod_form').hide();
            } else if ( advFieldsStatus == 'Cash on Delivery' ) {
            	$('#paypal_form').hide();
                	$('#stripe_form').hide();
                	$('#bank_form').hide();
                	$('#paymongo_form').hide();
                	$('#cod_form').show();
            } else if ( advFieldsStatus == 'PayMongo' ) {
            	$('#paypal_form').hide();
                	$('#stripe_form').hide();
                	$('#bank_form').hide();
                	$('#paymongo_form').show();
                	$('#cod_form').hide();
            }
        });
	});


	$(document).on('submit', '#stripe_form', function () {
        // createToken returns immediately - the supplied callback submits the form if there are no errors
        $('#submit-button').prop("disabled", true);
        $("#msg-container").hide();
        Stripe.card.createToken({
            number: $('.card-number').val(),
            cvc: $('.card-cvc').val(),
            exp_month: $('.card-expiry-month').val(),
            exp_year: $('.card-expiry-year').val()
            // name: $('.card-holder-name').val()
        }, stripeResponseHandler);
        return false;
    });
    Stripe.setPublishableKey('<?php echo $stripe_public_key; ?>');
    function stripeResponseHandler(status, response) {
        if (response.error) {
            $('#submit-button').prop("disabled", false);
            $("#msg-container").html('<div style="color: red;border: 1px solid;margin: 10px 0px;padding: 5px;"><strong>Error:</strong> ' + response.error.message + '</div>');
            $("#msg-container").show();
        } else {
            var form$ = $("#stripe_form");
            var token = response['id'];
            form$.append("<input type='hidden' name='stripeToken' value='" + token + "' />");
            form$.get(0).submit();
        }
    }
</script>

<!-- Customer Notification System Styles -->
<?php if(isset($_SESSION['customer'])): ?>
<style>
/* Customer Notification Bell */
.notification-bell-customer {
	position: relative;
	display: inline-block;
}
.notification-badge-customer {
	position: absolute;
	top: -8px;
	right: -8px;
	background: #e74c3c;
	color: white;
	font-size: 10px;
	padding: 2px 5px;
	min-width: 16px;
	text-align: center;
	border-radius: 10px;
	animation: customerPulse 2s infinite;
}
@keyframes customerPulse {
	0% { box-shadow: 0 0 0 0 rgba(231, 76, 60, 0.7); }
	70% { box-shadow: 0 0 0 6px rgba(231, 76, 60, 0); }
	100% { box-shadow: 0 0 0 0 rgba(231, 76, 60, 0); }
}
/* Customer Notification Dropdown */
.notification-dropdown-customer {
	border-radius: 4px;
	box-shadow: 0 5px 15px rgba(0,0,0,0.15);
}
.notification-list-customer > li {
	border-bottom: 1px solid #f0f0f0;
}
.notification-list-customer > li:last-child {
	border-bottom: none;
}
.notification-list-customer > li > a {
	display: flex;
	padding: 10px 15px;
	color: #333;
	text-decoration: none;
	transition: background 0.2s;
}
.notification-list-customer > li > a:hover {
	background: #f8f9fa;
}
.notification-list-customer > li.unread > a {
	background: #fff3f3;
}
.notification-list-customer .notif-icon {
	width: 36px;
	height: 36px;
	display: flex;
	align-items: center;
	justify-content: center;
	background: #f0f0f0;
	border-radius: 50%;
	margin-right: 12px;
	flex-shrink: 0;
}
.notification-list-customer .notif-icon i {
	font-size: 16px;
}
.notification-list-customer .notif-content {
	flex: 1;
	min-width: 0;
}
.notification-list-customer .notif-title {
	font-weight: 600;
	font-size: 13px;
	margin-bottom: 2px;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
}
.notification-list-customer .notif-message {
	font-size: 12px;
	color: #666;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
}
.notification-list-customer .notif-time {
	font-size: 11px;
	color: #999;
	margin-top: 3px;
}
</style>

<!-- Customer Notification System JavaScript -->
<script>
$(document).ready(function() {
	// Notification polling interval (30 seconds)
	var POLL_INTERVAL = 30000;
	var notificationPolling;
	
	// Fetch notifications
	function fetchCustomerNotifications() {
		$.ajax({
			url: 'notification-fetch.php',
			type: 'GET',
			dataType: 'json',
			success: function(response) {
				if (response.success) {
					updateCustomerNotificationUI(response.notifications, response.unread_count);
				}
			},
			error: function() {
				console.log('Failed to fetch customer notifications');
			}
		});
	}
	
	// Update notification UI
	function updateCustomerNotificationUI(notifications, unreadCount) {
		var $badge = $('#customerNotificationBadge');
		var $list = $('#customerNotificationList');
		
		// Update badge
		if (unreadCount > 0) {
			$badge.text(unreadCount > 99 ? '99+' : unreadCount).show();
		} else {
			$badge.hide();
		}
		
		// Update list
		$list.empty();
		
		if (notifications.length === 0) {
			$list.append('<li class="notification-empty-customer"><a href="#" style="display: block; padding: 15px; text-align: center; color: #999; font-style: italic;">No notifications</a></li>');
		} else {
			notifications.forEach(function(notif) {
				var unreadClass = !notif.is_read ? 'unread' : '';
				var html = '<li class="' + unreadClass + '" data-id="' + notif.id + '">' +
					'<a href="' + (notif.link || '#') + '">' +
						'<div class="notif-icon"><i class="fa ' + notif.icon + '"></i></div>' +
						'<div class="notif-content">' +
							'<div class="notif-title">' + notif.title + '</div>' +
							'<div class="notif-message">' + notif.message + '</div>' +
							'<div class="notif-time"><i class="fa fa-clock-o"></i> ' + notif.time_ago + '</div>' +
						'</div>' +
					'</a>' +
				'</li>';
				$list.append(html);
			});
		}
	}
	
	// Mark notification as read when clicked
	$(document).on('click', '.notification-list-customer > li:not(.notification-empty-customer) > a', function(e) {
		var $li = $(this).parent();
		var notifId = $li.data('id');
		
		if ($li.hasClass('unread')) {
			$.ajax({
				url: 'notification-mark-read.php',
				type: 'POST',
				data: { notification_id: notifId, action: 'mark_read' },
				dataType: 'json',
				success: function(response) {
					if (response.success) {
						$li.removeClass('unread');
						var currentCount = parseInt($('#customerNotificationBadge').text()) || 0;
						if (currentCount > 1) {
							$('#customerNotificationBadge').text(currentCount - 1);
						} else {
							$('#customerNotificationBadge').hide();
						}
					}
				}
			});
		}
	});
	
	// Mark all as read
	$('#customerMarkAllReadBtn').on('click', function(e) {
		e.preventDefault();
		e.stopPropagation();
		
		$.ajax({
			url: 'notification-mark-read.php',
			type: 'POST',
			data: { action: 'mark_all_read' },
			dataType: 'json',
			success: function(response) {
				if (response.success) {
					$('.notification-list-customer > li').removeClass('unread');
					$('#customerNotificationBadge').hide();
				}
			}
		});
	});
	
	// Initial fetch
	fetchCustomerNotifications();
	
	// Start polling
	notificationPolling = setInterval(fetchCustomerNotifications, POLL_INTERVAL);
});
</script>
<?php endif; ?>

<?php echo $before_body; ?>
<!-- Update unread message count badge -->
<?php if(isset($_SESSION['customer'])): ?>
<script>
function updateMessageBadge() {
    fetch('message-unread-count.php')
        .then(response => response.json())
        .then(data => {
            const badge = document.getElementById('customerMessageBadge');
            if (badge && data.count > 0) {
                badge.textContent = data.count;
                badge.style.display = 'inline-block';
            } else if (badge) {
                badge.style.display = 'none';
            }
        })
        .catch(error => console.error('Error updating message badge:', error));
}

// Update badge on page load
updateMessageBadge();

// Update badge every 10 seconds
setInterval(updateMessageBadge, 10000);
</script>
<?php endif; ?>

<?php echo CaptchaVerify::getScript(); ?>

</body>
</html>