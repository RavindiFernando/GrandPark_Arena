<?php 

class Inventory extends Controller
{
    private $inventoryModel;
    public function __construct()
    {
        $this->inventoryModel = $this->model('M_Inventory');
    }

    public function index()
{
    $items = $this->inventoryModel->getAllItems();
    
    // Filter low stock items (quantity < 5)
    $lowStockItems = array_filter($items, function($item) {
        return $item->quantity < 5;
    });
    
    $data = [
        'items' => $items,
        'lowStockItems' => $lowStockItems,
        'lowStockCount' => count($lowStockItems)
    ];
    
    $this->view('manager/academy/academyinventory', $data);
}


    public function addItem()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Check if all fields are set
            $name = trim($_POST['name'] ?? '');
            $price = trim($_POST['price'] ?? '');
            $quantity = trim($_POST['quantity'] ?? '');
            $category = $_POST['category'] ?? '';  // New category field

            // Check for 'other' category
            if ($category === 'other') {
                $newCategory = trim($_POST['new-category'] ?? ''); // Get new category if 'other'
                if ($newCategory) {
                    $category = $newCategory;
                } else {
                    $category = 'Uncategorized';  // Default category if nothing is entered
                }
            }

            if (!$name || !$price || !$quantity || !$category || !isset($_FILES['image'])) {
                echo json_encode(['success' => false, 'message' => 'All fields are required.']);
                exit;
            }

            // Validate and upload image
            $image = $_FILES['image'];
            $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/public/uploads/';
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $maxFileSize = 5 * 1024 * 1024; // 5MB

            if (in_array($image['type'], $allowedTypes) && $image['size'] <= $maxFileSize) {
                $fileExtension = pathinfo($image['name'], PATHINFO_EXTENSION);
                $newFileName = uniqid('item_', true) . '.' . $fileExtension;
                $uploadPath = $uploadDir . $newFileName;

                if (move_uploaded_file($image['tmp_name'], $uploadPath)) {
                    $imageURL = 'uploads/' . $newFileName;

                    // Check for duplicate product name in the database
                    if ($this->inventoryModel->isDuplicateProduct($name)) {
                        echo json_encode(['success' => false, 'error' => 'duplicate', 'message' => 'The product name already exists.']);
                        exit;
                    }

                    // Add item to the database with correct category and image
                    if ($this->inventoryModel->addItem($name, $price, $quantity, $category, $imageURL)) {
                        echo json_encode(['success' => true]);
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Failed to add item to database.']);
                    }
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to upload image.']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid image file or size exceeds 5MB.']);
            }
        }
    }


    

    public function updateItem()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Check if all necessary fields are set
            if (!isset($_POST['id'], $_POST['name'], $_POST['price'], $_POST['quantity'])) {
                echo json_encode(['success' => false, 'message' => 'All fields are required.']);
                exit;
            }

            // Get existing item data
            $itemId = $_POST['id'];
            $existingItem = $this->inventoryModel->getItemById($itemId);

            if (!$existingItem) {
                echo json_encode(['success' => false, 'message' => 'Item not found.']);
                exit;
            }

            // Prepare update data
            $itemData = [
                'id' => $itemId,
                'name' => trim($_POST['name']),
                'price' => trim($_POST['price']),
                'quantity' => trim($_POST['quantity']),
                'category' => trim($_POST['category']) // Ensure category is correctly populated
            ];

            // Check if a new image is uploaded
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                // Validate and upload new image
                $image = $_FILES['image'];
                $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/GPA-FrontEnd/public/uploads/';
                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                $maxFileSize = 5 * 1024 * 1024; // 5MB

                if (in_array($image['type'], $allowedTypes) && $image['size'] <= $maxFileSize) {
                    $fileExtension = pathinfo($image['name'], PATHINFO_EXTENSION);
                    $newFileName = uniqid('item_', true) . '.' . $fileExtension;
                    $uploadPath = $uploadDir . $newFileName;

                    if (move_uploaded_file($image['tmp_name'], $uploadPath)) {
                        // Update image URL in item data
                        $itemData['image'] = 'uploads/' . $newFileName;

                        // Optionally delete the old image from the server if it's not the default image
                        if ($existingItem->image && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $existingItem->image)) {
                            unlink($_SERVER['DOCUMENT_ROOT'] . '/' . $existingItem->image);
                        }
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Failed to upload new image.']);
                        exit;
                    }
                } else {
                    echo json_encode(['success' => false, 'message' => 'Invalid image file or size exceeds 5MB.']);
                    exit;
                }
            }

            // Update item in the database
            if ($this->inventoryModel->updateItem($itemData)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update item.']);
            }
        }
    }

    public function deleteItem($id)
    {
        $id = intval($id);

        if ($this->inventoryModel->deleteItem($id)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete item.']);
        }
    }

    public function getCategories() {
        $categories = $this->inventoryModel->getDistinctCategories();
        echo json_encode($categories);
    }
    
}
?>
