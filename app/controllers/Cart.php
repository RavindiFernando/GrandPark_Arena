<?php
require_once APPROOT . '/helpers/Session_Helper.php';

class Cart extends Controller {
    private $cartModel;
    
    public function __construct() {
        $this->cartModel = $this->model('M_Cart');
    }

    public function index() {
        $userId = $_SESSION['user_id'];
        $cartId = $this->cartModel->getActiveCart($userId);
        
        if ($cartId) {
            $cartItems = $this->cartModel->getCartItems($cartId);
            $cartTotal = $this->cartModel->getCartTotal($cartId);
            $data = [
                'cartItems' => $cartItems,
                'cartTotal' => $cartTotal
            ];
            
            $this->view('academy-player/academy/cart', $data);
        } else {
            $this->view('academy-player/academy/cart', ['cartItems' => [], 'cartTotal' => 0]);
        }
    }

    public function deleteItem() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cartItemId'])) {
            $cartItemId = $_POST['cartItemId'];
            $result = $this->cartModel->deleteCartItem($cartItemId);
            
            header('Content-Type: application/json');
            echo json_encode(['success' => $result]);
        }
    }
    
    public function updateQuantity() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cartItemId = $_POST['cartItemId'];
            $quantity = $_POST['quantity'];
            $result = $this->cartModel->updateCartItemQuantity($cartItemId, $quantity);
            
            header('Content-Type: application/json');
            echo json_encode(['success' => $result]);
        }
    }

    
    public function paymentSuccess() {
        $userId = $_SESSION['user_id'];
        $cartId = $this->cartModel->getActiveCart($userId);
        $cartItems = $this->cartModel->getCartItems($cartId);
        $cartTotal = $this->cartModel->getCartTotal($cartId);
        
        $orderData = [
            'userId' => $userId,
            'total_amount' => $cartTotal,
            'status' => 'processing'
        ];
        
        if ($this->cartModel->createOrder($orderData)) {
            $orderId = $this->cartModel->getLastInsertedOrderId();
            
            foreach ($cartItems as $item) {
                $orderItemData = [
                    'orderId' => $orderId,
                    'id' => $item->productId,
                    'quantity' => $item->quantity,
                    'price' => $item->price
                ];
                
                $this->cartModel->createOrderItem($orderItemData);
            }
            
            $this->cartModel->clearCart($userId);
            flash('payment_success', 'Order placed successfully!');
            redirect('orderhistory');
        }
    }
    
    
}
