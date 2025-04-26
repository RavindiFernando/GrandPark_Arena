<?php
require_once APPROOT . '/config/emailConfig.php';
class Team extends Controller {
    private $teamModel;
    private $tournamentModel;

    public function __construct() {
        // Load the M_Team model
        $this->teamModel = $this->model('M_Team');
        $this->tournamentModel = $this->model('Tournament');
    }

    // Show the team registration form
    public function index() {
        $tournaments = $this->tournamentModel->getCurrentTournaments(); // Fetch current tournaments from the database
        $data = [
            'tournaments' => $tournaments
        ];
        $this->view('guest/Tournaments/teamRegistration', $data);
    }
    
    // Register a new team
    // Register a new team
    public function register() {
        $playerId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Get tournament ID and name from the POST data
            $tournamentId = trim($_POST['Tournament']);  
            $tournamentName = trim($_POST['TournamentName']);  
            
            // Initialize an empty data array
            $data = [
                'userId' => null,
                'tournamentId' => $tournamentId,
                'tournamentName' => $tournamentName,
                'captainName' => trim($_POST['Captain_Name']),
                'managerName' => trim($_POST['Manager_Name']),
                'category' => trim($_POST['Category']),
                'teamName' => trim($_POST['Team_name']),
                'contactNo' => trim($_POST['Manager_Contact_No']),
                'noOfPlayers' => trim($_POST['No_of_Players']),
                'status' => 'Pending',
                'Manager_Email' => trim($_POST['Manager_Email']),
                'contact_err' => '',
                'email_err' => '',
                'players_err' => '',
                'team_err' => '',
                'tournament_err' => '',
                'category_err' => '',
                'tournaments' => $this->tournamentModel->getCurrentTournaments() // For re-rendering the form
            ];
            
            // Contact Number Validation
            if (!preg_match("/^\d{10}$/", $data['contactNo'])) {
                $data['contact_err'] = 'Invalid contact number. Please enter 10 digits.';
            }
            
            // Email Validation
            if (!filter_var($data['Manager_Email'], FILTER_VALIDATE_EMAIL)) {
                $data['email_err'] = 'Invalid email address.';
            }
            
            // Number of Players Validation
            if (!is_numeric($data['noOfPlayers']) || $data['noOfPlayers'] < 1 || $data['noOfPlayers'] > 50) {
                $data['players_err'] = 'Number of players must be between 1 and 50.';
            }
            
            // Team Name Validation - Check for uniqueness
            if ($this->teamModel->checkTeamNameExists($data['teamName'], $data['tournamentId'])) {
                $data['team_err'] = 'Team name already exists in this tournament.';
            }
            
            // Tournament Validation - Check if tournament exists and is open
            if (!$this->tournamentModel->isTournamentOpenForRegistration($data['tournamentId'])) {
                $data['tournament_err'] = 'This tournament is not available for registration.';
            }
            
            // Category Validation - Check if category is not empty and valid
            if (empty($data['category'])) {
                $data['category_err'] = 'Category cannot be empty.';
            }
            
            // Captain Name Validation
            if (empty($data['captainName'])) {
                $data['captain_err'] = 'Captain name cannot be empty.';
            }
            
            // Manager Name Validation
            if (empty($data['managerName'])) {
                $data['manager_err'] = 'Manager name cannot be empty.';
            }
            
            // Check if any errors exist
            if (empty($data['contact_err']) && empty($data['email_err']) && 
                empty($data['players_err']) && empty($data['team_err']) && 
                empty($data['tournament_err']) && empty($data['category_err']) &&
                empty($data['captain_err']) && empty($data['manager_err'])) {
                    
                // If no errors, add the team
                if ($this->teamModel->addTeam($data, $playerId)) {
                    // Check if this is an AJAX request
                    if (isset($_POST['ajax_submit']) && $_POST['ajax_submit'] === '1') {
                        // For AJAX requests, we return the same page (with empty error fields)
                        $this->view('guest/Tournaments/teamRegistration', $data);
                    } else {
                        // For normal form submission, redirect as before
                        redirect('teams/index');
                    }
                } else {
                    // Database error
                    $data['db_err'] = 'Something went wrong. Please try again.';
                    $this->view('guest/Tournaments/teamRegistration', $data);
                }
            } else {
                // If there are errors, re-render the form with error messages
                $this->view('guest/Tournaments/teamRegistration', $data);
            }
        } else {
            // If not POST, just show the registration form
            $tournaments = $this->tournamentModel->getCurrentTournaments();
            $data = ['tournaments' => $tournaments];
            $this->view('guest/Tournaments/teamRegistration', $data);
        }
    }
        
    // Show all pending teams
    public function pendingTeams() {
        $teams = $this->teamModel->getPendingTeams();
        $data = [
            'pendingTeams' => $teams
        ];
        $this->view('manager/teams/pending', $data);
    }

    // Approve a team
