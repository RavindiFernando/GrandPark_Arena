<?php
 require_once APPROOT.'/helpers/flash_helper.php';
class Admin extends Controller {
    private $academyRequestModel;
    private $userModel;
    private $managerModel;

    public function __construct() {
        // Check if user is logged in and is an admin
        if (!isLoggedIn() || $_SESSION['user_role'] !== 'Admin') {
            redirect('users/login');
        }

        // Load models
        $this->academyRequestModel = $this->model('AcademyPlayerRequest');
        $this->userModel = $this->model('M_Users');
        $this->managerModel = $this->model('M_Manager');
    }

    // Dashboard
    public function index() {
        $data = [
            'title' => 'Admin Dashboard'
        ];
        
        $this->view('admin/dashboard', $data);
    }

    // Academy Player Approval Page
    public function approveAcademyPlayers() {
        // Get all requests by status
        $pendingRequests = $this->academyRequestModel->getPendingRequests();
        $approvedRequests = $this->academyRequestModel->getApprovedRequests();
        $declinedRequests = $this->academyRequestModel->getDeclinedRequests();

        $data = [
            'title' => 'Academy Player Approval',
            'pendingRequests' => $pendingRequests,
            'approvedRequests' => $approvedRequests,
            'declinedRequests' => $declinedRequests
        ];

        $this->view('admin/approveAcademyPlayers', $data);
    }

    // Process Academy Player Request (Approve/Decline)
    public function processRequest() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Get form data
            $requestId = $_POST['requestId'];
            $action = $_POST['action'];
            
            // Load the academy player request model
            $academyRequestModel = $this->model('AcademyPlayerRequest');
            $userModel = $this->model('M_Users');
            
            // Get the request details
            $request = $academyRequestModel->getRequestById($requestId);
            
            if (!$request) {
                flash('admin_message', 'Request not found', 'flash-error');
                redirect('admin/approveAcademyPlayers');
                return;
            }
            
            if ($action == 'approve') {
                // Check if email already exists
                $existingUser = $userModel->findUserByEmail($request->email);
                if ($existingUser) {
                    flash('admin_message', 'Error: A user with this email already exists', 'flash-error');
                    redirect('admin/approveAcademyPlayers');
                    return;
                }
                
                // First register the player in the system
                $registrationResult = $academyRequestModel->registerApprovedPlayer($request);
                
                if ($registrationResult) {
                    // Then update the request status
                if ($academyRequestModel->approveRequest($requestId)) {
                    // Send approval email
                    require_once APPROOT . '/helpers/MailHelper.php';
                    MailHelper::sendApprovalNotificationEmail($request->email, $request->firstName, $request->lastName, 'approved');

                    flash('admin_message', 'Academy player request approved successfully', 'flash-success');
                } else {
                    flash('admin_message', 'Error updating request status', 'flash-error');
                }
            } else {
                flash('admin_message', 'Error registering academy player. Check server logs for details.', 'flash-error');
            }
        } elseif ($action == 'decline') {
            if ($academyRequestModel->declineRequest($requestId)) {
                // Send decline email
                require_once APPROOT . '/helpers/MailHelper.php';
                MailHelper::sendApprovalNotificationEmail($request->email, $request->firstName, $request->lastName, 'declined');

                flash('admin_message', 'Academy player request declined', 'flash-success');
            } else {
                flash('admin_message', 'Error declining request', 'flash-error');
            }
        }
        
        redirect('admin/approveAcademyPlayers');
        } else {
            redirect('admin/approveAcademyPlayers');
        }
    }
    
    

    // Add Manager Page
