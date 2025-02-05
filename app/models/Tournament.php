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
        $this->db->query('SELECT * FROM tournament WHERE startDate >= CURDATE() ORDER BY startDate ASC');
        return $this->db->resultSet();
    }

    public function getCurrentTournaments() {
        $this->db->query('SELECT * FROM tournament WHERE startDate >= CURDATE() AND endDate >= CURDATE() ORDER BY startDate ASC');
        return $this->db->resultSet();
    }
}