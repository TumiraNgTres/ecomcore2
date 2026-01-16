<?php
function get_ext($pdo,$fname)
{

	$up_filename=$_FILES[$fname]["name"];
	$file_basename = substr($up_filename, 0, strripos($up_filename, '.')); // strip extention
	$file_ext = substr($up_filename, strripos($up_filename, '.')); // strip name
	return $file_ext;
}

function ext_check($pdo,$allowed_ext,$my_ext) 
{

	$arr1 = array();
	$arr1 = explode("|",$allowed_ext);	
	$count_arr1 = count(explode("|",$allowed_ext));	

	for($i=0;$i<$count_arr1;$i++)
	{
		$arr1[$i] = '.'.$arr1[$i];
	}
	

	$str = '';
	$stat = 0;
	for($i=0;$i<$count_arr1;$i++)
	{
		if($my_ext == $arr1[$i])
		{
			$stat = 1;
			break;
		}
	}

	if($stat == 1)
		return true; // file extension match
	else
		return false; // file extension not match
}


function get_ai_id($pdo,$tbl_name) 
{
	// Whitelist valid table names to prevent SQL injection
	$valid_tables = array(
		'tbl_product', 'tbl_customer', 'tbl_order', 'tbl_payment',
		'tbl_top_category', 'tbl_mid_category', 'tbl_end_category',
		'tbl_slider', 'tbl_photo', 'tbl_service', 'tbl_faq',
		'tbl_color', 'tbl_size', 'tbl_country', 'tbl_subscriber',
		'tbl_seller', 'tbl_shop', 'tbl_user', 'tbl_rating',
		'tbl_product_photo', 'tbl_product_size', 'tbl_product_color'
	);
	if(!in_array($tbl_name, $valid_tables)) {
		return null;
	}
	// Note: SHOW TABLE STATUS doesn't support parameterized table names
	// but whitelist above prevents SQL injection
	$statement = $pdo->prepare("SHOW TABLE STATUS LIKE ?");
	$statement->execute(array($tbl_name));
	$result = $statement->fetchAll(PDO::FETCH_ASSOC);
	$next_id = null;
	foreach($result as $row)
	{
		$next_id = $row['Auto_increment'];
	}
	return $next_id;
}