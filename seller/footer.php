		</div>

	</div>

	<script src="../admin/js/jquery-2.2.4.min.js"></script>
	<script src="../admin/js/bootstrap.min.js"></script>
	<script>
		if ($.fn.tooltip) {
			$.fn.bootstrapTooltip = $.fn.tooltip;
		}
	</script>
	<script src="https://cdn.datatables.net/2.0.0/js/dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/2.0.0/js/dataTables.bootstrap.min.js"></script>
	<script src="../admin/js/select2.full.min.js"></script>
	<!-- <script src="../admin/js/jquery.inputmask.js"></script>
	<script src="../admin/js/jquery.inputmask.date.extensions.js"></script>
	<script src="../admin/js/jquery.inputmask.extensions.js"></script> -->
	<script src="../admin/js/moment.min.js"></script>
	<script src="../admin/js/bootstrap-datepicker.js"></script>
	<script src="../admin/js/icheck.min.js"></script>
	<script src="../admin/js/fastclick.js"></script>
	<script src="../admin/js/jquery.sparkline.min.js"></script>
	<script src="../admin/js/jquery.slimscroll.min.js"></script>
	<script src="../admin/js/jquery.fancybox.pack.js"></script>
	<script src="../admin/js/jscolor.js"></script>
	<script src="../admin/js/on-off-switch.js"></script>
    <script src="../admin/js/on-off-switch-onload.js"></script>
    <script src="../admin/js/clipboard.min.js"></script>
