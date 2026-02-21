<?php include_once 'header.php';?>
<?php 
$page_data = db_query("select * from tbl_site_pages where site_pages_id='79'");
$page = mysqli_fetch_array($page_data);
?>
<style>
.form-control, select.form-control {
        height: 40px !important;
        padding: 10px 13px;
        font-size: 13px;
        border-radius: 0;
        border-color: #eee;
        color: #8e8e8e;
        margin-bottom: 11px;
}
</style>
 
 <section style="background-image: url(<?=$site_url?>/assets/img/100.jpg); background-position: center center;  background-size: cover;">
<div class="container-fluid">
<div class="row  justify-content-center">
<div class="col-lg-6 col-md-12 col-sm-12 image-column py-5 px-4">
<div class="jb-apply-form bg-instagram py-4 px-4">
<div class="ft-bold mb-1 text-white text-center" style="font-size: 1.5rem;"><?=$page['site_pages_name']?>   </div>   

<form method="post" action="<?=htmlspecialchars($site_url."/lead.php")?>" name="post-enq">
<input type="hidden" name="current_url" id="current_url" value="<?=$actual_link?>">
<input type="hidden" name="source" id="source" value="<?=$source?>">   

<div class="vwm-boo-space mt-3">
<div class="row">     
<div class="col-lg-6">
<div class="form-group"> 
<input type="text" class="form-control" placeholder="Write Offer Title" name="offer_title" >
</div></div>
<div class="col-lg-6">
<div class="form-group">   
<input type="number" class="form-control" placeholder="Write Offer Qty" name="qty" >
</div></div>
<div class="col-lg-6"> 
<select class="form-control" name=unit id="unit">
<option value="" selected>Select Quantity Unit</option>
<option value="Kilogram" >Kilogram</option>
<option value="Nos" >Nos</option>
<option value="Tons" >Tons</option>
<option value="Units" >Units</option>
<optgroup label="--Others--"></optgroup>
<option value="20' Container" >20' Container</option>
<option value="40' Container" >40' Container</option>
<option value="Bag" >Bag</option>
<option value="Barrel" >Barrel</option>
<option value="Bottles" >Bottles</option>
<option value="Boxes" >Boxes</option>
<option value="Bushel" >Bushel</option>
<option value="Cartons" >Cartons</option>
<option value="Dozens" >Dozens</option>
<option value="Foot" >Foot</option>
<option value="Gallon" >Gallon</option>
<option value="Grams" >Grams</option>
<option value="Hectare" >Hectare</option>
<option value="Kilometer" >Kilometer</option>
<option value="Litre" >Litre</option>
<option value="Long Ton" >Long Ton</option>
<option value="Meter" >Meter</option>
<option value="Metric Ton" >Metric Ton</option>
<option value="Ounce" >Ounce</option>
<option value="Packets" >Packets</option>
<option value="Packs" >Packs</option>
<option value="Pair" >Pair</option>
<option value="Piece" >Piece</option>
<option value="Pound" >Pound</option>
<option value="Reams" >Reams</option>
<option value="Rolls" >Rolls</option>
<option value="Sets" >Sets</option>
<option value="Sheets" >Sheets</option>
<option value="Short Ton" >Short Ton</option>
<option value="Square Feet" >Square Feet</option>
<option value="Square Meters" >Square Meters</option>	
</select>
</div>  
<div class="col-lg-6">
<div class="form-group"><textarea name="u_message" rows="3" placeholder="Your requirement detail"  class="form-control" style="height:40px !important"></textarea>
</div>
</div> 
<div class="col-lg-6">
<div class="form-group"> 
<input type="text" class="form-control" placeholder="Your Name" name="u_name">
</div></div>
<div class="col-lg-6">
<div class="form-group"> 
<input type="text" class="form-control" placeholder="Your Email" name="u_email">
</div>
</div>   
 
<div class="col-lg-6">
<div class="form-group">
<input type="text" name="u_phone" placeholder="Your Phone" class="form-control" >
</div>
</div>
<div class='req'>
<label for='website'>Leave blank</label>
<input type='text' name='website'>
</div>
<div class="col-lg-6">
<div class="form-group">
<button type="submit" class="btn full-width bttl" name="submit" style="padding:10px">Submit Post Free</button>
</div> 
</div>
</div>
</div>
</form>

</div>

</div>

</div>
</div>
</section>
<section class="space min">
<div class="container">
<div class="row">
<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12"> 
 <?=$page['site_pages_description']?>   
</div>
    </div>
    </div></section>	



<?php include_once 'footer.php';?>