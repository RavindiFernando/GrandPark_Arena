<?php
    function authCheck($allowedRoles = []) {
        // Check if the user is logged in and has a roleID
        if (isset($_SESSION['user_role'])) {
            $userRole = $_SESSION['user_role'];

            // Check if the user's role is in the allowed roles
            if (in_array($userRole, $allowedRoles)) {
                return true; // Allow access
            }
        

        // Redirect to login or error page if access is denied
        switch ($userRole) {
            case 'Admin':
                header("Location: " . URLROOT . "/pages/admindashboard");
                break;
            case 'Manager':
                header("Location: " . URLROOT . "/pages/managerdashboard");
                break;
            case 'Academy-Player':
                header("Location: " . URLROOT . "/pages/academyplayerdashboard");
                break;
            case 'General-Player':
                    header("Location: " . URLROOT . "/pages/generalplayerdashboard");
                    break;
            case 'Coach':
                header("Location: " . URLROOT . "/pages/coachdashboard");
                break;
            default:
                // Fallback for any undefined roles
            header("Location: " . URLROOT . "/users/login");
            }
        exit();
    }

    // Redirect to login if not logged in
    header("Location: " . URLROOT . "/GuestPages/login");
    exit();
}
?>