<?php
class AcademyPlayerRequest {
    private $db;
    
    public function __construct() {
        $this->db = new Database;
    }
    
    // Create a new academy player request
    public function createRequest($data) {
        $this->db->query('INSERT INTO academy_player_requests (firstName, lastName, dateOfBirth, gender, contactNumber, email, password, parentName, medicalIssues, ageCategory, status, requestDate) 
                          VALUES (:firstName, :lastName, :dateOfBirth, :gender, :contactNumber, :email, :password, :parentName, :medicalIssues, :ageCategory, :status, NOW())');
        
        // Bind values
        $this->db->bind(':firstName', $data['firstName']);
        $this->db->bind(':lastName', $data['lastName']);
        $this->db->bind(':dateOfBirth', $data['dateOfBirth']);
        $this->db->bind(':gender', $data['gender']);
        $this->db->bind(':contactNumber', $data['contactNumber']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password']);
        $this->db->bind(':parentName', $data['parentName']);
        $this->db->bind(':medicalIssues', $data['medicalIssues']);
        $this->db->bind(':ageCategory', $data['ageCategory']);
        $this->db->bind(':status', 'pending');
        
        // Execute
        return $this->db->execute();
    }
    
    // Check if email exists in requests
    public function findRequestByEmail($email) {
        $this->db->query('SELECT * FROM academy_player_requests WHERE email = :email');
        $this->db->bind(':email', $email);
        
        $row = $this->db->single();
        
        // Check row
        return $row ? true : false;
    }
    
    // Get pending requests
    public function getPendingRequests() {
        $this->db->query('SELECT * FROM academy_player_requests WHERE status = "pending" ORDER BY requestDate DESC');
        
        return $this->db->resultSet();
    }
    
    // Get approved requests
    public function getApprovedRequests() {
        $this->db->query('SELECT * FROM academy_player_requests WHERE status = "approved" ORDER BY requestDate DESC');
        
        return $this->db->resultSet();
    }
    
    // Get declined requests
    public function getDeclinedRequests() {
        $this->db->query('SELECT * FROM academy_player_requests WHERE status = "declined" ORDER BY requestDate DESC');
        
        return $this->db->resultSet();
    }
    
    // Get request by ID
    public function getRequestById($id) {
        $this->db->query('SELECT * FROM academy_player_requests WHERE requestId = :id');
        $this->db->bind(':id', $id);
        
        return $this->db->single();
    }
    
    // Approve request
    // Approve request
public function approveRequest($id) {
    // Remove the processedDate field if it doesn't exist in your table
    $this->db->query('UPDATE academy_player_requests SET status = "approved" WHERE requestId = :id');
    $this->db->bind(':id', $id);
    
    return $this->db->execute();
}

    
    // Decline request
    // Decline request
public function declineRequest($id) {
    // Remove the processedDate field if it doesn't exist in your table
    $this->db->query('UPDATE academy_player_requests SET status = "declined" WHERE requestId = :id');
    $this->db->bind(':id', $id);
    
    return $this->db->execute();
}


    // Register approved academy player in the system
// Register approved academy player in the system
public function processRequest() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Get form data
        $requestId = $_POST['requestId'];
        $action = $_POST['action'];
        
        // Load the academy player request model
        $academyRequestModel = $this->model('AcademyPlayerRequest');
        
        // Get the request details
        $request = $academyRequestModel->getRequestById($requestId);
        
        if (!$request) {
            flash('admin_message', 'Request not found', 'flash-error');
            redirect('admin/approveAcademyPlayers');
            return;
        }
        
        if ($action == 'approve') {
            // First register the player in the system
            $registrationResult = $academyRequestModel->registerApprovedPlayer($request);
            
            if ($registrationResult) {
                // Then update the request status
                if ($academyRequestModel->approveRequest($requestId)) {
                    flash('admin_message', 'Academy player request approved successfully', 'flash-success');
                } else {
                    flash('admin_message', 'Error updating request status', 'flash-error');
                }
            } else {
                flash('admin_message', 'Error registering academy player. Check server logs for details.', 'flash-error');
            }
        } elseif ($action == 'decline') {
            if ($academyRequestModel->declineRequest($requestId)) {
                flash('admin_message', 'Academy player request declined', 'flash-success');
            } else {
                flash('admin_message', 'Error declining request', 'flash-error');
            }
        }
        
        redirect('admin/approveAcademyPlayers');
    } else {
        redirect('admin/approveAcademyPlayers');
    }
}

// Register approved academy player in the system

public function registerApprovedPlayer($request) {
    // Start transaction to ensure all operations succeed or fail together
    $this->db->beginTransaction();
    
    try {
        // Ensure the password is hashed
        $password = $request->password;
        if (strpos($password, '$2y$') !== 0) {
            $password = password_hash($password, PASSWORD_DEFAULT);
        }
        
        error_log("Registering academy player with email: " . $request->email);
        
        // 1. Insert into player table - let the trigger handle the playerId
        $this->db->query('INSERT INTO player (firstName, lastName, dateOfBirth, gender, contactNumber, playerType) 
                          VALUES (:firstName, :lastName, :dateOfBirth, :gender, :contactNumber, :playerType)');
        
        $this->db->bind(':firstName', $request->firstName);
        $this->db->bind(':lastName', $request->lastName);
        $this->db->bind(':dateOfBirth', $request->dateOfBirth);
        $this->db->bind(':gender', $request->gender);
        $this->db->bind(':contactNumber', $request->contactNumber);
        $this->db->bind(':playerType', 'Academy');
        
        if (!$this->db->execute()) {
            throw new Exception("Failed to create player record: " . print_r($this->db->errorInfo(), true));
        }
        
        // Get the most recently inserted player record that matches our data
        $this->db->query('SELECT playerId FROM player 
                         WHERE firstName = :firstName 
                         AND lastName = :lastName 
                         AND dateOfBirth = :dateOfBirth 
                         AND contactNumber = :contactNumber
                         ORDER BY playerId DESC LIMIT 1');
        
        $this->db->bind(':firstName', $request->firstName);
        $this->db->bind(':lastName', $request->lastName);
        $this->db->bind(':dateOfBirth', $request->dateOfBirth);
        $this->db->bind(':contactNumber', $request->contactNumber);
        
        $playerResult = $this->db->single();
        
        if (!$playerResult) {
            throw new Exception("Failed to retrieve generated playerId");
        }
        
        $playerId = $playerResult->playerId;
        error_log("Created player with ID: " . $playerId);
        
        // 2. Insert into users table
        // Check if users table has a playerId column
        $this->db->query('DESCRIBE users');
        $columns = $this->db->resultSet();
        $hasPlayerIdColumn = false;
        
        foreach ($columns as $column) {
            if ($column->Field === 'playerId') {
                $hasPlayerIdColumn = true;
                break;
            }
        }
        
        if ($hasPlayerIdColumn) {
            $this->db->query('INSERT INTO users (userId, email, password, userType, playerId) 
                              VALUES (:userId, :email, :password, :userType, :playerId)');
            $this->db->bind(':playerId', $playerId);
        } else {
            $this->db->query('INSERT INTO users (userId, email, password, userType, registration_date) 
                              VALUES (:userId, :email, :password, :userType, NOW())');
        }
        
        $this->db->bind(':userId', $playerId); // Use the same ID
        $this->db->bind(':email', $request->email);
        $this->db->bind(':password', $password);
        $this->db->bind(':userType', 'Academy-Player');
        
        if (!$this->db->execute()) {
            throw new Exception("Failed to create user record: " . print_r($this->db->errorInfo(), true));
        }
        
        error_log("Created user with ID: " . $playerId);
        
        // 3. Insert into academyplayer table
        $this->db->query('INSERT INTO academyplayer (playerId, parentName, medicalIssues, ageCategory) 
                          VALUES (:playerId, :parentName, :medicalIssues, :ageCategory)');
        
        $this->db->bind(':playerId', $playerId);
        $this->db->bind(':parentName', $request->parentName);
        $this->db->bind(':medicalIssues', $request->medicalIssues);
        $this->db->bind(':ageCategory', $request->ageCategory);
        
        if (!$this->db->execute()) {
            throw new Exception("Failed to create academy player record: " . print_r($this->db->errorInfo(), true));
        }
        
        // Commit the transaction
        $this->db->commit();
        error_log("Successfully registered academy player");
        return true;
    } catch (Exception $e) {
        // Rollback the transaction if any operation fails
        $this->db->rollback();
        // Log the detailed error
        error_log("Error registering academy player: " . $e->getMessage());
        return false;
    }
}

// Check if email exists in users table
public function checkEmailExists($email) {
    $this->db->query('SELECT * FROM users WHERE email = :email');
    $this->db->bind(':email', $email);
    
    $row = $this->db->single();
    
    // Check row
    return $row ? true : false;
}



}
