<?php
session_start();
if(!isset($_SESSION['user'])) {
    http_response_code(403);
    exit;
}
include 'inc/config.php';
if($_POST['id'])
{
	$id = $_POST['id'];
	
	$statement = $pdo->prepare("SELECT * FROM tbl_mid_category WHERE tcat_id=?");
	$statement->execute(array($id));
	$result = $statement->fetchAll(PDO::FETCH_ASSOC);
	?><option value="">Select Mid Level Category</option><?php						
	foreach ($result as $row) {
		?>
        <option value="<?php echo htmlspecialchars($row['mcat_id'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($row['mcat_name'], ENT_QUOTES, 'UTF-8'); ?></option>
        <?php
	}
}