<?php
// Include the M_Users model

require_once $_SERVER['DOCUMENT_ROOT'].'/GPA-FrontEnd/app/models/M_Users.php';





class Login extends Controller {
    
    // Login method
    public function index() {
        // Initialize data array to store error messages
        $data = [];

        // Check if form is submitted
        if (isset($_POST['login'])) {
            // Get the input values
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);
            
            // Instantiate the model
            $userModel = $this->model('M_Users');
            
            // Check if the user exists by email
            if ($userModel->findUserByEmail($email)) {
                // Login the user
                $user = $userModel->login($email, $password);
                
                if ($user) {
                    // Set session for the logged-in user
                    session_start();
                    $_SESSION['user_id'] = $user->UserID;
                    $_SESSION['email'] = $user->email;
                    $_SESSION['userType'] = $user->userType; // Optional: depending on your user type needs
                    
                    // Echo "Access Granted" message
                    echo "Access Granted"; // Display the success message
                    
                    // Redirect to the dashboard or homepage after a short delay
                    header('refresh:2; url=/GPA-FrontEnd/dashboard'); // Redirect after 2 seconds
                    exit();
                } else {
                    // Password is incorrect, show an error
                    $data['error'] = "Invalid email or password.";
                }
            } else {
                // User not found, show an error
                $data['error'] = "No user found with this email.";
            }
        }
        
        // Load the view with potential error message
        $this->view('components/userlogin', $data);
    }
}