// Add Manager Page
public function addManagers() {
    // Get all managers to display in the view
    $managers = $this->managerModel->getAllManagers();
    
    // Check if form is submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Process form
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
            'confirmPassword_err' => '',
            'managers' => $managers // Add managers to data array
        ];

        // Validate inputs
        if (empty($data['name'])) {
            $data['name_err'] = 'Please enter name';
        }

        if (empty($data['contactNumber'])) {
            $data['contactNumber_err'] = 'Please enter contact number';
        } elseif (!preg_match('/^[0-9]{10}$/', $data['contactNumber'])) {
            $data['contactNumber_err'] = 'Contact number must be 10 digits';
        }

        if (empty($data['email'])) {
            $data['email_err'] = 'Please enter email';
        } else {
            // Check if email is already registered
            if ($this->userModel->findUserByEmail($data['email'])) {
                $data['email_err'] = 'This email is already registered';
            }
        }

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
        }

        if (empty($data['confirmPassword'])) {
            $data['confirmPassword_err'] = 'Please confirm password';
        } elseif ($data['password'] != $data['confirmPassword']) {
            $data['confirmPassword_err'] = 'Passwords do not match';
        }

        // Handle profile image upload if provided
        if (!empty($_FILES['image']['name'])) {
            $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/public/uploads/managers/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileName = uniqid() . '_' . $_FILES['image']['name'];
            $uploadPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                $data['profileImage'] = 'uploads/managers/' . $fileName;
            } else {
                // If upload fails, set default image
                $data['profileImage'] = 'uploads/managers/default.png';
            }
        } else {
            // Set default profile image
            $data['profileImage'] = 'uploads/managers/default.png';
        }

        // Make sure errors are empty
        if (empty($data['name_err']) && empty($data['contactNumber_err']) && 
            empty($data['email_err']) && empty($data['password_err']) && 
            empty($data['confirmPassword_err'])) {
            
            // Hash Password
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

            if ($this->managerModel->addManager($data)) {
                // Refresh the managers list after adding a new one
                $data['managers'] = $this->managerModel->getAllManagers();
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
        }
    } else {
        // Init data
        $data = [
            'name' => '',
            'contactNumber' => '',
            'email' => '',
            'password' => '',
            'confirmPassword' => '',
            'profileImage' => '',
            'name_err' => '',
            'contactNumber_err' => '',
            'email_err' => '',
            'password_err' => '',
            'confirmPassword_err' => '',
            'managers' => $managers // Add managers to data array
        ];
    }

    $this->view('admin/addManagers', $data);
}


    /* // Edit Manager
    public function editManager($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Process form
            $data = [
                'id' => $id,
                'firstName' => trim($_POST['firstName']),
                'lastName' => trim($_POST['lastName']),
                'dateOfBirth' => trim($_POST['dateOfBirth']),
                'gender' => trim($_POST['gender']),
                'contactNumber' => trim($_POST['contactNumber']),
                'email' => trim($_POST['email']),
                'firstName_err' => '',
                'lastName_err' => '',
                'dateOfBirth_err' => '',
                'gender_err' => '',
                'contactNumber_err' => '',
                'email_err' => ''
            ];

            // Validate inputs
            if (empty($data['firstName'])) {
                $data['firstName_err'] = 'Please enter first name';
            }

            if (empty($data['lastName'])) {
                $data['lastName_err'] = 'Please enter last name';
            }

            if (empty($data['dateOfBirth'])) {
                $data['dateOfBirth_err'] = 'Please enter date of birth';
            }

            if (empty($data['gender'])) {
                $data['gender_err'] = 'Please select gender';
            }

            if (empty($data['contactNumber'])) {
                $data['contactNumber_err'] = 'Please enter contact number';
            } elseif (!preg_match('/^[0-9]{10}$/', $data['contactNumber'])) {
                $data['contactNumber_err'] = 'Contact number must be 10 digits';
            }

            if (empty($data['email'])) {
                $data['email_err'] = 'Please enter email';
            } else {
                // Check if email is already registered (excluding current manager)
                if ($this->managerModel->findManagerByEmailExcept($data['email'], $id)) {
                    $data['email_err'] = 'This email is already registered';
                }
            }

            // Make sure errors are empty
            if (empty($data['firstName_err']) && empty($data['lastName_err']) && 
                empty($data['dateOfBirth_err']) && empty($data['gender_err']) && 
                empty($data['contactNumber_err']) && empty($data['email_err'])) {
                
                if ($this->managerModel->updateManager($data)) {
                    flash('admin_message', 'Manager updated successfully', 'flash-success');
                    redirect('admin/viewManagers');
                } else {
                    flash('admin_message', 'Something went wrong', 'flash-error');
                    $this->view('admin/editManager', $data);
                }
            } else {
                $this->view('admin/editManager', $data);
            }
        } else {
            // Get manager by ID
            $manager = $this->managerModel->getManagerById($id);

            if (!$manager) {
                redirect('admin/viewManagers');
            }

            $data = [
                'id' => $manager->id,
                'firstName' => $manager->firstName,
                'lastName' => $manager->lastName,
                'dateOfBirth' => $manager->dateOfBirth,
                'gender' => $manager->gender,
                'contactNumber' => $manager->contactNumber,
                'email' => $manager->email,
                'firstName_err' => '',
                'lastName_err' => '',
                'dateOfBirth_err' => '',
                'gender_err' => '',
                'contactNumber_err' => '',
                'email_err' => ''
            ];

            $this->view('admin/editManager', $data);
        }
    }
 */
    
    // Delete Manager
public function deleteManager($id) {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if ($this->managerModel->deleteManager($id)) {
            flash('admin_message', 'Manager deleted successfully', 'flash-success');
        } else {
            flash('admin_message', 'Something went wrong', 'flash-error');
        }
        redirect('admin/addManagers');
    } else {
        redirect('admin/addManagers');
    }
}

    // Delete a user
    public function deleteUser($userId) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->userModel->deleteUser($userId)) {
                flash('admin_message', 'User deleted successfully', 'flash-success');
                redirect('admin/deleteConfirmation');
            } else {
                flash('admin_message', 'Failed to delete user', 'flash-error');
                redirect('admin/manageUsers');
            }
        } else {
            redirect('admin/manageUsers');
        }
    }

    // Delete confirmation page
    public function deleteConfirmation() {
        $data = [
            'title' => 'Delete Confirmation',
            'message' => 'User has been successfully deleted.'
        ];
        
        $this->view('admin/deleteConfirmation', $data);
    }

    // System Reports
    public function reports() {
        $data = [
            'title' => 'System Reports'
        ];
        
        $this->view('admin/reports', $data);
    }

    // System Settings
    public function settings() {
        $data = [
            'title' => 'System Settings'
        ];
        
        $this->view('admin/settings', $data);
    }
}
