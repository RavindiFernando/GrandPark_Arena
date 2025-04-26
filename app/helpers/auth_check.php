<?php
    function authCheck($allowedRoles = []) {

        if (isset($_SESSION['user_role'])) {
            $userRole = $_SESSION['user_role'];

            if (in_array($userRole, $allowedRoles)) {
                return true; 
            }
        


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

            header("Location: " . URLROOT . "/users/login");
            }
        exit();
    }


    header("Location: " . URLROOT . "/users/login");
    exit();
}
?>