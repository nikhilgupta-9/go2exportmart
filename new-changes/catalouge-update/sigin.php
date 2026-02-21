<?php
session_start();

include 'db_connection.php';

use PHPMailer\PHPMailer\Exception;  
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

require '../vendor\phpmailer\phpmailer\src\Exception.php';
require '../vendor\phpmailer\phpmailer\src\PHPMailer.php';
require '../vendor\phpmailer\phpmailer\src\SMTP.php';

if(isset($_POST['submit1'])){

//$username = $_POST['uname'];
//$cname = $_POST['cname'];
//$yoe = $_POST['yeo'];
$uemail = $_POST['uemail'];

$sql = "SELECT `comp_email` FROM tbl_companies where `comp_email` = '$uemail'";
$result = $conn->query($sql)->num_rows;

//$result = $conn->query("SELECT `email` FROM `contect_us` WHERE `email` = '$uemail'")->num_rows;

if($result !== 1){
  echo "<script> alert('your email is incorrect'); </script>";
  // header('location: test2.php');
}
else{
  header('location:otp_verif.php');
  $lotteryNumber = mt_rand(100000, 999999);
  $_SESSION ['otp'] = $lotteryNumber;
  $_SESSION ['email'] = $uemail;
echo "mail send successfully"; 


$mail = new PHPMailer(true);

$html= '<div>
<h2>Welcome Back!</h2>
<p>Use the verification code below to log in.</p>
<span>'. $lotteryNumber .'</span>
</div>';

try {
//Server settings
$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
$mail->isSMTP();                                            //Send using SMTP
$mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
$mail->SMTPAuth   = true;                                   //Enable SMTP authentication
$mail->Username   = 'nik007guptadu@gmail.com';                     //SMTP username
$mail->Password   = 'xevu tqzn nhky sugu';                               //SMTP password
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;            //Enable implicit TLS encryption
$mail->Port       = 587;              

$mail->setFrom('nik007guptaud@gmail.com');
$mail->addAddress($uemail);  

$mail->isHTML(true);                                  //Set email format to HTML
$mail->Subject = 'Vision World Mart OTP ['.$lotteryNumber.']';
$mail->Body    = $html;

$mail->send();
echo 'Message has been sent';

} catch (Exception $e) {
echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
}

}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {font-family: Arial, Helvetica, sans-serif;}

/* Full-width input fields */
input[type=text], input[type=password] {
  width: 100%;
  padding: 12px 20px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  box-sizing: border-box;
}

/* Set a style for all buttons */
button {
  background-color: #04AA6D;
  color: white;
  padding: 14px 20px;
  margin: 8px 0;
  border: none;
  cursor: pointer;
  width: 100%;
}

button:hover {
  opacity: 0.8;
}

/* Extra styles for the cancel button */
.cancelbtn {
  width: auto;
  padding: 10px 18px;
  background-color: #f44336;
}

/* Center the image and position the close button */
.imgcontainer {
  text-align: center;
  margin: 24px 0 12px 0;
  position: relative;
}

img.avatar {
  width: 40%;
  border-radius: 50%;
}

.container {
  padding: 16px;
}

span.psw {
  float: right;
  padding-top: 16px;
}

/* The Modal (background) */
.modal {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
  padding-top: 60px;
}

/* Modal Content/Box */
.modal-content {
  background-color: #fefefe;
  margin: 5% auto 15% auto; /* 5% from the top, 15% from the bottom and centered */
  border: 1px solid #888;
  width: 80%; /* Could be more or less, depending on screen size */
}

/* The Close Button (x) */
.close {
  position: absolute;
  right: 25px;
  top: 0;
  color: #000;
  font-size: 35px;
  font-weight: bold;
}

.close:hover,
.close:focus {
  color: red;
  cursor: pointer;
}

/* Add Zoom Animation */
.animate {
  -webkit-animation: animatezoom 0.6s;
  animation: animatezoom 0.6s
}

@-webkit-keyframes animatezoom {
  from {-webkit-transform: scale(0)} 
  to {-webkit-transform: scale(1)}
}
  
@keyframes animatezoom {
  from {transform: scale(0)} 
  to {transform: scale(1)}
}

/* Change styles for span and cancel button on extra small screens */
@media screen and (max-width: 300px) {
  span.psw {
     display: block;
     float: none;
  }
  .cancelbtn {
     width: 100%;
  }
}
</style>
</head>
<body>

<h2>Welcome to Vision World Mart</h2>
<div class="container">
<button onclick="document.getElementById('id01').style.display='block'" style="width:auto;">Login</button>
</div>

<div id="id01" class="modal">
  
  <form class="modal-content animate" action="#" method="post">
    <!-- <div class="imgcontainer">
      <span onclick="document.getElementById('id01').style.display='none'" class="close" title="Close Modal">&times;</span>
      <img src="img_avatar2.png" alt="Avatar" class="avatar">
    </div> -->

    <div class="container">
      <label for="uname"><b>Name</b></label>
      <input type="text" placeholder="Enter Username" name="uname" required>

      <label for="psw"><b>Company Name</b></label>
      <input type="text" placeholder="Enter Password" name="cname" required>

      <label for="psw"><b>Year of Establishment</b></label>
      <input type="text" placeholder="Enter Password" name="yoe" required>

      <label for="psw"><b>Email</b></label>
      <input type="text" placeholder="email@gamil.com" name="uemail" required>
        
      <button type="submit" name="submit1">Login</button>
      <label>
        <input type="checkbox" checked="checked" name="remember"> Remember me
      </label>
    </div>

    <div class="container" style="background-color:#f1f1f1">
      <button type="button" onclick="document.getElementById('id01').style.display='none'" class="cancelbtn">Cancel</button>
      <span class="psw">Forgot <a href="#">password?</a></span>
    </div>
  </form>
</div>

<script>
// Get the modal
var modal = document.getElementById('id01');

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}
</script>

</body>
</html>
