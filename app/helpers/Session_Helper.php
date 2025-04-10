<?php
session_start();

// Flash message helper
/* function flash($name = '', $message = '', $class = 'alert alert-success'){
    if(!empty($name)){
        // Create flash message
        if(!empty($message) && empty($_SESSION[$name])){
            if(!empty($_SESSION[$name])){
                unset($_SESSION[$name]);
            }
            if(!empty($_SESSION[$name. '_class'])){
                unset($_SESSION[$name. '_class']);
            }
            $_SESSION[$name] = $message;
            $_SESSION[$name. '_class'] = $class;
        }
        // Display flash message
        elseif(!empty($_SESSION[$name]) && empty($message)){
            $class = !empty($_SESSION[$name. '_class']) ? $_SESSION[$name. '_class'] : '';
            echo '<div class="'.$class.'" id="msg-flash">'.$_SESSION[$name].'</div>';
            unset($_SESSION[$name]);
            unset($_SESSION[$name. '_class']);
        }
    }
}
 */
// Check if user is logged in
/* function isLoggedIn(){
    if(isset($_SESSION['user_id'])){
        return true;
    } else {
        return false;
    }
}

// Get current user role
function getUserRole(){
    return isset($_SESSION['user_role']) ? $_SESSION['user_role'] : '';
}

// Check if user has specific role
function hasRole($role){
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

 */
