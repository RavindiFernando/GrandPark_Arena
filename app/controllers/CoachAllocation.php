<?php
class CoachAllocation extends Controller {
    private $coachAllocationModel;
    
    public function __construct() {
        $this->coachAllocationModel = $this->model('M_CoachAllocation');
    }
    
    public function index() {
        // Check if user is logged in and is a manager
        if (!isLoggedIn() || $_SESSION['user_role'] !== 'Manager') {
            redirect('users/login');
        }
        
        $coaches = $this->coachAllocationModel->getCoaches();
        $categories = $this->coachAllocationModel->getAgeCategories();
        $allocations = $this->coachAllocationModel->getAllAllocations();
        
        // Group allocations by category
        $allocationsByCategory = [];
        foreach ($categories as $category) {
            $allocationsByCategory[$category] = [];
        }
        
        foreach ($allocations as $allocation) {
            $allocationsByCategory[$allocation->ageCategory][] = $allocation;
        }
        
        $data = [
            'coaches' => $coaches,
            'categories' => $categories,
            'allocationsByCategory' => $allocationsByCategory
        ];
        
        $this->view('manager/coach-allocation/index', $data);
    }
    
    public function add() {
        // Check if user is logged in and is a manager
        if (!isLoggedIn() || $_SESSION['user_role'] !== 'Manager') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            
            $category = trim($_POST['category']);
            $coachId = trim($_POST['coachId']);
            
            if (empty($category) || empty($coachId)) {
                echo json_encode(['success' => false, 'message' => 'Please fill in all fields']);
                return;
            }
            
            try {
                if ($this->coachAllocationModel->addAllocation($category, $coachId)) {
                    // Get the coach details for the response
                    $coaches = $this->coachAllocationModel->getCoaches();
                    $coach = null;
                    foreach ($coaches as $c) {
                        if ($c->coachId === $coachId) {
                            $coach = $c;
                            break;
                        }
                    }
                    
                    echo json_encode([
                        'success' => true, 
                        'message' => 'Coach allocated successfully',
                        'coach' => $coach
                    ]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to allocate coach']);
                }
            } catch (PDOException $e) {
                // Check if it's a duplicate entry error
                if ($e->getCode() == 23000) {
                    echo json_encode(['success' => false, 'message' => 'This coach is already allocated to this category']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
                }
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        }
    }
    
    public function remove() {
        // Check if user is logged in and is a manager
        if (!isLoggedIn() || $_SESSION['user_role'] !== 'Manager') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            
            $category = trim($_POST['category']);
            $coachId = trim($_POST['coachId']);
            
            if (empty($category) || empty($coachId)) {
                echo json_encode(['success' => false, 'message' => 'Please provide category and coach ID']);
                return;
            }
            
            if ($this->coachAllocationModel->removeAllocation($category, $coachId)) {
                echo json_encode(['success' => true, 'message' => 'Coach allocation removed successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to remove coach allocation']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        }
    }
}
