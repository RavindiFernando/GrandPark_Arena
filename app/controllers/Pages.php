<?php
    class Pages extends Controller{
        public function __construct() {
            $this->pagesModel = $this->model('M_Pages');
        }

        public function index() {
            
        } 

        public function about() {
            // Fetch users from the model
            $users = $this->pagesModel->getUsers();
        
            // Check if $users is not empty
            if ($users) {
                $data = [
                    'users' => $users
                ];
            } else {
                $data = [
                    'users' => []
                ]; // Return an empty array if no users found
            }
        
            // Load the view with data
            $this->view('v_about', $data);
        }

    }


