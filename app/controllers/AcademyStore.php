<?php
class AcademyStore extends Controller {
    private $inventoryModel;
    private $cartModel;

    public function __construct() {
        $this->inventoryModel = $this->model('M_Inventory');
        $this->cartModel = $this->model('M_Cart');
    }

    public function index() {
        $products = $this->inventoryModel->getAllItems();
        
        $data = [
            'products' => $products ?? [] 
        ];
    
        $this->view('academy-player/academy/academystore', $data);
    }

    public function addToCart() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'];
            $productId = $_POST['productId'];
            $quantity = 1;
            
            // Check if user already has an active cart
            $cartId = $this->cartModel->getActiveCart($userId);
            
            if (!$cartId) {
                // Let the trigger handle cartId generation
                $this->cartModel->createCart(null, $userId);
                $cartId = $this->cartModel->getActiveCart($userId);
            }
            
            // Let the trigger handle cartItemId generation
            $product = $this->inventoryModel->getItemById($productId);
            
            if ($this->cartModel->addCartItem(null, $cartId, $productId, $quantity, $product->price)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add item to cart']);
            }
        }
    }
    
}
    