// Update the approve method to send email
public function approve($teamId) {
    // Get team details before approval for email
    $teamDetails = $this->teamModel->getTeamById($teamId);
    
    if ($this->teamModel->approveTeam($teamId)) {
        // Send confirmation email
        if ($teamDetails && isset($teamDetails->ManagerEmail)) {
            $this->sendTeamStatusEmail(
                $teamDetails->ManagerEmail,
                $teamDetails->teamName,
                $teamDetails->tournamentName,
                $teamDetails->managerName,
                'accepted'
            );
        }
        
        flash('team_message', 'Team approved successfully!');
    } else {
        flash('team_message', 'Failed to approve the team.', 'alert alert-danger');
    }
    redirect('teams/pendingTeams');
}

    // Update the decline method to send email
public function decline($teamId) {
    // Get team details before declining for email
    $teamDetails = $this->teamModel->getTeamById($teamId);
    
    if ($this->teamModel->declineTeam($teamId)) {
        // Send decline email
        if ($teamDetails && isset($teamDetails->ManagerEmail)) {
            $this->sendTeamStatusEmail(
                $teamDetails->ManagerEmail,
                $teamDetails->teamName,
                $teamDetails->tournamentName,
                $teamDetails->managerName,
                'declined'
            );
        }
        
        flash('team_message', 'Team declined successfully!');
    } else {
        flash('team_message', 'Failed to decline the team.', 'alert alert-danger');
    }
    redirect('teams/pendingTeams');
}

// Add this method to the Team controller class


// Add these methods to handle AJAX requests from teamApproval.php

