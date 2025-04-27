<?php

class M_Team {
    private $db;

    public function __construct() {
        $this->db = new Database(); // Initialize the Database connection
    }

    // Add a new team to the database
    public function addTeam($data, $playerId) {
        $this->db->query('INSERT INTO team (userId, tournamentId, captainName, managerName, category, teamName, contactNo, noOfPlayers, status, ManagerEmail) 
                          VALUES (:userId, :tournamentId, :captainName, :managerName, :category, :teamName, :contactNo, :noOfPlayers, :status, :Manager_Email)');
        $this->db->bind(':userId', $playerId); // Nullable
        $this->db->bind(':tournamentId', $data['tournamentId']);
        $this->db->bind(':captainName', $data['captainName']);
        $this->db->bind(':managerName', $data['managerName']);
        $this->db->bind(':category', $data['category']);
        $this->db->bind(':teamName', $data['teamName']);
        $this->db->bind(':contactNo', $data['contactNo']);
        $this->db->bind(':noOfPlayers', $data['noOfPlayers']);
        $this->db->bind(':status', $data['status']); // Default 'Pending'
        $this->db->bind(':Manager_Email', $data['Manager_Email']);

        return $this->db->execute(); // Execute and return success or failure
    }

    // Check if team name already exists in the tournament
    public function checkTeamNameExists($teamName, $tournamentId) {
        $this->db->query('SELECT COUNT(*) as count FROM team WHERE teamName = :teamName AND tournamentId = :tournamentId');
        $this->db->bind(':teamName', $teamName);
        $this->db->bind(':tournamentId', $tournamentId);
        $row = $this->db->single();
        return ($row->count > 0);
    }

    // Fetch all pending teams
public function getPendingTeams() {
    $this->db->query('SELECT * FROM teams WHERE status = "Pending"');
    return $this->db->resultSet(); // Return all pending teams
}

    // Approve a team
    public function approveTeam($teamId) {
        $this->db->query('UPDATE teams SET status = "confirmed" WHERE teamId = :teamId');
        $this->db->bind(':teamId', $teamId);
        return $this->db->execute(); // Execute the update
    }

    // Decline a team
    public function declineTeam($teamId) {
        $this->db->query('DELETE FROM team WHERE teamId = :teamId');
        $this->db->bind(':teamId', $teamId);
        return $this->db->execute(); // Execute the deletion
    }

    // Fetch all teams
    public function getAllTeams() {
        $this->db->query('SELECT * FROM team');
        return $this->db->resultSet(); // Return all teams
    }

    // For retrieving the tournament details
    public function getTournaments() {
        $this->db->query("SELECT category, status, teamName FROM team");
        return $this->db->resultSet();
    }
    
    // For retrieving the tournament details with joins
public function getTournaments2() {
    $this->db->query("
        SELECT 
            team.teamId,
            team.category, 
            team.teamName, 
            team.status,
            team.managerName,
            team.captainName,  
            team.contactNo,    
            team.managerEmail,
            tournament.tournamentName
        FROM team
        INNER JOIN tournament ON team.tournamentId = tournament.tournamentID
    ");
    return $this->db->resultSet();
}
    
    // Update team status
    public function updateTeamStatus($teamId, $status) {
        // Prepare SQL query
        $sql = "UPDATE team SET status = :status WHERE teamId = :teamId";

        // Bind parameters and execute
        $this->db->query($sql);
        $this->db->bind(':status', $status);
        $this->db->bind(':teamId', $teamId);

        return $this->db->execute();
    }

    // Get accepted teams
    public function getAcceptedTeams() {
        $this->db->query('
            SELECT 
                t.teamId,
                t.teamName,
                t.managerName,
                t.captainName, 
                t.contactNo,
                t.managerEmail,    
                tour.tournamentName
            FROM team t
            INNER JOIN tournament tour ON t.tournamentId = tour.tournamentID
            WHERE t.status = "Approved" OR t.status = "confirmed"
        ');
        return $this->db->resultSet();
    }

    // Get upcoming tournaments
    public function getUpcomingTournaments() {
        $this->db->query("
            SELECT tournamentID, tournamentName 
            FROM tournament 
            WHERE startDate >= CURDATE() 
            ORDER BY startDate ASC
        ");
        return $this->db->resultSet();
    }

    // Add this method to get team details by ID
public function getTeamById($teamId) {
    $this->db->query('
        SELECT 
            t.teamId,
            t.teamName,
            t.managerName,
            t.ManagerEmail,
            tour.tournamentName
        FROM team t
        INNER JOIN tournament tour ON t.tournamentId = tour.tournamentID
        WHERE t.teamId = :teamId
    ');
    $this->db->bind(':teamId', $teamId);
    return $this->db->single();
}

}