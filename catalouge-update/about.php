<?php
include_once "includes/layout.php";


if(isset($_POST['descr'])){
    $desc = $_POST['description'];
    $query = $conn->query("UPDATE `tbl_companies` SET `comp_profile` = '$desc' WHERE `comp_email` = '$email'");
}

$sql = "select comp_profile from tbl_companies where comp_email = '$email' ";
$result = mysqli_query($conn, $sql);
$row=mysqli_fetch_assoc($result);


?>
<div class="">
<h3 class="text-danger p-2">About Your Company</h3>
</div>
<div class="detail m-4">
    
<table class="table table-striped"> 
    <tr>
        <td class="table-danger"><b>Company Discription</b></td>
    </tr>
    <tr>
        <td>
            <form action="#" method="post">
                <textarea class="edit-desc" name="description" id="description" rows="5"><?php echo $row['comp_profile'] ?></textarea>
                <button name="descr" type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </td>
    </tr>
</table>
</div>
<script>
    document.title = "About";

    const listUl = document.querySelector('.side-nav-ul');
    const allLinks = listUl.querySelectorAll('a');

    allLinks.forEach(link=> {
        if(link.innerHTML == "About"){
            link.classList.add('active');
        }
    })
</script>
<?php
 include 'includes/footer.php';
?>