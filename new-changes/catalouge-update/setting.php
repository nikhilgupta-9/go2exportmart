<?php
include_once "includes/layout.php";

if (isset($_POST['cng-col'])) {
    $newColor = $_POST['newColor'];
    $insert = $conn->query("UPDATE `tbl_companies` SET `company_color` = '$newColor'");
}
$color = $conn->query("SELECT `company_color` FROM `tbl_companies` WHERE `comp_email` = '$email'")->fetch_assoc()['company_color'];
?>
<div class="mx-2">
    <div class="container">
        <h3 class="py-2 text-danger">Catalogue Color</h3>
        <hr>
        <div class="row">
            <form action="#" method="post">
                <div class="col-12">
                    <p>Select Color to Change your Catalogue Color</p>
                    <input name="newColor" class="color-pick" type="color" value="<?= $color ?>">
                </div>
                <div class="text-center">
                    <button type="submit" name="cng-col" class="btn btn-outline-primary">Change Color</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.title = "Settings";

    const listUl = document.querySelector('.side-nav-ul');
    const allLinks = listUl.querySelectorAll('a');

    allLinks.forEach(link=> {
        if(link.innerHTML == "Settings"){
            link.classList.add('active');
        }
    })
</script>

<?php
include_once "includes/footer.php";
?>