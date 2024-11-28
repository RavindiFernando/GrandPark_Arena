<?php
    class Users extends Controller {
        private $userModel;
        private $managerModel;
        private $coachesModel;
        private $playerModel;

        private $academyPlayerModel;
        public function __construct() {
            $this->userModel = $this->model('M_Users');
            $this->playerModel = $this->model('M_Player');
            $this->managerModel = $this->model('M_Manager');
            $this->coachesModel = $this->model('M_Coaches');
            $this->academyPlayerModel = $this->model('M_AcademyPlayer');
            $this->db = new Database();
        }

        public function index() {

            // Load the view
            $this->view('components/playerRegistration');
        }

        public function registerGeneralPlayer() {/* 
            echo '<pre>'; print_r($_POST); echo '</pre>'; */
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                var_dump($_POST);
                // Or log the incoming data
                error_log(print_r($_POST, true)); 
                // Sanitize input
                $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
        
                // Input data
                $data = [
                    'firstName' => trim($_POST['firstName']),
                    'lastName' => trim($_POST['lastName']),
                    'dateOfBirth' => trim($_POST['dateOfBirth']),
                    'gender' => trim($_POST['gender']),
                    'contactNumber' => trim($_POST['contactNumber']),
                    'email' => trim($_POST['email']),
                    'password' => trim($_POST['password']),
                    'confirmPassword' => trim($_POST['confirmPassword']),
                    'playerType' => 'General', // Set type as 'general' for general players
        
                    'firstName_err' => '',
                    'lastName_err' => '',
                    'dateOfBirth_err' => '',
                    'gender_err' => '',
                    'contactNumber_err' => '',
                    'email_err' => '',
                    'password_err' => '',
                    'confirmPassword_err' => ''
                ];
                /* echo '<pre>'; print_r($data); echo '</pre>'; */
                // Validate First Name
                if (empty($data['firstName'])) {
                    $data['firstName_err'] = 'Please enter first name';
                }

                // Validate Last Name
                if (empty($data['lastName'])) {
                    $data['lastName_err'] = 'Please enter last name';
                }

                // Validate Date of Birth
                if (empty($data['dateOfBirth'])) {
                    $data['dateOfBirth_err'] = 'Please enter date of birth';
                }

                // Validate Gender
                if (empty($data['gender'])) {
                    $data['gender_err'] = 'Please enter gender';
                }

                // Validate Contact Number
                if (empty($data['contactNumber'])) {
                    $data['contactNumber_err'] = 'Please enter contact number';
                }

                // Validate Email
                // Validate Email
                if (empty($data['email'])) {
                    $data['email_err'] = 'Please enter an email';
                } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                    $data['email_err'] = 'Please enter a valid email format (e.g., abc@gmail.com)';
                } else {
                    // Check if email is already registered
                    if ($this->playerModel->findUserByEmail($data['email'])) {
                        $data['email_err'] = 'This email is already registered';
                    }
                }


                // Validate Password
                if (empty($data['password'])) {
                    $data['password_err'] = 'Please enter password';
                } elseif(strlen($data['password']) < 6) {
                    $data['password_err'] = 'Password must be at least 6 characters';
                }

                // Validate Confirm Password
                if (empty($data['confirmPassword'])) {
                    $data['confirmPassword_err'] = 'Please confirm password';
                } elseif ($data['password'] != $data['confirmPassword']) {
                    $data['confirmPassword_err'] = 'Passwords do not match';
                }
                /* echo '<pre>'; print_r($data); echo '</pre>'; */
                // Make sure errors are empty
                if (empty($data['firstName_err']) && empty($data['lastName_err']) && 
                    empty($data['dateOfBirth_err']) && empty($data['gender_err']) && 
                    empty($data['contactNumber_err']) && empty($data['email_err']) && 
                    empty($data['password_err']) && empty($data['confirmPassword_err'])) {
                   /*  echo '<pre>'; print_r($data); echo '</pre>'; */
                    // Hash Password
                    $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
                    /* echo '<pre>'; print_r($data); echo '</pre>'; */

                    // Debug output
                    var_dump($data['password']); // This should display a hashed string

                    if ($this->playerModel->registerPlayer($data)) {
                        // Redirect to login page
                        header('Location: ' . URLROOT . '/users/login');
                        /* redirect('users/login'); */
                        exit();
                    } else {
                        die('Something went wrong');
                    }
                    
                } else {
                    // Load view with errors
                    $this->view('components/playerRegistration', $data);
                }
            } else {
                // Init data
                $data = [
                    'firstName' => '',
                    'lastName' => '',
                    'dateOfBirth' => '',
                    'gender' => '',
                    'contactNumber' => '',
                    'email' => '',
                    'password' => '',
                    'confirmPassword' => '',
                    'firstName_err' => '',
                    'lastName_err' => '',
                    'dateOfBirth_err' => '',
                    'gender_err' => '',
                    'contactNumber_err' => '',
                    'email_err' => '',
                    'password_err' => '',
                    'confirmPassword_err' => ''
                ];

                // Load view
                $this->view('components/playerRegistration', $data);
            }
        }
            
        public function addManager() {/* 
            echo '<pre>'; print_r($_POST); echo '</pre>'; */
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                /* var_dump($_POST); */
                // Or log the incoming data
                error_log(print_r($_POST, true)); 
                // Sanitize input
                $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
        
                // Input data
                $data = [
                    'name' => trim($_POST['name']),
                    'contactNumber' => trim($_POST['contactNumber']),
                    'email' => trim($_POST['email']),
                    'password' => trim($_POST['password']),
                    'confirmPassword' => trim($_POST['confirmPassword']),
                    
                    'name_err' => '',
                    'contactNumber_err' => '',
                    'email_err' => '',
                    'password_err' => '',
                    'confirmPassword_err' => ''
                ];
                

                // Validate  Name
                if (empty($data['name'])) {
                    $data['name_err'] = 'Please enter name';
                }

                if (empty($data['contactNumber'])) {
                    $data['contactNumber_err'] = 'Please enter contact number';
                }
                // Validate Email
                if (empty($data['email'])) {
                    $data['email_err'] = 'Please enter an email';
                } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                    $data['email_err'] = 'Please enter a valid email format (e.g., abc@gmail.com)';
                } else {
                    // Check if email is already registered
                    if ($this->managerModel->findUserByEmail($data['email'])) {
                        $data['email_err'] = 'This email is already registered';
                    }
                }

                // Validate Password
                if (empty($data['password'])) {
                    $data['password_err'] = 'Please enter password';
                } elseif(strlen($data['password']) < 6) {
                    $data['password_err'] = 'Password must be at least 6 characters';
                }

                // Validate Confirm Password
                if (empty($data['confirmPassword'])) {
                    $data['confirmPassword_err'] = 'Please confirm password';
                } elseif ($data['password'] != $data['confirmPassword']) {
                    $data['confirmPassword_err'] = 'Passwords do not match';
                }
                /* echo '<pre>'; print_r($data); echo '</pre>'; */
                // Make sure errors are empty
                if (empty($data['name_err']) && empty($data['contactNumber_err']) && empty($data['email_err']) && 
                    empty($data['password_err']) && empty($data['confirmPassword_err'])) {
                   /*  echo '<pre>'; print_r($data); echo '</pre>'; */
                    // Hash Password
                    $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);


                    // Debug output
