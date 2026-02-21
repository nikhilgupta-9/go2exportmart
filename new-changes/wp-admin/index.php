<?php require_once("header.php"); ?>
<?php
$website_url = db_scalar("select admin_website_url from tbl_admin where admin_status='Active' and admin_user_type='Admin'");
?>
<style>
    .menu-card {
        display: flex;
        width: 100%;
        margin: 15px 0;
        background-color: #fff;
        padding: 8px;
        box-shadow: 0px 0px 5px grey;
    }

    .menu-card i {
        font-size: 26px;
        width: 10px;
    }

    .menu-card h4 {
        margin: auto;
        font-size: 14px;
    }
</style>
<div class="content-wrapper">
    <section class="mt-5 pt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-2">
                    <a href="<?= $website_url ?>" target="_blank">
                        <div class="menu-card">
                            <i class="fa fa-caret-right"></i>
                            <h4>Website </h4>
                        </div>
                    </a>
                </div>

                <div class="col-lg-2">
                    <a href="addedit-logo.php?catID=360">
                        <div class="menu-card">
                            <i class="fa fa-caret-right"></i>
                            <h4>Logo </h4>
                        </div>
                    </a>
                </div>

                <div class="col-lg-2">
                    <a href="subcat_list.php?catID=360">
                        <div class="menu-card">
                            <i class="fa fa-caret-right"></i>
                            <h4>Category </h4>
                        </div>
                    </a>
                </div>


                <div class="col-lg-2">
                    <a href="companies_list.php">
                        <div class="menu-card">
                            <i class="fa fa-caret-right"></i>
                            <h4>Company </h4>
                        </div>
                    </a>
                </div>


                <div class="col-lg-2">
                    <a href="leads_list.php">
                        <div class="menu-card">
                            <i class="fa fa-caret-right"></i>
                            <h4>Leads </h4>
                        </div>
                    </a>
                </div>





                <!--<div class="col-lg-2">-->
                <!--<a href="static_page_list.php">-->
                <!--<div class="menu-card">-->
                <!--<i class="fa fa-caret-right"></i>    -->
                <!--<h4>Page </h4>-->
                <!--</div> </a>     -->
                <!--</div>   -->



                <div class="col-lg-2">
                    <a href="enquiry-list.php">
                        <div class="menu-card">
                            <i class="fa fa-caret-right"></i>
                            <h4>Enquiry </h4>
                        </div>
                    </a>
                </div>


                <div class="col-lg-2">
                    <a href="manage-header-flash.php">
                        <div class="menu-card">
                            <i class="fa fa-caret-right"></i>
                            <h4>Slider </h4>
                        </div>
                    </a>
                </div>



                <div class="col-lg-2">
                    <a href="manage_social_links.php">
                        <div class="menu-card">
                            <i class="fa fa-caret-right"></i>
                            <h4>Social Links </h4>
                        </div>
                    </a>
                </div>



                <div class="col-lg-2">
                    <a href="testimonial-list.php">
                        <div class="menu-card">
                            <i class="fa fa-caret-right"></i>
                            <h4>Testimonials </h4>
                        </div>
                    </a>
                </div>



                <div class="col-lg-2">
                    <a href="udpate-enquiry.php">
                        <div class="menu-card">
                            <i class="fa fa-caret-right"></i>
                            <h4>Update Enquiry</h4>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>
</div>
<?php require_once("footer.php"); ?>