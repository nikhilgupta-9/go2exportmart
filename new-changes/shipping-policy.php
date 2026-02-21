<?php include_once 'header.php'; ?>
<?php
$page_data = db_query("select * from tbl_site_pages where site_pages_id='84'");
$page = mysqli_fetch_array($page_data);
?>
<section class="pt-5 pb-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <article class="post single">
                    <div class="post-body">
                        <h2 class="post-title"><?= $page['site_pages_name'] ?> </h2>
                        <hr class="mt-2 mb-1">
                        <div class="post-content">
                            <?= $page['site_pages_description'] ?>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
<?php include_once 'footer.php'; ?>