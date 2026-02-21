<?php include_once 'includes/dbsmain.inc.php';?>
<?php
$offer_id = $_REQUEST['offer_id'];
?>

<div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">

        <div class="modal-header">
            <h4 class="modal-title">Let us know about you</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body" id="md-body">
            <input type="number" name="join_mobile" id="join_mobile"
                placeholder="Enter your registered mobile number to view lead details" class="form-control" />
            <input type="hidden" id="offer_id" value="<?=$offer_id?>" />
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-info view-detail" onClick="viewDetail();">View Detail</button>
        </div>
    </div>
</div>