public function deleteTeam() {
    header('Content-Type: application/json');
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        $teamId = $data['teamId'] ?? null;
        
        if ($teamId) {
            // Get team details for email
            $teamDetails = $this->teamModel->getTeamById($teamId);
            
            // Delete team
            if ($this->teamModel->declineTeam($teamId)) {
                // Send email if team details are available
                if ($teamDetails && isset($teamDetails->ManagerEmail)) {
                    $this->sendTeamStatusEmail(
                        $teamDetails->ManagerEmail,
                        $teamDetails->teamName,
                        $teamDetails->tournamentName,
                        $teamDetails->managerName,
                        'declined'
                    );
                }
                
                echo json_encode(['success' => true]);
                exit();
            }
        }
    }
    
    echo json_encode(['success' => false]);
    exit();
}


    public function acceptedTeams() {
        $teams = $this->teamModel->getAcceptedTeams();
        $data = [
            'acceptedTeams' => $teams
        ];
        $this->view('manager/tournaments/addTeams', $data); // Note: Check case sensitivity in path
    }

    // Add this method to the Team controller class
    
    private function sendTeamStatusEmail($email, $teamName, $tournamentName, $managerName, $status) {
        // Load PHPMailer
        require_once APPROOT . '/libraries/PHPMailer/src/PHPMailer.php';
        require_once APPROOT . '/libraries/PHPMailer/src/SMTP.php';
        require_once APPROOT . '/libraries/PHPMailer/src/Exception.php';
        require_once APPROOT . '/config/emailConfig.php';
        
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USERNAME;
            $mail->Password = SMTP_PASSWORD;
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = SMTP_PORT;
            
            // Disable SSL certificate verification (for development only)
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );
            
            // Recipients
            $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
            $mail->addAddress($email);
            
            // Content
            $mail->isHTML(true);
            
            if ($status === 'accepted') {
                $mail->Subject = 'Grand Park Arena - Team Registration Accepted';
                
                $mail->Body = '
                    <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                            .header { background-color: #2c3e50; color: white; padding: 15px; text-align: center; }
                            .content { padding: 20px; border: 1px solid #ddd; }
                            .team-details { background-color: #f9f9f9; padding: 15px; margin: 15px 0; }
                            .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #777; }
                        </style>
                    </head>

                    <body>
                        <div class="container">
                            <div class="header">
                                <h2>Team Registration Accepted</h2>
                            </div>
                            <div class="content">
                                <p>Dear ' . $managerName . ',</p>
                                <p>We are pleased to inform you that your team registration for the tournament at Grand Park Arena has been <strong>accepted</strong>!</p>
                                
                                <div class="team-details">
                                    <h3>Team Details:</h3>
                                    <p><strong>Team Name:</strong> ' . $teamName . '</p>
                                    <p><strong>Tournament:</strong> ' . $tournamentName . '</p>
                                </div>
                                
                                <p>Please make sure your team arrives on time for all scheduled matches. Further details about the tournament schedule will be communicated to you soon.</p>
                                
                                <p>We look forward to seeing your team compete!</p>
                                
                                <p>Best regards,<br>Grand Park Arena Team</p>
                            </div>
                            <div class="footer">
                                <p>© 2024 Grand Park Arena. All rights reserved.</p>
                            </div>
                        </div>
                    </body>
                    </html>
                ';
                
                $mail->AltBody = "Team Registration Accepted\n\n" .
                                "Dear " . $managerName . ",\n\n" .
                                "We are pleased to inform you that your team registration for the tournament at Grand Park Arena has been accepted!\n\n" .
                                "Team Details:\n" .
                                "Team Name: " . $teamName . "\n" .
                                "Tournament: " . $tournamentName . "\n\n" .
                                "Please make sure your team arrives on time for all scheduled matches. Further details about the tournament schedule will be communicated to you soon.\n\n" .
                                "We look forward to seeing your team compete!\n\n" .
                                "Best regards,\nGrand Park Arena Team";
            } else {
                $mail->Subject = 'Grand Park Arena - Team Registration Declined';
                
                $mail->Body = '
                    <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                            .header { background-color: #2c3e50; color: white; padding: 15px; text-align: center; }
                            .content { padding: 20px; border: 1px solid #ddd; }
                            .team-details { background-color: #f9f9f9; padding: 15px; margin: 15px 0; }
                            .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #777; }
                        </style>
                    </head>
                    <body>
                        <div class="container">
                            <div class="header">
                                <h2>Team Registration Declined</h2>
                            </div>
                            <div class="content">
                                <p>Dear ' . $managerName . ',</p>
                                <p>We regret to inform you that your team registration for the tournament at Grand Park Arena has been <strong>declined</strong>.</p>
                                
                                <div class="team-details">
                                    <h3>Team Details:</h3>
                                    <p><strong>Team Name:</strong> ' . $teamName . '</p>
                                    <p><strong>Tournament:</strong> ' . $tournamentName . '</p>
                                </div>
                                
                                <p>This could be due to various reasons such as tournament capacity being reached, eligibility criteria not being met, or other administrative considerations.</p>
                                
                                <p>If you have any questions or would like more information, please feel free to contact us.</p>
                                
                                <p>We apologize for any inconvenience and hope you will consider participating in our future tournaments.</p>
                                
                                <p>Best regards,<br>Grand Park Arena Team</p>
                            </div>
                            <div class="footer">
                                <p>© 2024 Grand Park Arena. All rights reserved.</p>
                            </div>
                        </div>
                    </body>
                    </html>
                ';
                
                $mail->AltBody = "Team Registration Declined\n\n" .
                                "Dear " . $managerName . ",\n\n" .
                                "We regret to inform you that your team registration for the tournament at Grand Park Arena has been declined.\n\n" .
                                "Team Details:\n" .
                                "Team Name: " . $teamName . "\n" .
                                "Tournament: " . $tournamentName . "\n\n" .
                                "This could be due to various reasons such as tournament capacity being reached, eligibility criteria not being met, or other administrative considerations.\n\n" .
                                "If you have any questions or would like more information, please feel free to contact us.\n\n" .
                                "We apologize for any inconvenience and hope you will consider participating in our future tournaments.\n\n" .
                                "Best regards,\nGrand Park Arena Team";
            }
            
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Email Error: " . $mail->ErrorInfo);
            return false;
        }
    }
    

    
public function confirmTeam() {
    header('Content-Type: application/json');
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        $teamId = $data['teamId'] ?? null;
        
        if ($teamId) {
            // Get team details for email
            $teamDetails = $this->teamModel->getTeamById($teamId);
            
            // Update team status
            if ($this->teamModel->updateTeamStatus($teamId, 'confirmed')) {
                // Send email if team details are available
                if ($teamDetails && isset($teamDetails->ManagerEmail)) {
                    $this->sendTeamStatusEmail(
                        $teamDetails->ManagerEmail,
                        $teamDetails->teamName,
                        $teamDetails->tournamentName,
                        $teamDetails->managerName,
                        'accepted'
                    );
                }
                
                echo json_encode(['success' => true]);
                exit();
            }
        }
    }
    
    echo json_encode(['success' => false]);
    exit();
}

}