<?php
class Inventory extends Controller {
    public function __construct() {
        $this->inventoryModel = $this->model('M_Inventory');
    }

    public function index() {
        // Fetch all inventory items
        $items = $this->inventoryModel->getAllItems();

        // Pass data to the view
        $data = ['items' => $items];

        // Load the view
        $this->view('manager/academy/academyinventory', $data);
    }

    // Method to handle adding a new inventory item
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'name' => trim($_POST['name']),
                'price' => trim($_POST['price']),
                'quantity' => trim($_POST['quantity']),
                'image' => trim($_POST['image']),
            ];
    
            // Debugging output
            error_log(print_r($data, true)); // Log data for debugging
    
            if ($this->inventoryModel->addItem($data)) {
                header('Location: ' . URLROOT . '/inventory');
                exit(); // Ensure no further code is executed
            } else {
                die('Something went wrong. Item not added.');
            }
        } else {
            $this->view('manager/academy/addInventoryItem');
        }
    }
    

    // Method to handle updating an inventory item
    public function update($id) {
        // Check for POST request
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Sanitize and get the data
            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'price' => trim($_POST['price']),
                'quantity' => trim($_POST['quantity']),
                'image' => trim($_POST['image']) // Handle image appropriately
            ];

            // Update item in the inventory
            if ($this->inventoryModel->updateItem($id, $data)) {
                // Redirect to inventory index page on success
                header('Location: ' . URLROOT . '/inventory');
            } else {
                // Handle error
                die('Something went wrong. Item not updated.');
            }
        } else {
            // Fetch the item to pre-fill the form for editing
            $item = $this->inventoryModel->getItemById($id); // You'll need to implement this in your model

            if ($item) {
                $data = ['item' => $item];
                // Load the view to edit item
                $this->view('manager/academy/editInventoryItem', $data); // Create a view for editing items
            } else {
                die('Item not found.');
            }
        }
    }

    // Method to handle deleting an inventory item
    public function delete($id) {
        // Call the model method to delete the item
        if ($this->inventoryModel->deleteItem($id)) {
            // Redirect to inventory index page on success
            header('Location: ' . URLROOT . '/inventory');
        } else {
            // Handle error
            die('Something went wrong. Item not deleted.');
        }
    }
}
?>
