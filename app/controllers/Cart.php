<?php
require_once APPROOT . '/helpers/flash_helper.php';

class Cart extends Controller
{
    private $cartModel;

    public function __construct()
    {
        $this->cartModel = $this->model('M_Cart');
    }

    public function index()
    {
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

    public function deleteItem()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cartItemId'])) {
            $cartItemId = $_POST['cartItemId'];
            $result = $this->cartModel->deleteCartItem($cartItemId);

            header('Content-Type: application/json');
            echo json_encode(['success' => $result]);
        }
    }

    public function updateQuantity()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cartItemId = $_POST['cartItemId'];
            $quantity = $_POST['quantity'];
            $result = $this->cartModel->updateCartItemQuantity($cartItemId, $quantity);

            header('Content-Type: application/json');
            echo json_encode(['success' => $result]);
        }
    }


    public function paymentSuccess() {
        error_log('Payment success method started');
        
        $userId = $_SESSION['user_id'];
        error_log('User ID: ' . $userId);
        
        $cartId = $this->cartModel->getActiveCart($userId);
        error_log('Cart ID: ' . ($cartId ? $cartId : 'Not found'));
        
        if (!$cartId) {
            error_log('No active cart found for user');
            flash('payment_error', 'No active cart found.');
            redirect('Cart');
            return;
        }
        
        // Check if we have the session ID from Stripe
        if (isset($_GET['session_id'])) {
            error_log('Stripe session ID: ' . $_GET['session_id']);
        } else {
            error_log('No Stripe session ID found in request');
        }
        
        // Get selected items from the session
        if (isset($_SESSION['selected_cart_items'])) {
            $selectedItems = $_SESSION['selected_cart_items'];
            error_log('Selected items from session: ' . print_r($selectedItems, true));
        } else {
            error_log('No selected items found in session');
            // Process all items as fallback
            $selectedItems = [];
            $allCartItems = $this->cartModel->getCartItems($cartId);
            foreach ($allCartItems as $item) {
                $selectedItems[] = $item->cartItemId;
            }
            error_log('Using all cart items as fallback: ' . print_r($selectedItems, true));
        }
        
        // Get all cart items
        $allCartItems = $this->cartModel->getCartItems($cartId);
        error_log('All cart items: ' . print_r($allCartItems, true));
        
        // Filter to only include selected items
        $selectedCartItems = [];
        $cartTotal = 0;
        
        foreach ($allCartItems as $item) {
            if (in_array($item->cartItemId, $selectedItems)) {
                $selectedCartItems[] = $item;
                $cartTotal += $item->quantity * $item->price;
            }
        }
        
        error_log('Selected cart items after filtering: ' . print_r($selectedCartItems, true));
        error_log('Cart total: ' . $cartTotal);
        
        // If no items were found after filtering, use all items
        if (empty($selectedCartItems)) {
            error_log('No matching cart items found for the selected IDs, using all items');
            $selectedCartItems = $allCartItems;
            $cartTotal = $this->cartModel->getCartTotal($cartId);
        }
        
        $orderData = [
            'userId' => $userId,
            'total_amount' => $cartTotal,
            'status' => 'processing'
        ];
        
        error_log('Attempting to create order with data: ' . print_r($orderData, true));
        
        $orderCreated = $this->cartModel->createOrder($orderData);
        error_log('Order creation result: ' . ($orderCreated ? 'Success' : 'Failed'));
        
        if ($orderCreated) {
            $orderId = $this->cartModel->getLastInsertedOrderId();
            error_log('New order ID: ' . $orderId);
            
            foreach ($selectedCartItems as $item) {
                $orderItemData = [
                    'orderId' => $orderId,
                    'id' => $item->productId,
                    'quantity' => $item->quantity,
                    'price' => $item->price
                ];
                
                error_log('Creating order item: ' . print_r($orderItemData, true));
                $itemCreated = $this->cartModel->createOrderItem($orderItemData);
                error_log('Order item creation result: ' . ($itemCreated ? 'Success' : 'Failed'));
                
                if ($itemCreated) {
                    $itemDeleted = $this->cartModel->deleteCartItem($item->cartItemId);
                    error_log('Cart item deletion result: ' . ($itemDeleted ? 'Success' : 'Failed'));
                }
            }
            
            // Clear the session variable after processing
            unset($_SESSION['selected_cart_items']);
            
            flash('payment_success', 'Order placed successfully!');
            redirect('orderhistory');
        } else {
            error_log('Failed to create order');
            flash('payment_error', 'Failed to create your order. Please try again.');
            redirect('Cart');
        }
    }
    
}
