<?php
class Tournament {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function createTournament($data) {
        $this->db->query('INSERT INTO tournament (tournamentName, category, noOfTeams, startDate, endDate) 
                         VALUES (:tournamentName, :category, :noOfTeams, :startDate, :endDate)');
        
        $this->db->bind(':tournamentName', $data['tournamentName']);
        $this->db->bind(':category', $data['category']);
        $this->db->bind(':noOfTeams', $data['noOfTeams']);
        $this->db->bind(':startDate', $data['startDate']);
        $this->db->bind(':endDate', $data['endDate']);

        return $this->db->execute();
    }

    public function getUpcomingTournaments() {
        $this->db->query('SELECT * FROM tournament ORDER BY startDate ASC');
        return $this->db->resultSet();
    }

    public function getCurrentTournaments() {
        $this->db->query('SELECT * FROM tournament WHERE endDate >= CURDATE() ORDER BY startDate ASC');
        return $this->db->resultSet();
    }

    public function getTournamentById($id) {
        $this->db->query('SELECT * FROM tournament WHERE tournamentID = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
    
    public function updateTournament($data) {
        $this->db->query('UPDATE tournament SET tournamentName = :tournamentName, category = :category, 
                          noOfTeams = :noOfTeams, startDate = :startDate, endDate = :endDate 
                          WHERE tournamentID = :id');
        
        $this->db->bind(':tournamentName', $data['tournamentName']);
        $this->db->bind(':category', $data['category']);
        $this->db->bind(':noOfTeams', $data['noOfTeams']);
        $this->db->bind(':startDate', $data['startDate']);
        $this->db->bind(':endDate', $data['endDate']);
        $this->db->bind(':id', $data['id']);
    
        return $this->db->execute();
    }
    
    public function deleteTournament($id) {
        $this->db->query('DELETE FROM tournament WHERE tournamentID = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
    
    // Add new method to check if tournament is open for registration
    public function isTournamentOpenForRegistration($tournamentId) {
        $this->db->query('SELECT COUNT(*) as count FROM tournament 
                      WHERE tournamentID = :tournamentId 
                      AND startDate > CURDATE()');
        $this->db->bind(':tournamentId', $tournamentId);
        $row = $this->db->single();
        return ($row->count > 0);
    }
    
    // New method to check if tournament name already exists
    public function tournamentNameExists($name) {
        $this->db->query('SELECT COUNT(*) as count FROM tournament 
                        WHERE tournamentName = :name 
                        AND endDate >= CURDATE()');
        $this->db->bind(':name', $name);
        $row = $this->db->single();
        return ($row->count > 0);
    }
    
    // New method to check if tournament name exists except for a specific ID
    public function tournamentNameExistsExcept($name, $id) {
        $this->db->query('SELECT COUNT(*) as count FROM tournament 
                        WHERE tournamentName = :name 
                        AND tournamentID != :id
                        AND endDate >= CURDATE()');
        $this->db->bind(':name', $name);
        $this->db->bind(':id', $id);
        $row = $this->db->single();
        return ($row->count > 0);
    }
}