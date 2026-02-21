<?php include_once 'header.php'; ?>
<?php include_once 'index-slider.php'; ?>
<?php include_once 'index-static.php'; ?>
<div class="modal fade" id="welcome" tabindex="-1" role="dialog" aria-labelledby="loginmodal" aria-hidden="true">
    <div class="modal-dialog login-pop-form" role="document">
        <div class="modal-content" id="loginmodal">
            <div class="modal-headers">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span class="ti-close"></span>
                </button>
            </div>
            <div class="modal-body">
                <img src="<?= $site_url ?>/assets/img/poster.jpg" alt="Vision World Mart" class="img-fluid">
            </div>
        </div>
    </div>
</div>
<?php include_once 'footer.php'; ?>
<script>
    $(window).on('load', function() {
        $('#enquiry').modal('show');
    });
</script>