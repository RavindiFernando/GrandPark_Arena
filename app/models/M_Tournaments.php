<?php
class M_Tournaments {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getUpcomingTournaments() {
        $this->db->query("SELECT * FROM tournament ORDER BY startDate ASC");
        $results = $this->db->resultSet();
        var_dump($results); // Check what data is being returned
        return $results;
    }
    public function createTournament($data) {
        $this->db->query('INSERT INTO tournaments (tournament_name, category, no_of_teams, start_date, end_date, status, created_at) 
                         VALUES (:tournament_name, :category, :no_of_teams, :start_date, :end_date, :status, NOW())');

        $this->db->bind(':tournament_name', $data['tournament_name']);
        $this->db->bind(':category', $data['category']);
        $this->db->bind(':no_of_teams', $data['no_of_teams']);
        $this->db->bind(':start_date', $data['start_date']);
        $this->db->bind(':end_date', $data['end_date']);
        $this->db->bind(':status', 'upcoming');

        return $this->db->execute();
    }
}
