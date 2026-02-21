<?php
include_once "includes/layout.php";
?>

    <div class="container p-0">
        <div class="row p-0 m-0">
            <div class="nav1 p-0">
                <div class="nbtn">
                    <button class="btn btn-outline-danger"><i class="fa-regular fa-backward"></i> Go Back</button>
                    <button class="btn btn-dark">Add Product</button>
                </div>
            </div>
            <div class="nav2">
            <table class="table table-striped table-hover">
</table>
            </div>
        </div>
    </div>
    <script>
    document.title = "Dashboard";

    const listUl = document.querySelector('.side-nav-ul');
    const allLinks = listUl.querySelectorAll('a');

    allLinks.forEach(link=> {
        if(link.innerHTML == "Dashboard"){
            link.classList.add('active');
        }
    })
</script>
<?php
 include 'includes/footer.php';
?>