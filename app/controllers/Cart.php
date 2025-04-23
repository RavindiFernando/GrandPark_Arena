<?php
require_once APPROOT . '/helpers/flash_helper.php';
require_once APPROOT . '/helpers/MailHelper.php';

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


    public function paymentSuccess()
{
    $userId = $_SESSION['user_id'];
    $cartId = $this->cartModel->getActiveCart($userId);
    
    // Load the inventory model to update quantities
    $inventoryModel = $this->model('M_Inventory');

    // Check if this is a quick order
    $isQuickOrder = isset($_SESSION['quick_order']) && $_SESSION['quick_order'] === true;

    // Get selected items from the session
    $selectedItems = [];
    if (isset($_SESSION['selected_cart_items'])) {
        $selectedItems = $_SESSION['selected_cart_items'];
        error_log('Selected items from session: ' . print_r($selectedItems, true));
    } else if (isset($_GET['items'])) {
        // Fallback to URL parameters
        $selectedItems = explode(',', $_GET['items']);
        error_log('Selected items from URL: ' . print_r($selectedItems, true));
    } else if ($isQuickOrder) {
        // For quick orders without selected items, process all items in the cart
        // (which should only be the one item we just added)
        $allCartItems = $this->cartModel->getCartItems($cartId);
        foreach ($allCartItems as $item) {
            $selectedItems[] = $item->cartItemId;
        }
        error_log('Quick order - using all cart items: ' . print_r($selectedItems, true));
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

    // If no items were found after filtering, use all items (fallback)
    if (empty($selectedCartItems) && !empty($allCartItems)) {
        error_log('No matching cart items found for the selected IDs, using all items');
        $selectedCartItems = $allCartItems;
        $cartTotal = $this->cartModel->getCartTotal($cartId);
    }

    // If still no items, redirect back
    if (empty($selectedCartItems)) {
        error_log('No cart items found');
        flash('payment_error', 'No items found in cart.');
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

            // In the Cart.php controller's paymentSuccess method:
            foreach ($selectedCartItems as $item) {
                $orderItemData = [
                    'orderId' => $orderId,
                    'id' => $item->productId,
                    'quantity' => $item->quantity,
                    'price' => $item->price
                ];

                $this->cartModel->createOrderItem($orderItemData);
                
                // Update inventory quantity
                $inventoryModel->updateQuantity($item->productId, $item->quantity);

                // Only remove items from cart if it's not a quick order
                if (!$isQuickOrder) {
                    $this->cartModel->deleteCartItem($item->cartItemId);
                }
            }

            // Send order confirmation email
            MailHelper::sendOrderConfirmationEmail($userId, $orderId, $cartTotal, $selectedCartItems);

            // Clear the session variables
            unset($_SESSION['selected_cart_items']);
            unset($_SESSION['quick_order']);

            flash('payment_success', 'Order placed successfully!');
            redirect('orderhistory');
        } else {
            flash('payment_error', 'Failed to create your order. Please try again.');
            redirect('Cart');
        }
}
}