<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .popup-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }

    .popup-box {
        background: #fff;
        padding: 25px;
        width: 90%;
        max-width: 400px;
        border-radius: 8px;
        position: relative;
    }

    .popup-box h3 {
        margin-bottom: 15px;
    }

    .popup-box input,
    .popup-box textarea {
        width: 100%;
        margin-bottom: 12px;
        padding: 10px;
    }

    .popup-box button {
        width: 100%;
        padding: 10px;
        background: #007bff;
        color: #fff;
        border: none;
        cursor: pointer;
    }

    .close-btn {
        position: absolute;
        right: 10px;
        top: 8px;
        font-size: 20px;
        cursor: pointer;
    }
</style>

<body>
    <!-- Popup Overlay -->
    <div id="leadPopup" class="popup-overlay">
        <div class="popup-box">
            <span class="close-btn" onclick="closePopup()">×</span>
            <h3>Get in Touch</h3>

            <form id="popupForm" method="POST" action="send-popup-mail.php">
                <input type="text" name="first_name" placeholder="First Name" required>

                <input type="tel" name="phone" placeholder="Phone Number" required>

                <textarea name="message" placeholder="Your Message" required></textarea>

                <button type="submit">Submit</button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            if (!localStorage.getItem("popupShown")) {
                setTimeout(() => {
                    document.getElementById("leadPopup").style.display = "flex";
                }, 2000); // popup after 2 seconds
            }
        });

        function closePopup() {
            document.getElementById("leadPopup").style.display = "none";
        }

        document.getElementById("popupForm").addEventListener("submit", function () {
            localStorage.setItem("popupShown", "yes");
        });
    </script>
</body>

</html>