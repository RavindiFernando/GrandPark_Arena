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
            
           
            $cartId = $this->cartModel->getActiveCart($userId);
            
            if (!$cartId) {
               
                $this->cartModel->createCart(null, $userId);
                $cartId = $this->cartModel->getActiveCart($userId);
            }
            
           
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
            $isQuickOrder = isset($_POST['quickOrder']) && $_POST['quickOrder'] === 'true';
            
            try {
                
                if ($isQuickOrder) {
                   
                    $this->cartModel->createCart(null, $userId);
                    $cartId = $this->cartModel->getActiveCart($userId);
                } else {
                    
                    $cartId = $this->cartModel->getActiveCart($userId);
                    
                    if (!$cartId) {
                        
                        $this->cartModel->createCart(null, $userId);
                        $cartId = $this->cartModel->getActiveCart($userId);
                    }
                }
                
               
                $product = $this->inventoryModel->getItemById($productId);
                
                if (!$product) {
                    throw new Exception("Product not found");
                }
                
                
                $success = $this->cartModel->addCartItem(null, $cartId, $productId, $quantity, $product->price);
                
                if ($success) {
                    
                    $cartItems = $this->cartModel->getCartItems($cartId);
                    $cartItemId = null;
                    
                    foreach ($cartItems as $item) {
                        if ($item->productId == $productId) {
                            $cartItemId = $item->cartItemId;
                            break;
                        }
                    }
                    
                    
                    if ($isQuickOrder) {
                        $_SESSION['quick_order'] = true;
                        $_SESSION['selected_cart_items'] = [$cartItemId];
                    }
                    
                    echo json_encode([
                        'success' => true, 
                        'cartId' => $cartId,
                        'cartItemId' => $cartItemId
                    ]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to add item to cart']);
                }
            } catch (Exception $e) {
                error_log("Error in quickCheckout: " . $e->getMessage());
                echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
            }
        }
    }
    
    public function getProductDetails() {
        if (isset($_GET['id'])) {
            $productId = $_GET['id'];
            $product = $this->inventoryModel->getItemById($productId);
            
            if ($product) {
               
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
    

    
public function updateInventoryAfterQuickOrder($productId, $quantity) {
    $inventoryModel = $this->model('M_Inventory');
    return $inventoryModel->updateQuantity($productId, $quantity);
}

    
}
    