<!-- <script src="../admin/js/demo.js"></script> -->
	<script src="../admin/js/summernote.js"></script>
	<script>
		if ($.fn.bootstrapTooltip) {
			$.fn.tooltip = $.fn.bootstrapTooltip;
		}
	</script>
	<script>
	// Ensure tooltip plugin exists for AdminLTE
	if (!$.fn.tooltip) {
		if ($.fn.bootstrapTooltip) {
			$.fn.tooltip = $.fn.bootstrapTooltip;
		} else {
			$.fn.tooltip = function() { return this; };
		}
	}
	</script>
	<script src="../admin/js/app.min.js"></script>

	<script>
		$(document).ready(function() {
	        $('#editor1').summernote({
	        	height: 300
	        });
	        $('#editor2').summernote({
	        	height: 300
	        });
	        $('#editor3').summernote({
	        	height: 300
	        });
	        $('#editor4').summernote({
	        	height: 300
	        });
	        $('#editor5').summernote({
	        	height: 300
	        });
	    });
		$(".top-cat").on('change',function(){
			var id=$(this).val();
			var dataString = 'id='+ id;
			
			if(id == '') {
				// If no top category selected, reset both mid and end categories
				$(".mid-cat").html('<option value="">Select Mid Level Category</option>');
				$(".end-cat").html('<option value="">Select End Level Category</option>');
				$(".mid-cat").select2({
					placeholder: "Select Mid Level Category",
					allowClear: true
				});
				$(".end-cat").select2({
					placeholder: "Select End Level Category", 
					allowClear: true
				});
			} else {
				// Load mid categories and reset end category
				$.ajax
				({
					type: "POST",
					url: "get-mid-category.php",
					data: dataString,
					cache: false,
					success: function(html)
					{
						$(".mid-cat").html(html);
						$(".mid-cat").select2({
							placeholder: "Select Mid Level Category",
							allowClear: true
						});
						
						// Reset end category when top category changes
						$(".end-cat").html('<option value="">Select End Level Category</option>');
						$(".end-cat").select2({
							placeholder: "Select End Level Category",
							allowClear: true
						});
					}
				});
			}
		});
		
		$(".mid-cat").on('change',function(){
			var id=$(this).val();
			var dataString = 'id='+ id;
			
			if(id == '') {
				// If no mid category selected, reset end category
				$(".end-cat").html('<option value="">Select End Level Category</option>');
				$(".end-cat").select2({
					placeholder: "Select End Level Category",
					allowClear: true
				});
			} else {
				// Load end categories
				$.ajax
				({
					type: "POST",
					url: "get-end-category.php",
					data: dataString,
					cache: false,
					success: function(html)
					{
						$(".end-cat").html(html);
						$(".end-cat").select2({
							placeholder: "Select End Level Category",
							allowClear: true
						});
					}
				});
			}
		});
	</script>

	<script>
	  $(function () {

	    //Initialize Select2 Elements
	    $(".select2").select2();

	    //Datemask dd/mm/yyyy
	    //$("#datemask").inputmask("dd-mm-yyyy", {"placeholder": "dd-mm-yyyy"});
	    //Datemask2 mm/dd/yyyy
	    //$("#datemask2").inputmask("mm-dd-yyyy", {"placeholder": "mm-dd-yyyy"});
	    //Money Euro
	    //$("[data-mask]").inputmask();

	    //Date picker
	    $('#datepicker').datepicker({
	      autoclose: true,
	      format: 'dd-mm-yyyy',
	      todayBtn: 'linked',
	    });

	    $('#datepicker1').datepicker({
	      autoclose: true,
	      format: 'dd-mm-yyyy',
	      todayBtn: 'linked',
	    });

	    //iCheck for checkbox and radio inputs
	    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
	      checkboxClass: 'icheckbox_minimal-blue',
	      radioClass: 'iradio_minimal-blue'
	    });
	    //Red color scheme for iCheck
	    $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
	      checkboxClass: 'icheckbox_minimal-red',
	      radioClass: 'iradio_minimal-red'
	    });
	    //Flat red color scheme for iCheck
	    $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
	      checkboxClass: 'icheckbox_flat-green',
	      radioClass: 'iradio_flat-green'
	    });



	    if ($('#example1').length) {
	        $("#example1").DataTable();
	    }
	    if ($('#example2').length) {
	        $('#example2').DataTable({
	            "paging": true,
	            "lengthChange": false,
	            "searching": false,
	            "ordering": true,
	            "info": true,
	            "autoWidth": false
	        });
	    }

	    $('#confirm-delete').on('show.bs.modal', function(e) {
	   $(this).find('.btn-ok').attr('href', $(e.relatedTarget).data('href'));
	    });
		
		$('#confirm-approve').on('show.bs.modal', function(e) {
	      $(this).find('.btn-ok').attr('href', $(e.relatedTarget).data('href'));
	    });

		$('#confirm-reject').on('show.bs.modal', function(e) {
	      $(this).find('.btn-ok').attr('href', $(e.relatedTarget).data('href'));
	    });
 
	  });

		function confirmDelete()
	    {
	        return confirm("Are you sure want to delete this data?");
	    }
	    function confirmActive()
	    {
	        return confirm("Are you sure want to Active?");
	    }
	    function confirmInactive()
	    {
	        return confirm("Are you sure want to Inactive?");
	    }

	</script>

	<script type="text/javascript">
		function showDiv(elem){
			if(elem.value == 0) {
		      	document.getElementById('photo_div').style.display = "none";
		      	document.getElementById('icon_div').style.display = "none";
		   	}
		   	if(elem.value == 1) {
		      	document.getElementById('photo_div').style.display = "block";
		      	document.getElementById('photo_div_existing').style.display = "block";
		      	document.getElementById('icon_div').style.display = "none";
		   	}
		   	if(elem.value == 2) {
		      	document.getElementById('photo_div').style.display = "none";
		      	document.getElementById('photo_div_existing').style.display = "none";
		      	document.getElementById('icon_div').style.display = "block";
		   	}
		}
		function showContentInputArea(elem){
		   if(elem.value == 'Full Width Page Layout') {
		      	document.getElementById('showPageContent').style.display = "block";
		   } else {
		   		document.getElementById('showPageContent').style.display = "none";
		   }
		}
	</script>

	<script type="text/javascript">

        $(document).ready(function () {

            $("#btnAddNew").click(function () {

		        var rowNumber = $("#ProductTable tbody tr").length;

		        var trNew = "";              

		        var addLink = "<div class=\"upload-btn" + rowNumber + "\"><input type=\"file\" name=\"photo[]\"  style=\"margin-bottom:5px;\"></div>";
		           
		        var deleteRow = "<a href=\"javascript:void()\" class=\"Delete btn btn-danger btn-xs\">X</a>";

		        trNew = trNew + "<tr> ";

		        trNew += "<td>" + addLink + "</td>";
		        trNew += "<td style=\"width:28px;\">" + deleteRow + "</td>";

		        trNew = trNew + " </tr>";

		        $("#ProductTable tbody").append(trNew);

		    });

		    $('#ProductTable').delegate('a.Delete', 'click', function () {
		        $(this).parent().parent().fadeOut('slow').remove();
		        return false;
		    });

        });



        var items = [];
        for( i=1; i<=24; i++ ) {
        	items[i] = document.getElementById("tabField"+i);
        }

        if (items[1]) {
		    items[1].style.display = 'block';
		    items[2].style.display = 'block';
		    items[3].style.display = 'block';
		    items[4].style.display = 'none';

		    items[5].style.display = 'block';
		    items[6].style.display = 'block';
		    items[7].style.display = 'block';
		    items[8].style.display = 'none';

		    items[9].style.display = 'block';
		    items[10].style.display = 'block';
		    items[11].style.display = 'block';
		    items[12].style.display = 'none';

		    items[13].style.display = 'block';
		    items[14].style.display = 'block';
		    items[15].style.display = 'block';
		    items[16].style.display = 'none';

		    items[17].style.display = 'block';
		    items[18].style.display = 'block';
		    items[19].style.display = 'block';
		    items[20].style.display = 'none';

		    items[21].style.display = 'block';
		    items[22].style.display = 'block';
		    items[23].style.display = 'block';
		    items[24].style.display = 'none';
        }

		function funcTab1(elem) {
			var txt = elem.value;
			if(txt == 'Image Advertisement') {
				items[1].style.display = 'block';
		       	items[2].style.display = 'block';
		       	items[3].style.display = 'block';
		       	items[4].style.display = 'none';
			} 
			if(txt == 'Adsense Code') {
				items[1].style.display = 'none';
		       	items[2].style.display = 'none';
		       	items[3].style.display = 'none';
		       	items[4].style.display = 'block';
			}
		};

		function funcTab2(elem) {
			var txt = elem.value;
			if(txt == 'Image Advertisement') {
				items[5].style.display = 'block';
		       	items[6].style.display = 'block';
		       	items[7].style.display = 'block';
		       	items[8].style.display = 'none';
			} 
			if(txt == 'Adsense Code') {
				items[5].style.display = 'none';
		       	items[6].style.display = 'none';
		       	items[7].style.display = 'none';
		       	items[8].style.display = 'block';
			}
		};

		function funcTab3(elem) {
			var txt = elem.value;
			if(txt == 'Image Advertisement') {
				items[9].style.display = 'block';
		       	items[10].style.display = 'block';
		       	items[11].style.display = 'block';
		       	items[12].style.display = 'none';
			} 
			if(txt == 'Adsense Code') {
				items[9].style.display = 'none';
		       	items[10].style.display = 'none';
		       	items[11].style.display = 'none';
		       	items[12].style.display = 'block';
			}
		};

		function funcTab4(elem) {
			var txt = elem.value;
			if(txt == 'Image Advertisement') {
				items[13].style.display = 'block';
		       	items[14].style.display = 'block';
		       	items[15].style.display = 'block';
		       	items[16].style.display = 'none';
			} 
			if(txt == 'Adsense Code') {
				items[13].style.display = 'none';
		       	items[14].style.display = 'none';
		       	items[15].style.display = 'none';
		       	items[16].style.display = 'block';
			}
		};

		function funcTab5(elem) {
			var txt = elem.value;
			if(txt == 'Image Advertisement') {
				items[17].style.display = 'block';
		       	items[18].style.display = 'block';
		       	items[19].style.display = 'block';
		       	items[20].style.display = 'none';
			} 
			if(txt == 'Adsense Code') {
				items[17].style.display = 'none';
		       	items[18].style.display = 'none';
		       	items[19].style.display = 'none';
		       	items[20].style.display = 'block';
			}
		};

		function funcTab6(elem) {
			var txt = elem.value;
			if(txt == 'Image Advertisement') {
				items[21].style.display = 'block';
		       	items[22].style.display = 'block';
		       	items[23].style.display = 'block';
		       	items[24].style.display = 'none';
			} 
			if(txt == 'Adsense Code') {
				items[21].style.display = 'none';
		       	items[22].style.display = 'none';
		       	items[23].style.display = 'none';
		       	items[24].style.display = 'block';
			}
		};



        
    </script>

	<script>
	$(document).ready(function() {
		$('select[name="action_type"]').change(function() {
			if ($(this).val() == 'email') {
				$('#emailActionConfig').show();
			} else {
				$('#emailActionConfig').hide();
			}
		});
	});
	</script>

