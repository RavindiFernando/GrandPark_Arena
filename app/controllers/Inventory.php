<?php
class Inventory extends Controller
{
    public function __construct()
    {
        $this->inventoryModel = $this->model('M_Inventory');
    }

    public function index()
    {
        // Fetch all inventory items
        $items = $this->inventoryModel->getAllItems();

        // Pass data to the view
        $data = ['items' => $items];

        // Load the view
        $this->view('manager/academy/academyinventory', $data);
    }

    public function addItem()
    {
        // Clear any previous output
        ob_clean();

        // Check if the request is a POST request
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Decode the JSON request body
            $data = json_decode(file_get_contents("php://input"));

            // Validate input
            if (!empty($data->name) && !empty($data->price) && !empty($data->quantity) && !empty($data->image)) {
                // Prepare item data for insertion
                $itemData = [
                    'name' => $data->name,
                    'price' => $data->price,
                    'quantity' => $data->quantity,
                    'image' => $data->image
                ];

                // Add item to the database
                if ($this->inventoryModel->addItem($itemData)) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => true]);
                    exit;
                } else {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'message' => 'Database insertion failed']);
                    exit;
                }
            } else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Invalid input data']);
                exit;
            }
        }
    }

    // In Inventory.php (Controller)

    public function updateItem()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Decode the JSON request body
            $data = json_decode(file_get_contents("php://input"));
            
            // Validate input
            if (!empty($data->id) && !empty($data->name) && !empty($data->price) && !empty($data->quantity) && !empty($data->image)) {
                // Prepare item data for updating
                $itemData = [
                    'id' => $data->id,
                    'name' => $data->name,
                    'price' => $data->price,
                    'quantity' => $data->quantity,
                    'image' => $data->image
                ];

                // Update the item in the database
                if ($this->inventoryModel->updateItem($itemData)) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => true]);
                    exit;  // Make sure to exit after sending response
                } else {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'message' => 'Error updating item']);
                    exit;
                }
            } else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Invalid input data']);
                exit;
            }
        }
    }


        // In Inventory.php (Controller)

    public function deleteItem($id)
    {
        // Call the model function to delete the item
        if ($this->inventoryModel->deleteItem($id)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit;
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Database deletion failed']);
            exit;
        }
    }

    }