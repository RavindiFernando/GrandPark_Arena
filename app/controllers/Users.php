<?php
 require_once APPROOT.'/helpers/flash_helper.php';
 require_once APPROOT .'/config/emailConfig.php';
    class Users extends Controller {
        private $userModel;
        private $managerModel;
        private $coachesModel;
        private $playerModel;

        private $requestModel;

        private $db;

        private $academyPlayerModel;
        public function __construct() {
            $this->userModel = $this->model('M_Users');
            $this->playerModel = $this->model('M_Player');
            $this->managerModel = $this->model('M_Manager');
            $this->coachesModel = $this->model('M_Coaches');
            $this->academyPlayerModel = $this->model('M_AcademyPlayer');
            $this->requestModel = $this->model('AcademyPlayerRequest');
            $this->db = new Database();
        }

        public function index() {

            // Load the view
            $this->view('components/playerRegistration');
        }

        public function registerGeneralPlayer() {/* 
            echo '<pre>'; print_r($_POST); echo '</pre>'; */
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                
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

                if (empty($data['password'])) {
                    $data['password_err'] = 'Please enter a password';
                } elseif (strlen($data['password']) < 8) {
                    // Check if the password is at least 8 characters long
                    $data['password_err'] = 'Password must be at least 8 characters long';
                } elseif (!preg_match('/[A-Z]/', $data['password'])) {
                    // Check if the password contains at least one uppercase letter
                    $data['password_err'] = 'Password must contain at least one uppercase letter';
                } elseif (!preg_match('/[a-z]/', $data['password'])) {
                    // Check if the password contains at least one lowercase letter
                    $data['password_err'] = 'Password must contain at least one lowercase letter';
                } elseif (!preg_match('/\d/', $data['password'])) {
                    // Check if the password contains at least one number
                    $data['password_err'] = 'Password must contain at least one number';
                } elseif (!preg_match('/[\W_]/', $data['password'])) {
                    // Check if the password contains at least one special character (symbol)
                    $data['password_err'] = 'Password must contain at least one special character';
                } elseif (empty($data['confirm'])) {
                    // Check if confirm password is empty
                    $data['confirm_err'] = 'Please confirm the password';
                } elseif ($data['password'] != $data['confirm']) {
                    // Check if the password and confirm password match
                    $data['confirm_err'] = 'Passwords do not match';
                }


                if (empty($data['contactNumber'])) {
                    $data['contactNumber_err'] = 'Please enter a contact number'; // Check if the field is empty
                
                } elseif (strlen($data['contactNumber']) !== 10) {
                    $data['contactNumber_err'] = 'The contact number must be exactly 10 digits long'; // Check if it is exactly 10 digits

                }elseif (!ctype_digit($data['contactNumber']) || !is_numeric($data['contactNumber'])) {
                        $data['contactNumber_err'] = 'The contact number must contain only numbers'; // Check if it contains only numeric characters
    
                } elseif ($data['contactNumber'][0] !== '0') {
                    $data['contactNumber_err'] = 'The contact number must start with 0'; // Check if it starts with 0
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
                        flash('register_success', 'Registration successful! You can now log in with your credentials.');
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
            
        public function addCoach() {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                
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
                    'debugInfo' => '',
                    
                    'name_err' => '',
                    'specialties_err' => '',
                    'chargePerHour_err' => '',
                    'credentials_err' => '',
                    'description_err' => '',
                    'contactNumber_err' => '',
                    'email_err' => '',
                    'password_err' => '',
                    'confirmPassword_err' => '',
                    'profileImage_err' => ''
                ];
        
                // Validate Name
                if (empty($data['name'])) {
                    $data['name_err'] = 'Please enter name';
                }
                if (empty($data['specialties'])) {
                    $data['specialties_err'] = 'Please enter specialties';
                }
                if (empty($data['chargePerHour'])) {
                    $data['chargePerHour_err'] = 'Please enter charge per hour';
                }
                if (empty($data['credentials'])) {
                    $data['credentials_err'] = 'Please enter credentials';
                }
                // Validate Description
                if (empty($data['description'])) {
                    $data['description_err'] = 'Please enter a description';
                }
        
                if (empty($data['contactNumber'])) {
                    $data['contactNumber_err'] = 'Please enter contact number';
                } elseif (strlen($data['contactNumber']) !== 10) {
                    $data['contactNumber_err'] = 'The contact number must be exactly 10 digits long';
                } elseif (!ctype_digit($data['contactNumber']) || !is_numeric($data['contactNumber'])) {
                    $data['contactNumber_err'] = 'The contact number must contain only numbers';
                } elseif ($data['contactNumber'][0] !== '0') {
                    $data['contactNumber_err'] = 'The contact number must start with 0';
                }
        
                // Validate Email - Enhanced checking
                if (empty($data['email'])) {
                    $data['email_err'] = 'Please enter an email';
                } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                    $data['email_err'] = 'Please enter a valid email format';
                } else {
                    // Check both Coach model and general User model for existing email
                    if ($this->coachesModel->findUserByEmail($data['email']) || $this->userModel->findUserByEmail($data['email'])) {
                        $data['email_err'] = 'This email is already registered';
                    }
                }
        
                // Validate Password
                if (empty($data['password'])) {
                    $data['password_err'] = 'Please enter a password';
                } elseif (strlen($data['password']) < 8) {
                    $data['password_err'] = 'Password must be at least 8 characters long';
                } elseif (!preg_match('/[A-Z]/', $data['password'])) {
                    $data['password_err'] = 'Password must contain at least one uppercase letter';
                } elseif (!preg_match('/[a-z]/', $data['password'])) {
                    $data['password_err'] = 'Password must contain at least one lowercase letter';
                } elseif (!preg_match('/\d/', $data['password'])) {
                    $data['password_err'] = 'Password must contain at least one number';
                } elseif (!preg_match('/[\W_]/', $data['password'])) {
                    $data['password_err'] = 'Password must contain at least one special character';
                }
        
                // Validate Confirm Password
                if (empty($data['confirmPassword'])) {
                    $data['confirmPassword_err'] = 'Please confirm password';
                } elseif ($data['password'] != $data['confirmPassword']) {
                    $data['confirmPassword_err'] = 'Passwords do not match';
                }
        
                // Handle image upload with better error handling
                if (!empty($_FILES['image']['name'])) {
                    $uploadDir = dirname(APPROOT) . '/public/images/coaches/';
                    
                    // Ensure directory exists
                    if (!file_exists($uploadDir)) {
                        if (!mkdir($uploadDir, 0777, true)) {
                            $data['profileImage_err'] = 'Failed to create upload directory';
                            $data['debugInfo'] .= 'Failed to create directory: ' . $uploadDir . '; ';
                        }
                    }
                    
                    if (empty($data['profileImage_err'])) {
                        $fileName = uniqid() . '_' . $_FILES['image']['name'];
                        $uploadPath = $uploadDir . $fileName;
                        
                        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                            $data['profileImage'] = '/GPA-FrontEnd/public/images/coaches/' . $fileName;
                            $data['debugInfo'] .= 'Image uploaded successfully; ';
                        } else {
                            $error = error_get_last();
                            $errorMsg = isset($error['message']) ? $error['message'] : 'Unknown error';
                            $data['profileImage_err'] = 'Failed to upload image: ' . $errorMsg;
                            $data['debugInfo'] .= 'Image upload failed: ' . $errorMsg . '; ';
                        }
                    }
                } else {
                    $data['profileImage_err'] = 'Profile image is required';
                }
        
                // Make sure errors are empty
                if (empty($data['name_err']) && empty($data['contactNumber_err']) && 
                    empty($data['email_err']) && empty($data['specialties_err']) && empty($data['password_err']) && 
                    empty($data['credentials_err']) && empty($data['confirmPassword_err']) && 
                    empty($data['description_err']) && empty($data['chargePerHour_err']) && 
                    empty($data['profileImage_err'])) {
        
                    try {
                        // Store the original unhashed password for the email
                        $originalPassword = $data['password'];
        
                        // Hash Password
                        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        
                        if ($this->coachesModel->addCoach($data)) {
                            $emailSent = $this->sendCoachCredentialsEmail($data['email'], $data['name'], $originalPassword);
        
                            $data['feedback'] = [
                                'title' => 'Success',
                                'message' => 'Coach added successfully.' . ($emailSent ? ' Credentials email sent to the coach.' : ' However, the credentials email could not be sent.')
                            ];
                        } else {
                            $error = $this->coachesModel->getLastError();
                            
                            // Check if the error is related to duplicate email
                            if (strpos($error, 'Duplicate entry') !== false && strpos($error, 'email') !== false) {
                                $data['email_err'] = 'This email is already registered';
                                $data['debugInfo'] .= 'Email already exists in database; ';
                            } else {
                                $data['feedback'] = [
                                    'title' => 'Error',
                                    'message' => 'Something went wrong. Please try again.'
                                ];
                                $data['debugInfo'] .= 'DB Error: ' . $error;
                            }
                        }
                    } catch (Exception $e) {
                        // Check if the exception is related to duplicate email
                        if (strpos($e->getMessage(), 'Duplicate entry') !== false && strpos($e->getMessage(), 'email') !== false) {
                            $data['email_err'] = 'This email is already registered';
                            $data['debugInfo'] .= 'Email already exists in database; ';
                        } else {
                            $data['feedback'] = [
                                'title' => 'Error',
                                'message' => 'Something went wrong. Please try again.'
                            ];
                            $data['debugInfo'] .= 'Exception: ' . $e->getMessage();
                        }
                    }
                    
                    $this->view('manager/sessions/addCoaches', $data);
                } else {
                    // Debug info for validation errors
                    $errorFields = array_filter($data, function($key) use ($data) {
                        return strpos($key, '_err') !== false && !empty($data[$key]);
                    }, ARRAY_FILTER_USE_KEY);
                    
                    $data['debugInfo'] .= 'Validation errors: ' . implode(', ', array_keys($errorFields));
        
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
                    'specialties_err' => '',
                    'chargePerHour_err' => '',
                    'description_err' => '',
                    'email_err' => '',
                    'password_err' => '',
                    'confirmPassword_err' => '',
                    'profileImage_err' => ''
                ];
        
                // Load view
                $this->view('manager/sessions/addCoaches', $data);
            }
        }

        private function sendCoachCredentialsEmail($email, $name, $password) {
            // Load PHPMailer
            require APPROOT . '/libraries/PHPMailer/src/PHPMailer.php';
            require APPROOT . '/libraries/PHPMailer/src/SMTP.php';
            require APPROOT . '/libraries/PHPMailer/src/Exception.php';
            
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            
            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host = SMTP_HOST;
                $mail->SMTPAuth = true;
                $mail->Username = SMTP_USERNAME;
                $mail->Password = SMTP_PASSWORD;
                $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = SMTP_PORT;
        
                // Disable SSL certificate verification (for development only)
                $mail->SMTPOptions = array(
                    'ssl' => array(
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    )
                );
        
                // Recipients
                $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
                $mail->addAddress($email, $name);
                
                // Content
                $mail->isHTML(true);
                $mail->Subject = 'Welcome to GPA - Your Coach Account Details';
                
                $loginLink = URLROOT . '/users/login';
                $resetLink = URLROOT . '/users/forgotPassword'; // Link to request password reset
                
                $mail->Body = '
                    <h2>Welcome to GPA!</h2>
                    <p>Hello ' . htmlspecialchars($name) . ',</p>
                    <p>You have been registered as a coach in our system. Here are your account details:</p>
                    <p><strong>Email:</strong> ' . htmlspecialchars($email) . '</p>
                    <p><strong>Temporary Password:</strong> ' . htmlspecialchars($password) . '</p>
                    <p>For security reasons, we recommend that you change your password as soon as possible after logging in.</p>
                    <p>You can log in here: <a href="' . $loginLink . '">Login Page</a></p>
                    <p>If you have any questions, please contact the system administrator.</p>
                    <p>Thank you,<br>GPA Management Team</p>
                ';
                
                $mail->AltBody = 'Welcome to GPA! You have been registered as a coach. Your email: ' . $email . ' and temporary password: ' . $password . '. Please login and change your password.';
                
                $mail->send();
                return true;
            } catch (Exception $e) {
                error_log("Mailer Error: " . $mail->ErrorInfo);
                return false;
            }
        }

        public function login() {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            if($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
        
                $data = [
                    'email' => trim($_POST['email']),
                    'password' => trim($_POST['password']),
                    'email_err' => '',
                    'password_err' => ''
                ];
        
                // Email validation
                if(empty($data['email'])) {
                    $data['email_err'] = 'Please enter your email';
                } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                    $data['email_err'] = 'Please enter a valid email format';
                } else {
                    if(!$this->userModel->findUserByEmail($data['email'])) {
                        $data['email_err'] = 'No account found with this email';
                    }
                }
        
                if (empty($data['password'])) {
                    $data['password_err'] = 'Please enter a password';
                } elseif (strlen($data['password']) < 8) {
                    // Check if the password is at least 8 characters long
                    $data['password_err'] = 'Password must be at least 8 characters long';
                } elseif (!preg_match('/[A-Z]/', $data['password'])) {
                    // Check if the password contains at least one uppercase letter
                    $data['password_err'] = 'Password must contain at least one uppercase letter';
                } elseif (!preg_match('/[a-z]/', $data['password'])) {
                    // Check if the password contains at least one lowercase letter
                    $data['password_err'] = 'Password must contain at least one lowercase letter';
                } elseif (!preg_match('/\d/', $data['password'])) {
                    // Check if the password contains at least one number
                    $data['password_err'] = 'Password must contain at least one number';
                } elseif (!preg_match('/[\W_]/', $data['password'])) {
                    // Check if the password contains at least one special character (symbol)
                    $data['password_err'] = 'Password must contain at least one special character';
                } elseif (empty($data['confirm'])) {
                    // Check if confirm password is empty
                    $data['confirm_err'] = 'Please confirm the password';
                } elseif ($data['password'] != $data['confirm']) {
                    // Check if the password and confirm password match
                    $data['confirm_err'] = 'Passwords do not match';
                }
        
        
                // Check for consecutive failed login attempts
                if(isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] >= 3) {
                    if(time() - $_SESSION['last_login_attempt'] < 300) { // 5 minutes cooldown
                        $data['email_err'] = 'Too many failed attempts. Please try again in 5 minutes';
                        $this->view('components/userlogin', $data);
                        return;
                    } else {
                        // Reset attempts after cooldown period
                        unset($_SESSION['login_attempts']);
                        unset($_SESSION['last_login_attempt']);
                    }
                }
        
                // If no errors found, attempt login
                if(empty($data['email_err']) && empty($data['password_err'])) {
                    $loggedUser = $this->userModel->login($data['email'], $data['password']);
                    
                    if($loggedUser) {
                        // Reset login attempts on successful login
                        unset($_SESSION['login_attempts']);
                        unset($_SESSION['last_login_attempt']);
                        
                        $this->createUserSession($loggedUser);
                        die('Access granted');
                    } else {
                        // Track failed login attempts
                        $_SESSION['login_attempts'] = isset($_SESSION['login_attempts']) ? $_SESSION['login_attempts'] + 1 : 1;
                        $_SESSION['last_login_attempt'] = time();
                        
                        $data['password_err'] = 'Invalid password';
                        $this->view('components/userlogin', $data);
                    }
                } else {
                    $this->view('components/userlogin', $data);
                }
            } else {
                $data = [
                    'email' => '',
                    'password' => '',
                    'email_err' => '',
                    'password_err' => ''
                ];
                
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
       
        public function registerAcademyRequest() {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            // Check for POST
            if($_SERVER['REQUEST_METHOD'] == 'POST') {
                // Process form
                
                // Sanitize POST data
                $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
                
                // Calculate age category based on date of birth
                $dateOfBirth = trim($_POST['dateOfBirth']);
                $ageCategory = $this->calculateAgeCategory($dateOfBirth);
                
                // Init data with separate academyData structure
                $data = [
                    // Empty general player data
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
                    'confirmPassword_err' => '',
                    
                    // Academy player data in separate structure
                    'academyData' => [
                        'firstName' => trim($_POST['firstName']),
                        'lastName' => trim($_POST['lastName']),
                        'dateOfBirth' => $dateOfBirth,
                        'gender' => trim($_POST['gender']),
                        'contactNumber' => trim($_POST['contactNumber']),
                        'email' => trim($_POST['email']),
                        'parentName' => trim($_POST['parentName']),
                        'medicalIssues' => trim($_POST['medicalIssues']),
                        'ageCategory' => $ageCategory,
                        'password' => trim($_POST['password']),
                        'confirmPassword' => trim($_POST['confirmPassword']),
                        'firstName_err' => '',
                        'lastName_err' => '',
                        'dateOfBirth_err' => '',
                        'gender_err' => '',
                        'contactNumber_err' => '',
                        'email_err' => '',
                        'parentName_err' => '',
                        'ageCategory_err' => '',
                        'password_err' => '',
                        'confirmPassword_err' => ''
                    ]
                ];
                
                // Validate Email
                if(empty($data['academyData']['email'])) {
                    $data['academyData']['email_err'] = 'Please enter email';
                } else {
                    // Check email
                    if($this->userModel->findUserByEmail($data['academyData']['email'])) {
                        $data['academyData']['email_err'] = 'Email is already taken';
                    }
                    
                    // Check if email exists in requests
                    if($this->requestModel->findRequestByEmail($data['academyData']['email'])) {
                        $data['academyData']['email_err'] = 'A request with this email is already pending';
                    }
                }
                
                // Validate Name
                if(empty($data['academyData']['firstName'])) {
                    $data['academyData']['firstName_err'] = 'Please enter first name';
                }
                if(empty($data['academyData']['lastName'])) {
                    $data['academyData']['lastName_err'] = 'Please enter last name';
                }
                
                // Validate Date of Birth
                if(empty($data['academyData']['dateOfBirth'])) {
                    $data['academyData']['dateOfBirth_err'] = 'Please enter date of birth';
                }
                
                // Validate Gender
                if(empty($data['academyData']['gender'])) {
                    $data['academyData']['gender_err'] = 'Please select gender';
                }
                
                // Validate Contact Number
                if(empty($data['academyData']['contactNumber'])) {
                    $data['academyData']['contactNumber_err'] = 'Please enter contact number';
                } elseif (strlen($data['academyData']['contactNumber']) !== 10) {
                    $data['academyData']['contactNumber_err'] = 'The contact number must be exactly 10 digits long';
                } elseif (!ctype_digit($data['academyData']['contactNumber']) || !is_numeric($data['academyData']['contactNumber'])) {
                    $data['academyData']['contactNumber_err'] = 'The contact number must contain only numbers';
                } elseif ($data['academyData']['contactNumber'][0] !== '0') {
                    $data['academyData']['contactNumber_err'] = 'The contact number must start with 0';
                }
                
                // Validate Parent Name
                if(empty($data['academyData']['parentName'])) {
                    $data['academyData']['parentName_err'] = 'Please enter parent name';
                }
                
                // No need to validate age category as it's calculated automatically
                
                // Validate Password
                if(empty($data['academyData']['password'])) {
                    $data['academyData']['password_err'] = 'Please enter a password';
                } elseif (strlen($data['academyData']['password']) < 8) {
                    $data['academyData']['password_err'] = 'Password must be at least 8 characters long';
                } elseif (!preg_match('/[A-Z]/', $data['academyData']['password'])) {
                    $data['academyData']['password_err'] = 'Password must contain at least one uppercase letter';
                } elseif (!preg_match('/[a-z]/', $data['academyData']['password'])) {
                    $data['academyData']['password_err'] = 'Password must contain at least one lowercase letter';
                } elseif (!preg_match('/\d/', $data['academyData']['password'])) {
                    $data['academyData']['password_err'] = 'Password must contain at least one number';
                } elseif (!preg_match('/[\W_]/', $data['academyData']['password'])) {
                    $data['academyData']['password_err'] = 'Password must contain at least one special character';
                }
                
                // Validate Confirm Password
                if(empty($data['academyData']['confirmPassword'])) {
                    $data['academyData']['confirmPassword_err'] = 'Please confirm password';
                } else {
                    if($data['academyData']['password'] != $data['academyData']['confirmPassword']) {
                        $data['academyData']['confirmPassword_err'] = 'Passwords do not match';
                    }
                }
                
                // Make sure errors are empty
                if(empty($data['academyData']['email_err']) && empty($data['academyData']['firstName_err']) && 
                   empty($data['academyData']['lastName_err']) && empty($data['academyData']['dateOfBirth_err']) && 
                   empty($data['academyData']['gender_err']) && empty($data['academyData']['contactNumber_err']) &&
                   empty($data['academyData']['parentName_err']) && empty($data['academyData']['ageCategory_err']) &&
                   empty($data['academyData']['password_err']) && empty($data['academyData']['confirmPassword_err'])) {
                    
                    // Hash Password
                    $data['academyData']['password'] = password_hash($data['academyData']['password'], PASSWORD_DEFAULT);
                    
                    // Prepare data for model (flatten structure for the model)
                    $requestData = $data['academyData'];
                    
                    // Register User
                    if($this->requestModel->createRequest($requestData)) {
                        flash('register_success', 'Your registration request has been submitted and is pending approval');
                        redirect('users/login');
                    } else {
                        die('Something went wrong');
                    }
                } else {
                    // Load view with errors and set active tab to academy
                    $data['activeTab'] = 'academy';
                    $this->view('components/PlayerRegistration', $data);
                }
            } else {
                // Init data
                $data = [
                    // Empty general player data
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
                    'confirmPassword_err' => '',
                    
                    // Empty academy player data
                    'academyData' => [
                        'firstName' => '',
                        'lastName' => '',
                        'dateOfBirth' => '',
                        'gender' => '',
                        'contactNumber' => '',
                        'email' => '',
                        'parentName' => '',
                        'medicalIssues' => '',
                        'ageCategory' => '',
                        'password' => '',
                        'confirmPassword' => '',
                        'firstName_err' => '',
                        'lastName_err' => '',
                        'dateOfBirth_err' => '',
                        'gender_err' => '',
                        'contactNumber_err' => '',
                        'email_err' => '',
                        'parentName_err' => '',
                        'ageCategory_err' => '',
                        'password_err' => '',
                        'confirmPassword_err' => ''
                    ]
                ];
                
                // Load view
                $this->view('components/PlayerRegistration', $data);
            }
        }
        
        
        
        // Add this helper method to calculate age category
        private function calculateAgeCategory($dateOfBirth) {
            $birthDate = new DateTime($dateOfBirth);
            $today = new DateTime('today');
            $age = $birthDate->diff($today)->y;
            
            if ($age < 10) {
                return 'Under 10';
            } elseif ($age < 13) {
                return 'Under 13';
            } elseif ($age < 15) {
                return 'Under 15';
            } elseif ($age < 17) {
                return 'Under 17';
            } elseif ($age < 19) {
                return 'Under 19';
            } else {
                return 'Open Category(Above 19)';
            }
        }
        
// Add this method to your User model
public function registerAcademyPlayer($data) {
    // First register the user
    $this->db->query('INSERT INTO users (firstName, lastName, dateOfBirth, gender, contactNumber, email, password, role) 
                      VALUES (:firstName, :lastName, :dateOfBirth, :gender, :contactNumber, :email, :password, :role)');
    
    // Bind values
    $this->db->bind(':firstName', $data['firstName']);
    $this->db->bind(':lastName', $data['lastName']);
    $this->db->bind(':dateOfBirth', $data['dateOfBirth']);
    $this->db->bind(':gender', $data['gender']);
    $this->db->bind(':contactNumber', $data['contactNumber']);
    $this->db->bind(':email', $data['email']);
    $this->db->bind(':password', $data['password']);
    $this->db->bind(':role', $data['role']);
    
    // Execute
    if($this->db->execute()) {
        // Get the last inserted user ID
        $userId = $this->db->lastinsertId();
        
        // Now insert academy player specific data
        $this->db->query('INSERT INTO academy_players (userId, parentName, medicalIssues, ageCategory) 
                          VALUES (:userId, :parentName, :medicalIssues, :ageCategory)');
        
        // Bind values
        $this->db->bind(':userId', $userId);
        $this->db->bind(':parentName', $data['parentName']);
        $this->db->bind(':medicalIssues', $data['medicalIssues']);
        $this->db->bind(':ageCategory', $data['ageCategory']);
        
        // Execute
        return $this->db->execute();
    } else {
        return false;
    }
}

public function forgotPassword() {
    // Check for POST request
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Process form
        $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
        
        // Init data
        $data = [
            'email' => trim($_POST['email']),
            'email_err' => ''
        ];
        
        // Validate Email
        if(empty($data['email'])) {
            $data['email_err'] = 'Please enter email';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $data['email_err'] = 'Please enter a valid email format';
        } elseif(!$this->userModel->findUserByEmail($data['email'])) {
            $data['email_err'] = 'No user found with that email';
        }
        
        // Make sure errors are empty
        if(empty($data['email_err'])) {
            // Generate token
            $token = bin2hex(random_bytes(32));
            
            // Store token in database
            if($this->userModel->storeResetToken($data['email'], $token, null)) {
                // Send email with reset link
                if($this->sendResetEmail($data['email'], $token)) {
                    flash('password_message', 'Password reset link has been sent to your email. The link will expire in 30 minutes.');
                    redirect('users/login');
                } else {
                    $data['email_err'] = 'Error sending email. Please try again.';
                    $this->view('components/forgotPassword', $data);
                }
            } else {
                $data['email_err'] = 'Something went wrong. Please try again.';
                $this->view('components/forgotPassword', $data);
            }
        } else {
            // Load view with errors
            $this->view('components/forgotPassword', $data);
        }
    } else {
        // Init data
        $data = [
            'email' => '',
            'email_err' => ''
        ];
        
        // Load view
        $this->view('components/forgotPassword', $data);
    }
}

public function resetPassword($token = null) {
    // Check if token is valid
    if($token === null || !$this->userModel->checkResetToken($token)) {
        flash('password_message', 'Invalid or expired password reset token', 'alert alert-danger');
        redirect('users/login');
    }
    
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Process form
        $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
        
        // Init data
        $data = [
            'token' => $token,
            'password' => trim($_POST['password']),
            'confirmPassword' => trim($_POST['confirmPassword']),
            'password_err' => '',
            'confirmPassword_err' => ''
        ];
        
        // Validate Password
        if(empty($data['password'])) {
            $data['password_err'] = 'Please enter a password';
        } elseif(strlen($data['password']) < 8) {
            $data['password_err'] = 'Password must be at least 8 characters long';
        } elseif(!preg_match('/[A-Z]/', $data['password'])) {
            $data['password_err'] = 'Password must contain at least one uppercase letter';
        } elseif(!preg_match('/[a-z]/', $data['password'])) {
            $data['password_err'] = 'Password must contain at least one lowercase letter';
        } elseif(!preg_match('/\d/', $data['password'])) {
            $data['password_err'] = 'Password must contain at least one number';
        } elseif(!preg_match('/[\W_]/', $data['password'])) {
            $data['password_err'] = 'Password must contain at least one special character';
        }
        
        // Validate Confirm Password
        if(empty($data['confirmPassword'])) {
            $data['confirmPassword_err'] = 'Please confirm password';
        } elseif($data['password'] != $data['confirmPassword']) {
            $data['confirmPassword_err'] = 'Passwords do not match';
        }
        
        // Make sure errors are empty
        if(empty($data['password_err']) && empty($data['confirmPassword_err'])) {
            // Get user email from token
            $userEmail = $this->userModel->getEmailFromToken($token);
            
            // Hash Password
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            
            // Update password
            if($this->userModel->updatePassword($userEmail, $data['password'])) {
                // Invalidate token
                $this->userModel->invalidateToken($token);
                
                flash('password_message', 'Your password has been reset successfully. You can now log in with your new password.', 'alert alert-success');
                redirect('users/login');
            } else {
                $data['password_err'] = 'Something went wrong. Please try again.';
                $this->view('components/resetPassword', $data);
            }
        } else {
            // Load view with errors
            $this->view('components/resetPassword', $data);
        }
    } else {
        // Init data
        $data = [
            'token' => $token,
            'password' => '',
            'confirmPassword' => '',
            'password_err' => '',
            'confirmPassword_err' => ''
        ];
        
        // Load view
        $this->view('components/resetPassword', $data);
    }
}

private function sendResetEmail($email, $token) {
    // Load PHPMailer
    require APPROOT . '/libraries/PHPMailer/src/PHPMailer.php';
    require APPROOT . '/libraries/PHPMailer/src/SMTP.php';
    require APPROOT . '/libraries/PHPMailer/src/Exception.php';
    
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    try {
        $mail->SMTPDebug = 2;
        // Server settings
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;  // This will use the value from your emailConfig.php
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;  // This will use the value from your emailConfig.php
        $mail->Password = SMTP_PASSWORD;  // This will use the value from your emailConfig.php
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;  // This will use the value from your emailConfig.php

        // Disable SSL certificate verification (for development only)
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        // Recipients
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);  // Using values from emailConfig.php
        $mail->addAddress($email);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Password Reset Request';
        
        $resetLink = URLROOT . '/users/resetPassword/' . $token;
        
        $mail->Body = '
            <h2>Password Reset Request</h2>
            <p>You have requested to reset your password.</p>
            <p>Please click the link below to reset your password:</p>
            <p><a href="' . $resetLink . '">Reset Password</a></p>
            <p>This link will expire in 30 minutes.</p>
            <p>If you did not request this, please ignore this email.</p>
        ';
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo);
        echo "Mailer Error: " . $mail->ErrorInfo;
        return false;
    }
}
    }

?>