<?php
include 'db_connection.php';
session_start();
// if(!isset($_SESSION['otp'])){
//     header('location:sigin.php');
//     exit();
// }

$otp = 123456;

// if ($_SERVER['REQUEST_METHOD'] == "POST") {
  // $otp = $_SESSION['otp'];
// }
if (isset($_POST['submit'])) {
  $entered_otp1 = $_POST['entered_otp1'];
  $entered_otp2 = $_POST['entered_otp2'];
  $entered_otp3 = $_POST['entered_otp3'];
  $entered_otp4 = $_POST['entered_otp4'];
  $entered_otp5 = $_POST['entered_otp5'];
  $entered_otp6 = $_POST['entered_otp6'];

  $all_otp = $entered_otp1 . $entered_otp2 . $entered_otp3 . $entered_otp4 . $entered_otp5 . $entered_otp6;

  if ($all_otp == $otp) {
    echo "Enter OTP is correct";
    header('location:catalouge.php');
    exit();
  } else {
    echo "<script> alert ('incorrect otp') </script>";
  }
}

?>

<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Font Awesome CDN  -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css" integrity="sha512-1PKOgIY59xJ8Co8+NE6FZ+LOAZKjy+KY8iq0G4B3CyeY6wYHN3yt9PW0XpSriVlkMXe40PTKnXrLnZ9+fkDaog==" crossorigin="anonymous" />
  <title>Verify OTP</title>
  <!-- CSS -->
  <style>
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      background: rgb(81, 57, 133);
      background: linear-gradient(349deg, rgba(81, 57, 133, 1) 0%, rgba(197, 93, 213, 1) 54%);
      height: 100vh;
      color: #fff;
    }

    .otp-field {
      display: flex;
      margin-top: 10%;
      margin: auto;
      width: 100%;
    }

    .otp-field input {
      width: 40px;
      height: 20%;
      font-size: 25px;
      font-weight: 300;
      padding: 10px;
      text-align: center;
      margin: auto;
      font-weight: bold;
      outline: none;
      transition: all 0.1s;
    }

    .otp-field input {
      border: none;
      border-bottom: 2px solid #616366;
    }

    .disabled {
      opacity: 0.5;
    }

    .space {
      margin-right: 1rem !important;
    }

    .otp-body {
      background-color: white;
      border: 1px solid white;
      border-radius: 10px;
      margin: auto;
      width: 40%;
      height: 55%;
    }

    .opt-field2 {
      margin: auto;
      padding: 10px;
    }

    .otp-btn {
      width: 100%;
    }

    .font1 {
      font-weight: 600;
      color: #2d2d2e;
      font-size: 25px;
    }
  </style>
</head>

<body>

  <div class="container otp-body ">
    <div class="conainer">
      <h6 class="text-center m-4 font1">OTP Verification</h6>
      <h3 class="text-center m-4 text-dark">Enter OTP</h3>
      <form action="#" method="post" id="otpForm">
        <div class="container">
          <div class="otp-field text-center p-4">
            <input type="text" maxlength="1" name="entered_otp1" class="otp-input" id="otp1" oninput="moveFocus(1)" size="1" />
            <input type="text" maxlength="1" name="entered_otp2" class="otp-input" id="otp2" oninput="moveFocus(2)" size="1" />
            <input type="text" maxlength="1" name="entered_otp3" class="otp-input" id="otp3" oninput="moveFocus(3)" size="1" />
            <input type="text" maxlength="1" name="entered_otp4" class="otp-input" id="otp4" oninput="moveFocus(4)" size="1" />
            <input type="text" maxlength="1" name="entered_otp5" class="otp-input" id="otp5" oninput="moveFocus(5)" size="1" />
            <input type="text" maxlength="1" name="entered_otp6" class="otp-input" id="otp6" oninput="moveFocus(6)" size="1" />
          </div>
          <div class="text-center">
            <button type="text" name="submit" class="otp-field2  btn btn-secondary" id>Verify</button>
          </div>
        </div>
      </form>
    </div>
  </div>
  <small class="text-dark text-center">Vision World Mart Customer Verification Page</small>
  </div>
  </div>
  <script>
    function moveFocus(currentIndex) {
      const currentInput = document.getElementById(`otp${currentIndex}`);
      const nextInput = document.getElementById(`otp${currentIndex + 1}`);

      if (currentInput.value.length === 1 && nextInput) {
        nextInput.focus();
      }
    }

    document.getElementById('otpForm').addEventListener('input', function(event) {
      const target = event.target;

      if (target.classList.contains('otp-input')) {
        if (target.value.length > 1) {
          target.value = target.value.slice(0, 1);
        }

        const nextElement = target.nextElementSibling;

        if (nextElement && nextElement.classList.contains('otp-input')) {
          nextElement.focus();
        }
      }
    });
  </script>

</body>

</html>