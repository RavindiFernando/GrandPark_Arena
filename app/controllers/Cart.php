<?php
require_once APPROOT . '/helpers/flash_helper.php';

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
        
        // Get selected items from the session
        $selectedItems = [];
        if (isset($_SESSION['selected_cart_items'])) {
            $selectedItems = $_SESSION['selected_cart_items'];
            error_log('Selected items from session: ' . print_r($selectedItems, true));
        } else {
            // If no items were selected, redirect back to cart
            error_log('No selected items found in session');
            flash('payment_error', 'No items were selected for checkout.');
            redirect('Cart');
            return;
        }
        
        // Get all cart items
        $allCartItems = $this->cartModel->getCartItems($cartId);
        
        // Filter to only include selected items
        $selectedCartItems = [];
        $cartTotal = 0;
        
        foreach ($allCartItems as $item) {
            if (in_array($item->cartItemId, $selectedItems)) {
                $selectedCartItems[] = $item;
                $cartTotal += $item->quantity * $item->price;
            }
        }
        
        // If no items were found after filtering, redirect back
        if (empty($selectedCartItems)) {
            error_log('No matching cart items found for the selected IDs');
            flash('payment_error', 'Selected items not found in cart.');
            redirect('Cart');
            return;
        }
        
        $orderData = [
            'userId' => $userId,
            'total_amount' => $cartTotal,
            'status' => 'processing'
        ];
        
        if ($this->cartModel->createOrder($orderData)) {
            $orderId = $this->cartModel->getLastInsertedOrderId();
            
            foreach ($selectedCartItems as $item) {
                $orderItemData = [
                    'orderId' => $orderId,
                    'id' => $item->productId,
                    'quantity' => $item->quantity,
                    'price' => $item->price
                ];
                
                $this->cartModel->createOrderItem($orderItemData);
                
                // Remove only the selected items from the cart
                $this->cartModel->deleteCartItem($item->cartItemId);
            }
            
            // Clear the session variable after processing
            unset($_SESSION['selected_cart_items']);
            
            flash('payment_success', 'Order placed successfully!');
            redirect('orderhistory');
        } else {
            flash('payment_error', 'Failed to create your order. Please try again.');
            redirect('Cart');
        }
    }
    
    
}