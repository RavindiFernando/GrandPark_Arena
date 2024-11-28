<?php
    require_once APPROOT.'/helpers/auth_check.php';
    authCheck(['Manager'])
?>
<!DOCTYPE html>
<html lang="en">
<head>

    <link rel="stylesheet" href="../../../../../public/css/manager/events/page3/page3.css">
    <script>
        // JavaScript function to redirect to Page 1
        function redirectToPage1() {
            window.location.href = '../page1/page1.php'; // Replace with your actual Page 1 URL
        }
    </script>
</head>
<body>
        <!-- Popup Modal -->
<div id="confirmationModal" class="modal">
    <div id="modal-content">
        <p id="cla2">Update Successfully</p>
        <div class="modal-buttons">
            <button id="confirmYes" class="confirm-button yes-button" onclick="redirectToPage1()">Cancel</button>
            
        </div>
    </div>
</div>
</body>
</html>