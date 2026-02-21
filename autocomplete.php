<?php include_once 'includes/dbsmain.inc.php';?>
<?php include_once 'site-main-query.php';?>

<?php
$search_keyword = $_REQUEST['q'];
$finalcats = db_query("select category_name from tbl_category where category_status='Active' and category_is_product='Yes' and category_name LIKE '%$search_keyword%' ");
$data = array();
while($row=mysqli_fetch_array($finalcats)){
  $data[] = $row['category_name'];  
}
echo json_encode($data);
?>