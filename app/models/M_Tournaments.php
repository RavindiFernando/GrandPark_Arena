<?php
class M_Tournaments {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getUpcomingTournaments() {
        $this->db->query("SELECT * FROM tournaments ORDER BY start_date ASC");
        $results = $this->db->resultSet();
        
        // Debugging Output
        echo "<pre>";
        print_r($results);
        echo "</pre>";
        
        return $results;
    }
    
    public function createTournament($data) {
        $this->db->query('INSERT INTO tournaments (tournament_name, category, no_of_teams, start_date, end_date, status, created_at) 
                         VALUES (:tournament_name, :category, :no_of_teams, :start_date, :end_date, :status, NOW())');

        // Data Binding
        $this->db->bind(':tournament_name', $data['tournament_name']);
        $this->db->bind(':category', $data['category']);
        $this->db->bind(':no_of_teams', $data['no_of_teams']);
        $this->db->bind(':start_date', $data['start_date']);
        $this->db->bind(':end_date', $data['end_date']);
        $this->db->bind(':status', 'upcoming');

        return $this->db->execute();
    }
}
?>
