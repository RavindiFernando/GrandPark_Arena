<?php

class M_Team {
    private $db;

    public function __construct() {
        $this->db = new Database(); // Initialize the Database connection
    }

    // Add a new team to the database
    public function addTeam($data) {
        $this->db->query('INSERT INTO team (userId, tournamentId, captainName, managerName, category, teamName, contactNo, noOfPlayers, status) 
                          VALUES (:userId, :tournamentId, :captainName, :managerName, :category, :teamName, :contactNo, :noOfPlayers, :status)');
        $this->db->bind(':userId', $data['userId']); // Nullable
        $this->db->bind(':tournamentId', $data['tournamentId']);
        $this->db->bind(':captainName', $data['captainName']);
        $this->db->bind(':managerName', $data['managerName']);
        $this->db->bind(':category', $data['category']);
        $this->db->bind(':teamName', $data['teamName']);
        $this->db->bind(':contactNo', $data['contactNo']);
        $this->db->bind(':noOfPlayers', $data['noOfPlayers']);
        $this->db->bind(':status', $data['status']); // Default 'Pending'

        return $this->db->execute(); // Execute and return success or failure
    }

    // Fetch all pending teams
    public function getPendingTeams() {
        $this->db->query('SELECT * FROM teams WHERE status = "Pending"');
        return $this->db->resultSet(); // Return all pending teams
    }

    // Approve a team
    public function approveTeam($teamId) {
        $this->db->query('UPDATE teams SET status = "Approved" WHERE teamId = :teamId');
        $this->db->bind(':teamId', $teamId);
        return $this->db->execute(); // Execute the update
    }

    // Decline a team
    public function declineTeam($teamId) {
        $this->db->query('DELETE FROM teams WHERE teamId = :teamId');
        $this->db->bind(':teamId', $teamId);
        return $this->db->execute(); // Execute the deletion
    }

    // Fetch all teams
    public function getAllTeams() {
        $this->db->query('SELECT * FROM teams');
        return $this->db->resultSet(); // Return all teams
    }
}

