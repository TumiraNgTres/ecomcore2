		</div>

	</div>

	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
	<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js"></script>
	<script src="https://cdn.datatables.net/2.0.0/js/dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/2.0.0/js/dataTables.bootstrap.min.js"></script>







	<script src="js/jquery.fancybox.pack.js"></script>
	<script src="js/jscolor.js"></script>
	<script src="js/on-off-switch.js"></script>
    <script src="js/on-off-switch-onload.js"></script>
    <script src="js/clipboard.min.js"></script>
		

			<script src="js/summernote.js"></script>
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
				<script src="js/jquery.slimscroll.min.js"></script>
				<script src="js/select2.full.min.js"></script>
			<!-- iCheck plugin for custom checkboxes and radios (CSS now in header.php) -->
			<script src="https://cdnjs.cloudflare.com/ajax/libs/iCheck/1.0.3/icheck.min.js"></script>
			<script src="https://cdn.jsdelivr.net/npm/inputmask@5.0.8/dist/inputmask.min.js"></script>
				<script src="js/app.min.js"></script>
			<script>		$(document).ready(function() {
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

			//Initialize Select2 Elements
			$(".select2").select2();

			//Datemask dd/mm/yyyy
		if (document.getElementById("datemask")) {
			Inputmask("dd-mm-yyyy", {"placeholder": "dd-mm-yyyy"}).mask(document.getElementById("datemask"));
		}
		//Datemask2 mm/dd/yyyy
		if (document.getElementById("datemask2")) {
			Inputmask("mm-dd-yyyy", {"placeholder": "mm-dd-yyyy"}).mask(document.getElementById("datemask2"));
		}
		//Money Euro
		document.querySelectorAll("[data-mask]").forEach(function(el) {
			Inputmask().mask(el);
		});

			//Date picker - using jQuery UI datepicker
			if ($('#datepicker').length) {
				$('#datepicker').datepicker({
					dateFormat: 'dd-mm-yy',
					showButtonPanel: true
				});
			}

			if ($('#datepicker1').length) {
				$('#datepicker1').datepicker({
					dateFormat: 'dd-mm-yy',
					showButtonPanel: true
				});
			}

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

			$("#example1").DataTable({
				buttons: []
			});
			$('#example2').DataTable({
				"paging": true,
				"lengthChange": false,
				"searching": false,
				"ordering": true,
				"info": true,
				"autoWidth": false,
				buttons: []
			});

			$('#confirm-delete').on('show.bs.modal', function(e) {
				$(this).find('.btn-ok').attr('href', $(e.relatedTarget).data('href'));
			});

			$('#confirm-approve').on('show.bs.modal', function(e) {
				$(this).find('.btn-ok').attr('href', $(e.relatedTarget).data('href'));
			});

			$('#confirm-archive').on('show.bs.modal', function(e) {
				$(this).find('.btn-ok').attr('href', $(e.relatedTarget).data('href'));
			});

			$('#confirm-unarchive').on('show.bs.modal', function(e) {
				$(this).find('.btn-ok').attr('href', $(e.relatedTarget).data('href'));
			});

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

			var items = [];
			for( i=1; i<=24; i++ ) {
				items[i] = document.getElementById("tabField"+i);
			}

			if(items[1]) {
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

</body>
</html>