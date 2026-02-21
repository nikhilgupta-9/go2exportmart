<?php
ob_start();
require_once("../includes/dbsmain.inc.php");
if(empty($_SESSION['sess_admin_login_id'])){
header("location:login.php");
exit; 
}
$curr_date=date("Y-m-d");
$website_url=db_scalar("select admin_website_url from tbl_admin where admin_user_type='Admin'");
$website_name=db_scalar("select admin_company_name from tbl_admin where admin_user_type='Admin'");

$id = $_REQUEST['id'];
$finalcats = db_query("select * from tbl_category where category_parent_id='$id'");
?>
<option value="">-- select any --</option>
<?php while($row=mysqli_fetch_array($finalcats)){?>
 <option value="<?=$row['category_id']?>"><?=$row['category_name']?></option>
<?php }?>