<?php
class M_CoachAllocation {
    private $db;
    
    public function __construct() {
        $this->db = new Database;
    }
    
    // Get all coaches
    public function getCoaches() {
        $this->db->query('SELECT coachId, name FROM coach ORDER BY name');
        return $this->db->resultSet();
    }
    
    // Get all age categories
    public function getAgeCategories() {
        return [
            'Under 10',
            'Under 13',
            'Under 15',
            'Under 17',
            'Under 19',
            'Open Category(Above 19)'
        ];
    }
    
    // Get coaches allocated to a specific category
    public function getCoachesByCategory($category) {
        $this->db->query('SELECT c.coachId, c.name
                         FROM coach c 
                         JOIN coachallocationbycategories ca ON c.coachId = ca.coachId 
                         WHERE ca.ageCategory = :category
                         ORDER BY c.name');
        $this->db->bind(':category', $category);
        return $this->db->resultSet();
    }
    
    // Get all allocations
    public function getAllAllocations() {
        $this->db->query('SELECT ca.ageCategory, ca.coachId, c.name as coachName
                         FROM coachallocationbycategories ca 
                         JOIN coach c ON ca.coachId = c.coachId 
                         ORDER BY ca.ageCategory, c.name');
        return $this->db->resultSet();
    }
    
    // Add coach allocation
    public function addAllocation($category, $coachId) {
        $this->db->query('INSERT INTO coachallocationbycategories (ageCategory, coachId) 
                         VALUES (:category, :coachId)');
        $this->db->bind(':category', $category);
        $this->db->bind(':coachId', $coachId);
        
        return $this->db->execute();
    }
    
    // Remove coach allocation
    public function removeAllocation($category, $coachId) {
        $this->db->query('DELETE FROM coachallocationbycategories 
                         WHERE ageCategory = :category AND coachId = :coachId');
        $this->db->bind(':category', $category);
        $this->db->bind(':coachId', $coachId);
        
        return $this->db->execute();
    }

    public function searchCoachesByCategory($searchTerm, $category) {
        $this->db->query('SELECT c.coachId, c.name, c.specialties, c.image 
                         FROM coach c 
                         JOIN coachallocationbycategories ca ON c.coachId = ca.coachId 
                         WHERE ca.ageCategory = :category 
                         AND c.name LIKE :searchTerm
                         ORDER BY c.name');
        
        $this->db->bind(':category', $category);
        $this->db->bind(':searchTerm', '%' . $searchTerm . '%');
        
        return $this->db->resultSet();
    }
    
    public function getCoachCategories($coachId) {
        $this->db->query('SELECT ageCategory FROM coachallocationbycategories WHERE coachId = :coachId');
        $this->db->bind(':coachId', $coachId);
        
        $results = $this->db->resultSet();
        
        // Extract just the category names into an array
        $categories = [];
        foreach ($results as $result) {
            $categories[] = $result->ageCategory;
        }
        
        return $categories;
    }
    
}
