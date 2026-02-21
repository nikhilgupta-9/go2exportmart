<?php include_once 'includes/dbsmain.inc.php';?>
<?php
$offer_id = $_REQUEST['offer_id'];
$mobile = $_REQUEST['mobile'];

$check = db_scalar("select COUNT(*) from tbl_companies where comp_mobile='$mobile' ");
if($check==1){
 $offer = mysqli_fetch_array(db_query("select * from tbl_offers where id='$offer_id'"));
 $data = array("status"=>true,"email"=>$offer['email'],"mobile"=>$offer['mobile']);
}else{
 $data = array("status"=>false);
}
echo json_encode($data);
?>