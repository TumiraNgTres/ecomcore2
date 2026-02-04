<?php require_once('header.php'); ?>

<?php
// Check if business information is complete before allowing product addition
if(!isset($_SESSION['seller']['business_info_complete']) || $_SESSION['seller']['business_info_complete'] == 0) {
    $error_message = '<strong>Complete Your Business Information First!</strong><br>';
    $error_message .= 'You must complete your business information and upload your BIR Certificate of Registration before you can add products.<br>';
    $error_message .= '<a href="business-information.php" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i> Complete Business Information</a>';
}

if(isset($_POST['form1']) && isset($_SESSION['seller']['business_info_complete']) && $_SESSION['seller']['business_info_complete'] == 1) {
	$valid = 1;

    if(empty($_POST['tcat_id'])) {
        $valid = 0;
        $error_message .= "You must have to select a top level category<br>";
    }

    if(empty($_POST['mcat_id'])) {
        $valid = 0;
        $error_message .= "You must have to select a mid level category<br>";
    }

    if(empty($_POST['ecat_id'])) {
        $valid = 0;
        $error_message .= "You must have to select an end level category<br>";
    }

    if(empty($_POST['p_name'])) {
        $valid = 0;
        $error_message .= "Product name can not be empty<br>";
    }

    if(empty($_POST['p_current_price'])) {
        $valid = 0;
        $error_message .= "Current Price can not be empty<br>";
    }

    if(empty($_POST['p_qty'])) {
        $valid = 0;
        $error_message .= "Quantity can not be empty<br>";
    }

    $path = $_FILES['p_featured_photo']['name'];
    $path_tmp = $_FILES['p_featured_photo']['tmp_name'];

    if($path!='') {
        $ext = pathinfo( $path, PATHINFO_EXTENSION );
        $file_name = basename( $path, '.' . $ext );
        if( $ext!='jpg' && $ext!='png' && $ext!='jpeg' && $ext!='gif' ) {
            $valid = 0;
            $error_message .= 'You must have to upload jpg, jpeg, gif or png file<br>';
        }
    } else {
    	$valid = 0;
        $error_message .= 'You must have to select a featured photo<br>';
    }


    if($valid == 1) {

    	$statement = $pdo->prepare("SHOW TABLE STATUS LIKE 'tbl_product'");
		$statement->execute();
		$result = $statement->fetchAll();
		foreach($result as $row) {
			$ai_id=$row[10];
		}

    	if( isset($_FILES['photo']["name"]) && isset($_FILES['photo']["tmp_name"]) )
        {
        	$photo = array();
            $photo = $_FILES['photo']["name"];
            $photo = array_values(array_filter($photo));

        	$photo_temp = array();
            $photo_temp = $_FILES['photo']["tmp_name"];
            $photo_temp = array_values(array_filter($photo_temp));

        	$statement = $pdo->prepare("SHOW TABLE STATUS LIKE 'tbl_product_photo'");
			$statement->execute();
			$result = $statement->fetchAll();
			foreach($result as $row) {
				$next_id1=$row[10];
			}
			$z = $next_id1;

            $m=0;
            for($i=0;$i<count($photo);$i++)
            {
                $my_ext1 = pathinfo( $photo[$i], PATHINFO_EXTENSION );
		        if( $my_ext1=='jpg' || $my_ext1=='png' || $my_ext1=='jpeg' || $my_ext1=='gif' ) {
		            $final_name1[$m] = $z.'.'.$my_ext1;
                    move_uploaded_file($photo_temp[$i],"../assets/uploads/product_photos/".$final_name1[$m]);
                    $m++;
                    $z++;
		        }
            }

            if(isset($final_name1)) {
            	for($i=0;$i<count($final_name1);$i++)
		        {
		        	$statement = $pdo->prepare("INSERT INTO tbl_product_photo (photo,p_id) VALUES (?,?)");
		        	$statement->execute(array($final_name1[$i],$ai_id));
		        }
            }            
        }

		$final_name = 'product-featured-'.$ai_id.'.'.$ext;
        move_uploaded_file( $path_tmp, '../assets/uploads/'.$final_name );

		// Get seller_id from session
		$seller_id = $_SESSION['seller']['seller_id'];

		//Saving data into the main table tbl_product
		// Set p_approval_status to 'pending' for seller-submitted products
		$statement = $pdo->prepare("INSERT INTO tbl_product(
											p_name,
											p_barcode,
											p_old_price,
											p_current_price,
											p_qty,
											p_featured_photo,
											p_description,
											p_short_description,
											p_feature,
											p_condition,
											p_return_policy,
											p_total_view,
											p_is_featured,
											p_is_active,
											ecat_id,
											seller_id,
											p_approval_status
										) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
		$statement->execute(array(
											$_POST['p_name'],
											$_POST['p_barcode'],
											$_POST['p_old_price'],
											$_POST['p_current_price'],
											$_POST['p_qty'],
											$final_name,
											$_POST['p_description'],
											$_POST['p_short_description'],
											$_POST['p_feature'],
											$_POST['p_condition'],
											$_POST['p_return_policy'],
											0,
											$_POST['p_is_featured'],
											$_POST['p_is_active'],
											$_POST['ecat_id'],
											$seller_id,
											'pending'
										));

		

        if(isset($_POST['size'])) {
			foreach($_POST['size'] as $value) {
				$statement = $pdo->prepare("INSERT INTO tbl_product_size (size_id,p_id) VALUES (?,?)");
				$statement->execute(array($value,$ai_id));
			}
		}

		if(isset($_POST['color'])) {
			foreach($_POST['color'] as $value) {
				$statement = $pdo->prepare("INSERT INTO tbl_product_color (color_id,p_id) VALUES (?,?)");
				$statement->execute(array($value,$ai_id));
			}
		}
	
    	$success_message = 'Product is added successfully and is now <strong>pending admin approval</strong>. You will be notified once it is reviewed.';
    }
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Add Product</h1>
	</div>
	<div class="content-header-right">
		<a href="product.php" class="btn btn-primary btn-sm">View All</a>
	</div>
</section>


<section class="content">

	<div class="row">
		<div class="col-md-12">

			<?php if($error_message): ?>
			<div class="callout callout-danger">
			
			<p>
			<?php echo $error_message; ?>
			</p>
			</div>
			<?php endif; ?>

			<?php if($success_message): ?>
			<div class="callout callout-success">
			
			<p><?php echo $success_message; ?></p>
			</div>
			<?php endif; ?>

			<form class="form-horizontal" action="" method="post" enctype="multipart/form-data">

				<div class="box box-info">
					<div class="box-body">
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Top Level Category Name <span>*</span></label>
							<div class="col-sm-4">
								<select name="tcat_id" class="form-control select2 top-cat">
									<option value="">Select Top Level Category</option>
									<?php
									$statement = $pdo->prepare("SELECT * FROM tbl_top_category ORDER BY tcat_name ASC");
									$statement->execute();
									$result = $statement->fetchAll(PDO::FETCH_ASSOC);	
									foreach ($result as $row) {
										?>
										<option value="<?php echo $row['tcat_id']; ?>"><?php echo $row['tcat_name']; ?></option>
										<?php
									}
									?>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Mid Level Category Name <span>*</span></label>
							<div class="col-sm-4">
								<select name="mcat_id" class="form-control select2 mid-cat">
									<option value="">Select Mid Level Category</option>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">End Level Category Name <span>*</span></label>
							<div class="col-sm-4">
								<select name="ecat_id" class="form-control select2 end-cat">
									<option value="">Select End Level Category</option>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Product Name <span>*</span></label>
							<div class="col-sm-4">
								<input type="text" name="p_name" class="form-control">
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Barcode</label>
							<div class="col-sm-4">
								<input type="text" name="p_barcode" class="form-control">
							</div>
						</div>	
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Old Price <br><span style="font-size:10px;font-weight:normal;">(In PHP)</span></label>
							<div class="col-sm-4">
								<input type="text" name="p_old_price" class="form-control">
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Current Price <span>*</span><br><span style="font-size:10px;font-weight:normal;">(In PHP)</span></label>
							<div class="col-sm-4">
								<input type="text" name="p_current_price" class="form-control">
							</div>
						</div>	
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Quantity <span>*</span></label>
							<div class="col-sm-4">
								<input type="text" name="p_qty" class="form-control">
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Select Size</label>
							<div class="col-sm-4">
								<select name="size[]" class="form-control select2" multiple="multiple">
									<?php
									$statement = $pdo->prepare("SELECT * FROM tbl_size ORDER BY size_id ASC");
									$statement->execute();
									$result = $statement->fetchAll(PDO::FETCH_ASSOC);			
									foreach ($result as $row) {
										?>
										<option value="<?php echo $row['size_id']; ?>"><?php echo $row['size_name']; ?></option>
										<?php
									}
									?>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Select Color</label>
							<div class="col-sm-4">
								<select name="color[]" class="form-control select2" multiple="multiple">
									<?php
									$statement = $pdo->prepare("SELECT * FROM tbl_color ORDER BY color_id ASC");
									$statement->execute();
									$result = $statement->fetchAll(PDO::FETCH_ASSOC);			
									foreach ($result as $row) {
										?>
										<option value="<?php echo $row['color_id']; ?>"><?php echo $row['color_name']; ?></option>
										<?php
									}
									?>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Featured Photo <span>*</span></label>
							<div class="col-sm-4" style="padding-top:4px;">
								<input type="file" name="p_featured_photo">
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Other Photos</label>
							<div class="col-sm-4" style="padding-top:4px;">
								<table id="ProductTable" style="width:100%;">
			                        <tbody>
			                            <tr>
			                                <td>
			                                    <div class="upload-btn">
			                                        <input type="file" name="photo[]" style="margin-bottom:5px;">
			                                    </div>
			                                </td>
			                                <td style="width:28px;"><a href="javascript:void()" class="Delete btn btn-danger btn-xs">X</a></td>
			                            </tr>
			                        </tbody>
			                    </table>
							</div>
							<div class="col-sm-2">
			                    <input type="button" id="btnAddNew" value="Add Item" style="margin-top: 5px;margin-bottom:10px;border:0;color: #fff;font-size: 14px;border-radius:3px;" class="btn btn-warning btn-xs">
			                </div>
						</div>
						<!-- AI Generate All Button -->
						<div class="form-group">
							<label for="" class="col-sm-3 control-label"></label>
							<div class="col-sm-8">
								<div class="ai-generate-section" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 15px; border-radius: 8px; margin-bottom: 15px;">
									<div style="display: flex; align-items: center; justify-content: space-between;">
										<div>
											<h4 style="color: #fff; margin: 0 0 5px 0;"><i class="fa fa-magic"></i> AI Content Generator</h4>
											<p style="color: rgba(255,255,255,0.8); margin: 0; font-size: 12px;">Generate all product content with AI based on the product name</p>
										</div>
										<button type="button" class="btn btn-default" id="btnGenerateAll" onclick="generateAllContent()">
											<i class="fa fa-bolt"></i> Generate All
										</button>
									</div>
								</div>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Description</label>
							<div class="col-sm-8">
								<div style="margin-bottom: 8px;">
									<button type="button" class="btn btn-info btn-sm ai-generate-btn" onclick="generateContent('description', 'editor1')">
										<i class="fa fa-magic"></i> Generate with AI
									</button>
									<span class="ai-loading" id="loading_description" style="display: none; margin-left: 10px;">
										<i class="fa fa-spinner fa-spin"></i> Generating...
									</span>
								</div>
								<textarea name="p_description" class="form-control" cols="30" rows="10" id="editor1"></textarea>
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Short Description</label>
							<div class="col-sm-8">
								<div style="margin-bottom: 8px;">
									<button type="button" class="btn btn-info btn-sm ai-generate-btn" onclick="generateContent('short_description', 'editor2')">
										<i class="fa fa-magic"></i> Generate with AI
									</button>
									<span class="ai-loading" id="loading_short_description" style="display: none; margin-left: 10px;">
										<i class="fa fa-spinner fa-spin"></i> Generating...
									</span>
								</div>
								<textarea name="p_short_description" class="form-control" cols="30" rows="10" id="editor2"></textarea>
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Features</label>
							<div class="col-sm-8">
								<div style="margin-bottom: 8px;">
									<button type="button" class="btn btn-info btn-sm ai-generate-btn" onclick="generateContent('features', 'editor3')">
										<i class="fa fa-magic"></i> Generate with AI
									</button>
									<span class="ai-loading" id="loading_features" style="display: none; margin-left: 10px;">
										<i class="fa fa-spinner fa-spin"></i> Generating...
									</span>
								</div>
								<textarea name="p_feature" class="form-control" cols="30" rows="10" id="editor3"></textarea>
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Conditions</label>
							<div class="col-sm-8">
								<div style="margin-bottom: 8px;">
									<button type="button" class="btn btn-info btn-sm ai-generate-btn" onclick="generateContent('conditions', 'editor4')">
										<i class="fa fa-magic"></i> Generate with AI
									</button>
									<span class="ai-loading" id="loading_conditions" style="display: none; margin-left: 10px;">
										<i class="fa fa-spinner fa-spin"></i> Generating...
									</span>
								</div>
								<textarea name="p_condition" class="form-control" cols="30" rows="10" id="editor4"></textarea>
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Return Policy</label>
							<div class="col-sm-8">
								<div style="margin-bottom: 8px;">
									<button type="button" class="btn btn-info btn-sm ai-generate-btn" onclick="generateContent('return_policy', 'editor5')">
										<i class="fa fa-magic"></i> Generate with AI
									</button>
									<span class="ai-loading" id="loading_return_policy" style="display: none; margin-left: 10px;">
										<i class="fa fa-spinner fa-spin"></i> Generating...
									</span>
								</div>
								<textarea name="p_return_policy" class="form-control" cols="30" rows="10" id="editor5"></textarea>
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Is Featured?</label>
							<div class="col-sm-8">
								<select name="p_is_featured" class="form-control" style="width:auto;">
									<option value="0">No</option>
									<option value="1">Yes</option>
								</select> 
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Is Active?</label>
							<div class="col-sm-8">
								<select name="p_is_active" class="form-control" style="width:auto;">
									<option value="0">No</option>
									<option value="1">Yes</option>
								</select> 
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label"></label>
							<div class="col-sm-6">
								<button type="submit" class="btn btn-success pull-left" name="form1">Add Product</button>
							</div>
						</div>
					</div>
				</div>

			</form>


		</div>
	</div>

</section>

<!-- AI Content Generation JavaScript -->
<script>
function getProductName() {
    return $('input[name="p_name"]').val().trim();
}

function getCategoryName() {
    var selectedCategory = $('.end-cat option:selected').text();
    if (selectedCategory && selectedCategory !== 'Select End Level Category') {
        return selectedCategory;
    }
    return '';
}

function generateContent(fieldType, editorId) {
    var productName = getProductName();
    if (!productName) {
        alert('Please enter a product name first');
        $('input[name="p_name"]').focus();
        return;
    }
    
    var $loading = $('#loading_' + fieldType);
    var $btn = $loading.parent().find('.ai-generate-btn');
    
    // Show loading state
    $loading.show();
    $btn.prop('disabled', true);
    
    $.ajax({
        url: 'ai-generate-product-content.php',
        type: 'POST',
        dataType: 'json',
        data: {
            product_name: productName,
            category_name: getCategoryName(),
            field_type: fieldType
        },
        success: function(response) {
            console.log('AI Response:', response);
            if (response.success) {
                setEditorContent(editorId, response.content);
            } else {
                alert('Error: ' + (response.error || 'Failed to generate content'));
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.error('Response:', xhr.responseText);
            alert('Failed to generate content. Please try again.');
        },
        complete: function() {
            $loading.hide();
            $btn.prop('disabled', false);
        }
    });
}

function generateAllContent() {
    var productName = getProductName();
    if (!productName) {
        alert('Please enter a product name first');
        $('input[name="p_name"]').focus();
        return;
    }
    
    var $btn = $('#btnGenerateAll');
    var originalHtml = $btn.html();
    
    // Show loading state
    $btn.html('<i class="fa fa-spinner fa-spin"></i> Generating All...');
    $btn.prop('disabled', true);
    
    // Show all loading indicators
    $('.ai-loading').show();
    $('.ai-generate-btn').prop('disabled', true);
    
    $.ajax({
        url: 'ai-generate-product-content.php',
        type: 'POST',
        dataType: 'json',
        data: {
            product_name: productName,
            category_name: getCategoryName(),
            field_type: 'all'
        },
        success: function(response) {
            console.log('AI Response (all):', response);
            if (response.success) {
                // Parse the sections from the response
                var content = response.content;
                var sections = parseAllContent(content);
                
                console.log('Parsed sections:', sections);
                
                // Set content to each editor
                setEditorContent('editor1', sections.description);
                setEditorContent('editor2', sections.short_description);
                setEditorContent('editor3', sections.features);
                setEditorContent('editor4', sections.conditions);
                setEditorContent('editor5', sections.return_policy);
            } else {
                alert('Error: ' + (response.error || 'Failed to generate content'));
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.error('Response:', xhr.responseText);
            alert('Failed to generate content. Please try again.');
        },
        complete: function() {
            $btn.html(originalHtml);
            $btn.prop('disabled', false);
            $('.ai-loading').hide();
            $('.ai-generate-btn').prop('disabled', false);
        }
    });
}

function parseAllContent(content) {
    var sections = {
        description: '',
        short_description: '',
        features: '',
        conditions: '',
        return_policy: ''
    };
    
    // Split by section markers
    var descMatch = content.match(/===DESCRIPTION===\s*([\s\S]*?)(?====|$)/);
    var shortMatch = content.match(/===SHORT_DESCRIPTION===\s*([\s\S]*?)(?====|$)/);
    var featMatch = content.match(/===FEATURES===\s*([\s\S]*?)(?====|$)/);
    var condMatch = content.match(/===CONDITIONS===\s*([\s\S]*?)(?====|$)/);
    var retMatch = content.match(/===RETURN_POLICY===\s*([\s\S]*?)(?====|$)/);
    
    if (descMatch) sections.description = descMatch[1].trim();
    if (shortMatch) sections.short_description = shortMatch[1].trim();
    if (featMatch) sections.features = featMatch[1].trim();
    if (condMatch) sections.conditions = condMatch[1].trim();
    if (retMatch) sections.return_policy = retMatch[1].trim();
    
    return sections;
}

function setEditorContent(editorId, content) {
    if (!content) return;
    
    console.log('Setting content for', editorId, ':', content.substring(0, 100) + '...');
    
    // Use Summernote API (not CKEditor)
    var $editor = $('#' + editorId);
    if ($editor.length && $editor.summernote) {
        try {
            $editor.summernote('code', content);
            console.log('Content set successfully via Summernote');
        } catch (e) {
            console.error('Summernote error:', e);
            // Fallback to textarea
            $editor.val(content);
        }
    } else {
        // Fallback to plain textarea
        $editor.val(content);
    }
}
</script>

<style>
.ai-generate-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: #fff;
    transition: all 0.3s ease;
}
.ai-generate-btn:hover {
    background: linear-gradient(135deg, #5a71d6 0%, #6a4191 100%);
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}
.ai-generate-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
.ai-loading {
    color: #667eea;
    font-weight: 500;
}
.ai-generate-section {
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}
</style>



<?php require_once('footer.php'); ?>

