<?php
 require_once APPROOT.'/helpers/flash_helper.php';
class Admin extends Controller {
    private $academyRequestModel;
    private $userModel;
    private $managerModel;

    public function __construct() {
       
        if (!isLoggedIn() || $_SESSION['user_role'] !== 'Admin') {
            redirect('users/login');
        }

        $this->academyRequestModel = $this->model('AcademyPlayerRequest');
        $this->userModel = $this->model('M_Users');
        $this->managerModel = $this->model('M_Manager');
    }

    
    public function index() {
        $data = [
            'title' => 'Admin Dashboard'
        ];
        
        $this->view('admin/dashboard', $data);
    }

   
    public function approveAcademyPlayers() {
        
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

   
    public function processRequest() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            $requestId = $_POST['requestId'];
            $action = $_POST['action'];
            
           
            $academyRequestModel = $this->model('AcademyPlayerRequest');
            $userModel = $this->model('M_Users');
            
            
            $request = $academyRequestModel->getRequestById($requestId);
            
            if (!$request) {
                flash('admin_message', 'Request not found', 'flash-error');
                redirect('admin/approveAcademyPlayers');
                return;
            }
            
            if ($action == 'approve') {
                
                $existingUser = $userModel->findUserByEmail($request->email);
                if ($existingUser) {
                    flash('admin_message', 'Error: A user with this email already exists', 'flash-error');
                    redirect('admin/approveAcademyPlayers');
                    return;
                }
                
                
                $registrationResult = $academyRequestModel->registerApprovedPlayer($request);
                
                if ($registrationResult) {
                    
                if ($academyRequestModel->approveRequest($requestId)) {
                    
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
    
    

   
public function addManagers() {
    
    $managers = $this->managerModel->getAllManagers();
    
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
       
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
            'managers' => $managers
        ];

        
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
                
                $data['profileImage'] = 'uploads/managers/default.png';
            }
        } else {
            
            $data['profileImage'] = 'uploads/managers/default.png';
        }

        
        if (empty($data['name_err']) && empty($data['contactNumber_err']) && 
            empty($data['email_err']) && empty($data['password_err']) && 
            empty($data['confirmPassword_err'])) {
            
            
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

            if ($this->managerModel->addManager($data)) {
               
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

   
    public function deleteConfirmation() {
        $data = [
            'title' => 'Delete Confirmation',
            'message' => 'User has been successfully deleted.'
        ];
        
        $this->view('admin/deleteConfirmation', $data);
    }

    
    public function reports() {
        $data = [
            'title' => 'System Reports'
        ];
        
        $this->view('admin/reports', $data);
    }

  
    public function settings() {
        $data = [
            'title' => 'System Settings'
        ];
        
        $this->view('admin/settings', $data);
    }
}
