<?php include_once 'includes/dbsmain.inc.php';?>
<?php include_once 'site-main-query.php';?>
<?php
$id = $_REQUEST['id'];
$actual_link = $_REQUEST['actual_link'];
$comp = mysqli_fetch_array(db_query("select * from tbl_companies where id='$id' "));
$site_url = $compDATA['admin_website_url'];
?>

<div class="modal-dialog modal-sm modal-dialog-centered">
<div class="modal-content">
<div class="modal-header">
<h4 class="modal-title">Enquiry for <b><?=$comp['comp_name']?></b></h4>
<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>
<form method="post" action="<?=htmlspecialchars($site_url."/enquiry-submit.php")?>" name="popup-enq">
<input type="hidden" name="current_url" id="current_url" value="<?=$actual_link?>">
<input type="hidden" name="comp_id" id="comp_id" value="<?=$id?>">
<div class="modal-body" id="md-body">

<div class="container">

<div class="row">
  <div class="col-lg-6">
  <input type="text" name="u_name" placeholder="Your Name" class="form-control" >
  </div>
  <div class="col-lg-6">
  <input type="text" name="u_email" placeholder="Your Email" class="form-control" >
  </div>
 </div>

 <div class="row">
  <div class="col-lg-4">
    <select name="u_country" class="form-control" style="height:45px;">
    <?php
    $countries = db_query("select * from countries");
    while($row=mysqli_fetch_array($countries)){?>
    <option value="<?=$row['id']?>" <?php if($row['id']==101){?> selected <?php }?>> [+<?=$row['phonecode']?>] <?=$row['name']?></option>
    <?php }?>
    </select>
  </div>
  <div class="col-lg-8">
  <input type="text" name="u_phone" placeholder="Your Phone" class="form-control" >
  </div>
 </div> 

 <div class="row">
  <div class="col-lg-12">
   <textarea name="u_message" rows="4" placeholder="Your Message"  class="form-control"></textarea>
  </div>
 </div>

 <div class='req'>
 <label for='website'>Leave blank</label>
 <input type='text' name='website'>
</div>

</div> 

</div>

<div class="modal-footer">
<button type="submit" class="btn btn-info" name="submit">Submit</button>
</div>
</form>

</div>
</div>


<script>
$(document).ready(function(){
    $(".req").hide();
        $("form[name='popup-enq']").validate({
    // Specify validation rules
    rules: {
      u_name: { required: true },
      u_email:{ required:true, email:true },
      u_phone: { required: true, digits:true},     
     u_message:{ required:true },
    },
    
    // Specify validation error messages
    messages: {
      vb_name: { required: "Please provide name" },
      u_email:{ email: "Please enter a valid email address" },
      u_phone: { required: "Please provide mobile no",
               digits: "Mobile no must be numeric" },
      u_message:{ required: "Please provide message detail" },
    },
    
    submitHandler: function(form) {
      form.submit();
      }
 });
});
</script>