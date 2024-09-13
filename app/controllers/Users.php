<?php
    class Users extends Controller {
        public function __construct() {
            $this->userModel = $this->model('M_Users');
        }

        /* public function register() {
        } */

        public function login() {
            if($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

                $data = [
                    'email' => trim($_POST['email']),
                    'password' => trim($_POST['password']),

                    'email_err' => '',
                    'password_err' => ''

                ];
                // validate the email
                if(empty($data['email'])) {
                    $data['email_err'] = 'Please enter the email';
                }
                else {
                    if($this->userModel->findUserByEmail($data['email'])) {
                        // User is found
                    }
                    else {
                        // User is not found
                        $data['email_err'] = 'User not found';
                    }
                }
                    // Validate the password
                if(empty($data['password'])) {
                    $data['password_err'] = 'Please enter the password';
                }

                // If no error found the login the user
                if(empty($data['email_err']) && empty($data['password_err'])) {
                // log the user
                    $loggedUser = $this->userModel->login($data['email'], $data['password']);
                
                    if($loggedUser) {
                        // User the authenticated
                        // Create user sessions
                        die('Access granted');
                    }
                    else {
                        $data['password_err'] = 'Password incorrect';
                        
                        // Load view with errors
                        $this->view('users/v_login', $data);
                    }
                }
                else {
                    // Load view with errors
                    $this->view('users/v_login', $data);
                }

            }
            else{
                // Initial form

                $data = [
                    'email' => '',
                    'password' => '',

                    'email_err' => '',
                    'password_err' => ''
                ];
            
                // Load view
                $this->view('users/v_login', $data);
            }
        }
    }
?>