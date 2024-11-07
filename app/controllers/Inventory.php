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

    // Function to handle adding an item to the inventory
    public function addItem() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = json_decode(file_get_contents("php://input"));

            $name = $data->name;
            $price = $data->price;
            $quantity = $data->quantity;
            $image = $data->image;

            // Validation (simple checks)
            if (empty($name) || empty($price) || empty($quantity) || empty($image)) {
                echo json_encode(['success' => false, 'message' => 'All fields are required']);
                return;
            }

            // Call the model method to insert the item into the database
            $result = $this->inventoryModel->addItem($name, $price, $quantity, $image);

            if ($result) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add item']);
            }
        }
    }
}
