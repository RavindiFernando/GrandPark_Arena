<?php
    class Users extends Controller {
        /* private $userModel; */
        public function __construct() {
            $this->userModel = $this->model('M_Users');
        }

        /* public function register() {
        } */

        /*kavindu's part*/
        public function register() {
            if($_SERVER['REQUEST_METHOD']=='POST'){
                // form is submitting
                //validate the data
                $_POST = filter_input_array(INPUT_POST,FILTER_SANITIZE_STRING);
                //input data

                $data = [
                    'name' => trim($_POST['name']),
                    'email' => trim($_POST['email']),
                    'password' => trim($_POST['password']),
                    'confirm_pasword' => trim($_POST['confirm_password']),

                    'name_err' => '',
                    'email_err' => '',
                    'password_err' => '',
                    'confirm_pasword_err' => ''
                    
                ];

                //validata each input
                //validata name
                if(empty($data['name'])) {
                    $data['name_err'] = 'Please enter the name';
                }

                if(empty($data['email'])) {
                    $data['email_err'] = 'Please enter the email';
                }
                else{
                    //check email is already register or not
                    if($this->userModel->findUserByEmail($data['email'])) {
                        // User is found
                        $data['email_err'] = 'email is already register';
                    }

                }

                //valiate password
                if(empty($data['password'])) {
                    $data['password_err'] = 'please enter a password';
                }

                elseif(empty($data['confirm_password'])){
                    $data['confirm_password_err'] = 'please confirm the password';
                }

                else{
                    if($data['password']  != $data['confirm_pasword'] ){
                        
                            $data['confirm_password_err'] = 'password  are not matching';
                        
                    }
                }

                //validation i completed and no error then register the user
                if(empty($data['name_err']) && empty($data['email_err']) && empty($data['password_err']) && empty($data['confirm_password_err'])){
                    //Hash the password
                    $data['password'] = password_hash($data['password'],PASSWORD_DEFAULT);
                    //Register user
                    if($this->userModel->register($data)){
                       redirect('Users/login'); 
                    }
                    else{
                        die('Something went wrong');
                    }
                }
                else{
                                    //load view
                $this->view('users/v_register', $data);

                }
            }
            else{
                //initial form
                $data = [
                    'name' => '',
                    'email' => '',
                    'password' => '',
                    'confirm_pasword' => '',

                    'name_err' => '',
                    'email_err' => '',
                    'password_err' => '',
                    'confirm_pasword_err' => ''
                    
                ];
                //load view
                $this->view('users/v_register', $data);
            }

            

        }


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
                        $this->createUserSession($loggedUser);
                        die('Access granted');
                    }
                    else {
                        $data['password_err'] = 'Password incorrect';
                        
                        // Load view with errors
                        $this->view('components/userlogin', $data);
                    }
                }
                else {
                    // Load view with errors
                    $this->view('components/userlogin', $data);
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
                $this->view('components/userlogin', $data);
            }
        }

        public function createUserSession($user){
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_email'] = $user->email;
            $_SESSION['user_name'] = $user->name;

            redirect('pages/home');
        }     
        
        public function logout() {
            unset($_SESSION['user_id']);
            unset($_SESSION['user_email']);
            unset($_SESSION['user_name']);
            session_destroy();

            redirect('components/userlogin');
        }

        public function isLoggedIn() {
            if(isset($_SESSION['user_id'])) {
                return true;
            }
            else {
                return false;
            }
        }
    }
?>