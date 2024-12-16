<?php
class AcademyStore extends Controller {
    private $inventoryModel;

    public function __construct() {
        $this->inventoryModel = $this->model('M_inventory');
    }

    public function index() {
        // Get all products from inventory
        $products = $this->inventoryModel->getAllInventory();
        
        // Prepare data array for view
        $data = [
            'title' => 'Academy Store',
            'products' => $products
        ];

        // Load the view with data
        $this->view('academy-player/academy/academystore', $data);
    }

    public function addToCart() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['product_id'];
            $userId = $_SESSION['user_id'];
            
            if ($this->inventoryModel->addToCart($userId, $productId)) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        }
    }
}