/*                     var_dump($data['password']); // This should display a hashed string
 */
                if ($this->managerModel->addManager($data)) {
                    $data['feedback'] = [
                        'title' => 'Success',
                        'message' => 'Manager added successfully.'
                    ];
                } else {
                    $data['feedback'] = [
                        'title' => 'Error',
                        'message' => 'Something went wrong. Please try again.'
                    ];
                }
                $this->view('admin/addManagers', $data);
                    
                } else {
                    // Load view with errors
                    $this->view('admin/addManagers', $data);
                }
            } else {
                // Init data
                $data = [
                    'name' => '',
                    'contactNumber' => '',
                    'email' => '',
                    'password' => '',
                    'confirmPassword' => '',
                    'name_err' => '',
                    'contactNumber_err' => '',
                    'email_err' => '',
                    'password_err' => '',
                    'confirmPassword_err' => ''
                ];

                // Load view
                $this->view('admin/addManagers', $data);
            }
        }


        public function addCoach() {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                // Sanitize input
                /* var_dump($_POST);  // Debug POST data
                var_dump($_FILES); // Debug uploaded files */
                $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
        
                // Input data
                $data = [
                    'name' => trim($_POST['name']),
                    'specialties' => trim($_POST['specialties']),
                    'credentials' => trim($_POST['credentials']),
                    'chargePerHour' => trim($_POST['chargePerHour']),
                    'description' => trim($_POST['description']),
                    'contactNumber' => trim($_POST['contactNumber']),
                    'email' => trim($_POST['email']),
                    'password' => trim($_POST['password']),
                    'confirmPassword' => trim($_POST['password_confirm']),
                    'profileImage' => '',
                    
                    'name_err' => '',
                    'contactNumber_err' => '',
                    'email_err' => '',
                    'password_err' => '',
                    'confirmPassword_err' => ''
                ];
        
                // Validate Name
                if (empty($data['name'])) {
                    $data['name_err'] = 'Please enter name';
                }
        
                if (empty($data['contactNumber'])) {
                    $data['contactNumber_err'] = 'Please enter contact number';
                }
        
                // Validate Email
                if (empty($data['email'])) {
                    $data['email_err'] = 'Please enter an email';
                } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                    $data['email_err'] = 'Please enter a valid email format';
                } else {
                    if ($this->coachesModel->findUserByEmail($data['email'])) {
                        $data['email_err'] = 'This email is already registered';
                    }
                }
        
                // Validate Password
                if (empty($data['password'])) {
                    $data['password_err'] = 'Please enter password';
                } elseif(strlen($data['password']) < 6) {
                    $data['password_err'] = 'Password must be at least 6 characters';
                }
        
                // Validate Confirm Password
                if (empty($data['confirmPassword'])) {
                    $data['confirmPassword_err'] = 'Please confirm password';
                } elseif ($data['password'] != $data['confirmPassword']) {
                    $data['confirmPassword_err'] = 'Passwords do not match';
                }
        
                // Handle image upload
                if (!empty($_FILES['image']['name'])) {
                    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/public/uploads/coaches/';
                    if (!file_exists($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }
                    
                    $fileName = uniqid() . '_' . $_FILES['image']['name'];
                    $uploadPath = $uploadDir . $fileName;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                        $data['profileImage'] = 'uploads/coaches/' . $fileName;
                    }
                }
        
                // Make sure errors are empty
                if (empty($data['name_err']) && empty($data['contactNumber_err']) && 
                    empty($data['email_err']) && empty($data['password_err']) && 
                    empty($data['confirmPassword_err'])) {
        
                    // Hash Password
                    $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        
                    if ($this->coachesModel->addCoach($data)) {
                        $data['feedback'] = [
                            'title' => 'Success',
                            'message' => 'Coach added successfully.'
                        ];
                    } else {
                        $data['feedback'] = [
                            'title' => 'Error',
                            'message' => 'Something went wrong. Please try again.'
                        ];
                    }
                    $this->view('manager/sessions/addCoaches', $data);
                } else {
                    // Load view with errors
                    $this->view('manager/sessions/addCoaches', $data);
                }
            } else {
                // Init data
                $data = [
                    'name' => '',
                    'specialties' => '',
                    'credentials' => '',
                    'chargePerHour' => '',
                    'description' => '',
                    'contactNumber' => '',
                    'email' => '',
                    'password' => '',
                    'confirmPassword' => '',
                    'name_err' => '',
                    'contactNumber_err' => '',
                    'email_err' => '',
                    'password_err' => '',
                    'confirmPassword_err' => ''
                ];
        
                // Load view
                $this->view('manager/sessions/addCoaches', $data);
            }
        }


        public function registerAcademyPlayer() {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                
                $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
                error_log('Academy Player Registration POST data: ' . print_r($_POST, true));
        
                $data = [
                    'firstName' => trim($_POST['firstName']),
                    'lastName' => trim($_POST['lastName']),
                    'dateOfBirth' => trim($_POST['dateOfBirth']),
                    'gender' => trim($_POST['gender']),
                    'contactNumber' => trim($_POST['contactNumber']),
                    'email' => trim($_POST['email']),
                    'password' => trim($_POST['password']),
                    'confirmPassword' => trim($_POST['confirmPassword']),
                    'parentName' => trim($_POST['parentName']),
                    'medicalIssues' => trim($_POST['medicalIssues']),
                    'ageCategory' => trim($_POST['ageCategory']),
                    
                    'firstName_err' => '',
                    'lastName_err' => '',
                    'dateOfBirth_err' => '',
                    'gender_err' => '',
                    'contactNumber_err' => '',
                    'email_err' => '',
                    'password_err' => '',
                    'confirmPassword_err' => '',
                    'parentName_err' => '',
                    'ageCategory_err' => ''
                ];
        
                // Validate all fields
                if (empty($data['firstName'])) {
                    $data['firstName_err'] = 'Please enter first name';
                }
                if (empty($data['lastName'])) {
                    $data['lastName_err'] = 'Please enter last name';
                }
                if (empty($data['parentName'])) {
                    $data['parentName_err'] = 'Please enter parent name';
                }
                if (empty($data['ageCategory'])) {
                    $data['ageCategory_err'] = 'Please select age category';
                }
                if (empty($data['email'])) {
                    $data['email_err'] = 'Please enter email';
                } elseif ($this->userModel->findUserByEmail($data['email'])) {
                    $data['email_err'] = 'Email already exists';
                }
                if (empty($data['password'])) {
                    $data['password_err'] = 'Please enter password';
                } elseif(strlen($data['password']) < 6) {
                    $data['password_err'] = 'Password must be at least 6 characters';
                }
                if ($data['password'] != $data['confirmPassword']) {
                    $data['confirmPassword_err'] = 'Passwords do not match';
                }
        
                if (empty($data['firstName_err']) && empty($data['lastName_err']) && 
                    empty($data['email_err']) && empty($data['password_err']) && 
                    empty($data['confirmPassword_err']) && empty($data['parentName_err']) && 
                    empty($data['ageCategory_err'])) {
        
                    $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        
                    if ($this->academyPlayerModel->registerAcademyPlayer($data)) {
                        
                        redirect('users/login');
                    } else {
                        error_log('Academy Player Registration failed in model');
                        die('Something went wrong');
                    }
                } else {
                    $this->view('components/playerRegistration', $data);
                }
            } else {
                $data = [
                    'firstName' => '',
                    'lastName' => '',
                    'dateOfBirth' => '',
                    'gender' => '',
                    'contactNumber' => '',
                    'email' => '',
                    'password' => '',
                    'confirmPassword' => '',
                    'parentName' => '',
                    'medicalIssues' => '',
                    'ageCategory' => '',
                    'firstName_err' => '',
                    'lastName_err' => '',
                    'dateOfBirth_err' => '',
                    'gender_err' => '',
                    'contactNumber_err' => '',
                    'email_err' => '',
                    'password_err' => '',
                    'confirmPassword_err' => '',
                    'parentName_err' => '',
                    'ageCategory_err' => ''
                ];
        
                $this->view('components/playerRegistration', $data);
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

        public function createUserSession($loggedUser){
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            $_SESSION['user_id'] = $loggedUser->userId;  // Change from $loggedUser['userId'] to $loggedUser->userId
            $_SESSION['email'] = $loggedUser->email;    // Change from $loggedUser['email'] to $loggedUser->email
            $_SESSION['user_role'] = $loggedUser->userType; // Optional: depending on your user type needs
            $_SESSION['logged_in'] = true;

            session_regenerate_id(true);

            switch ($_SESSION['user_role']) {
                case 'Admin':
                    $redirectPage = 'pages/admindashboard';
                    break;
                case 'Manager':
                    $redirectPage = 'pages/managerdashboard';
                    break;
                case 'Coach':
                    $redirectPage = 'pages/coachdashboard';
                    break;
                case 'General-Player':
                    $redirectPage = 'pages/generalplayerdashboard';
                    break;
                case 'Academy-Player':
                        $redirectPage = 'pages/academyplayerdashboard';
                        break;
                default:
                    $redirectPage = '';
                    break;
            }

            redirect($redirectPage);
        }    
        
        public function logout() {
            unset($_SESSION['user_id']);
            unset($_SESSION['user_email']);
            unset($_SESSION['user_role']);
/*             unset($_SESSION['user_name']); */
            session_destroy();

            header('Location: ' . URLROOT . '/users/login');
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