<!-- Notification System Styles -->
<style>
/* Notification Bell */
.notifications-menu > a {
	position: relative;
	padding: 15px 12px;
}
.notifications-menu > a .fa-bell {
	font-size: 18px;
	color: #fff;
}
.notification-badge {
	position: absolute;
	top: 8px;
	right: 5px;
	font-size: 10px;
	padding: 2px 5px;
	min-width: 18px;
	text-align: center;
	border-radius: 10px;
	animation: pulse 2s infinite;
}
@keyframes pulse {
	0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
	70% { box-shadow: 0 0 0 6px rgba(220, 53, 69, 0); }
	100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
}
/* Notification Dropdown */
.notification-dropdown {
	width: 320px;
	padding: 0;
	margin: 0;
	border-radius: 4px;
	box-shadow: 0 5px 15px rgba(0,0,0,0.15);
}
.notification-dropdown .header {
	padding: 10px 15px;
	background: #f7f7f7;
	border-bottom: 1px solid #ddd;
	font-weight: bold;
	display: flex;
	justify-content: space-between;
	align-items: center;
}
.notification-dropdown .header a {
	color: #008d4c;
	font-weight: normal;
}
.notification-dropdown .header a:hover {
	text-decoration: underline;
}
.notification-list {
	max-height: 300px;
	overflow-y: auto;
	padding: 0;
	margin: 0;
	list-style: none;
}
.notification-list > li {
	border-bottom: 1px solid #f0f0f0;
}
.notification-list > li:last-child {
	border-bottom: none;
}
.notification-list > li > a {
	display: flex;
	padding: 10px 15px;
	color: #333;
	text-decoration: none;
	transition: background 0.2s;
}
.notification-list > li > a:hover {
	background: #f8f9fa;
}
.notification-list > li.unread > a {
	background: #e8f4ec;
}
.notification-list .notif-icon {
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
.notification-list .notif-icon i {
	font-size: 16px;
}
.notification-list .notif-content {
	flex: 1;
	min-width: 0;
}
.notification-list .notif-title {
	font-weight: 600;
	font-size: 13px;
	margin-bottom: 2px;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
}
.notification-list .notif-message {
	font-size: 12px;
	color: #666;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
}
.notification-list .notif-time {
	font-size: 11px;
	color: #999;
	margin-top: 3px;
}
.notification-empty a {
	justify-content: center;
	color: #999;
	font-style: italic;
}
</style>

<!-- Notification System JavaScript -->
<script>
$(document).ready(function() {
	// Notification polling interval (30 seconds)
	var POLL_INTERVAL = 30000;
	var notificationPolling;
	
	// Fetch notifications
	function fetchNotifications() {
		$.ajax({
			url: 'notification-fetch.php',
			type: 'GET',
			dataType: 'json',
			success: function(response) {
				if (response.success) {
					updateNotificationUI(response.notifications, response.unread_count);
				}
			},
			error: function() {
				console.log('Failed to fetch notifications');
			}
		});
	}
	
	// Update notification UI
	function updateNotificationUI(notifications, unreadCount) {
		var $badge = $('#notificationBadge');
		var $list = $('#notificationList');
		
		// Update badge
		if (unreadCount > 0) {
			$badge.text(unreadCount > 99 ? '99+' : unreadCount).show();
		} else {
			$badge.hide();
		}
		
		// Update list
		$list.empty();
		
		if (notifications.length === 0) {
			$list.append('<li class="notification-empty"><a href="#">No notifications</a></li>');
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
	$(document).on('click', '.notification-list > li:not(.notification-empty) > a', function(e) {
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
						var currentCount = parseInt($('#notificationBadge').text()) || 0;
						if (currentCount > 1) {
							$('#notificationBadge').text(currentCount - 1);
						} else {
							$('#notificationBadge').hide();
						}
					}
				}
			});
		}
	});
	
	// Mark all as read
	$('#markAllReadBtn').on('click', function(e) {
		e.preventDefault();
		e.stopPropagation();
		
		$.ajax({
			url: 'notification-mark-read.php',
			type: 'POST',
			data: { action: 'mark_all_read' },
			dataType: 'json',
			success: function(response) {
				if (response.success) {
					$('.notification-list > li').removeClass('unread');
					$('#notificationBadge').hide();
				}
			}
		});
	});
	
	// Fetch on dropdown open
	$('#notificationDropdown').on('show.bs.dropdown', function() {
		fetchNotifications();
	});
	
	// Initial fetch
	fetchNotifications();
	
	// Start polling
	notificationPolling = setInterval(fetchNotifications, POLL_INTERVAL);
});
</script>

<!-- Update unread message count badge for seller -->
<script>
function updateSellerMessageBadge() {
    fetch('message-unread-count.php')
        .then(response => response.json())
        .then(data => {
            const badge = document.getElementById('sellerMessageBadge');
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
updateSellerMessageBadge();

// Update badge every 10 seconds
setInterval(updateSellerMessageBadge, 10000);
</script>

</body>
</html>
