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

    public function quickCheckout() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'];
            $productId = $_POST['productId'];
            $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
            
            // Check if user already has an active cart
            $cartId = $this->cartModel->getActiveCart($userId);
            
            if (!$cartId) {
                // Let the trigger handle cartId generation
                $this->cartModel->createCart(null, $userId);
                $cartId = $this->cartModel->getActiveCart($userId);
            }
            
            // Get product details
            $product = $this->inventoryModel->getItemById($productId);
            
            if ($this->cartModel->addCartItem(null, $cartId, $productId, $quantity, $product->price)) {
                echo json_encode(['success' => true, 'cartId' => $cartId]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add item to cart']);
            }
        }
    }
    
    public function getProductDetails() {
        if (isset($_GET['id'])) {
            $productId = $_GET['id'];
            $product = $this->inventoryModel->getItemById($productId);
            
            if ($product) {
                // Format the response
                $response = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => (float)$product->price,
                    'image' => $product->image ? '/GPA-FrontEnd/' . $product->image : ''
                ];
                
                header('Content-Type: application/json');
                echo json_encode($response);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Product not found']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Product ID is required']);
        }
        exit;
    }
    
    
}
    

