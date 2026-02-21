<?php include_once 'temp_header.php';?>
<!-- Breadcromb Area Start -->
<section class="bleezy-breadcromb-area">
    <div class="breadcromb-top section_50">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcromb-top-text">
                        <h2>Company Profile</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="breadcromb-bottom">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcromb-bottom-text">
                        <ul>
                            <li><a href="<?=$site_url?>/<?=$comp_url?>">home</a></li>
                            <li><a href="#"><i class="fa fa-long-arrow-right"></i></a></li>
                            <li>Company Profile</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcromb Area End -->



<!-- About Page Start -->
<section class="bleezy-about-page section_100">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="about-left">
                    <h2><?=$comp['comp_name']?></h2>
                    <p><?=$comp['comp_profile']?> </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="about-right" style="overflow: hidden;">
                    <img src="<?=$site_url?>/company_logo/<?=$comp['banner']?>" alt="<?=$comp['comp_name']?>"
                        style="height: 300px; width: fit-content;  max-width: fit-content;">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- About Page End -->


<?php include_once 'temp_footer.php';?>